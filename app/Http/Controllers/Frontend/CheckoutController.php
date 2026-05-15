<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShoppingCart;
use App\Models\Order;
use App\Models\SubOrder;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\GatewayDrivers\Payment\GatewayManager;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlacedUserMail;
use App\Mail\OrderPlacedAdminMail;

class CheckoutController extends Controller
{
    public function index()
    {
        $customerId = Auth::guard('buyer')->id() ?: session('guest_customer_id');
        if (!$customerId) return redirect()->route('login');

        /** @var \App\Models\ShoppingCart|null $cart */
        $cart = ShoppingCart::with(['items.variant.product.vendor'])->where('customer_id', $customerId)->first();
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('frontend.cart.index')->with('error', 'Your cart is empty.');
        }

        $addresses = [];
        /** @var \App\Models\Customer|null $user */
        $user = Auth::guard('buyer')->user();
        if ($user) {
            $addresses = $user->addresses;
        }

        $promotionService = new \App\Services\PromotionService();
        $couponCode = session('applied_coupon');
        $promotionData = $promotionService->applyPromotionsToCart($cart->items, $couponCode);

        // Get enabled payment gateways
        $paymentGateways = \App\Models\PaymentGateway::where('is_enabled', true)->get();

        return view('frontend.checkout.index', compact('cart', 'addresses', 'promotionData', 'paymentGateways'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'shipping_address_id' => Auth::guard('buyer')->check() ? 'required|exists:addresses,id' : 'nullable',
            'payment_method' => 'required|string', // cod, razorpay, etc.
        ]);

        $customerId = Auth::guard('buyer')->id() ?: session('guest_customer_id');
        /** @var \App\Models\ShoppingCart|null $cart */
        $cart = ShoppingCart::with(['items.variant.product.vendor'])->where('customer_id', $customerId)->first();

        if (!$cart || !$cart->items || $cart->items->isEmpty()) {
            return response()->json(['status' => 'error', 'message' => 'Cart is empty.'], 400);
        }

        DB::beginTransaction();
        try {
            $promotionService = new \App\Services\PromotionService();
            $couponCode = session('applied_coupon');
            $promotionData = $promotionService->applyPromotionsToCart($cart->items, $couponCode);

            $order = Order::create([
                'customer_id' => $customerId,
                'shipping_address_id' => $request->shipping_address_id,
                'total_amount' => $promotionData['total'],
                'discount_amount' => $promotionData['total_discount'],
                'coupon_code' => $couponCode,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'order_number' => 'ORD-' . strtoupper(Str::random(10))
            ]);

            $order->load([
                'customer'
              
            ]);
            // Create Order Items
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'sub_order_id' => null, // Bypassing SubOrder
                    'variant_id' => $item->variant_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->variant->discounted_price,
                    'discount_amount' => $promotionData['item_discounts'][$item->id] ?? 0,
                    'tax_amount' => $promotionData['item_taxes'][$item->id] ?? 0,
                    'shipping_amount' => $promotionData['item_shipping'][$item->id] ?? 0,
                    'status' => 'pending'
                ]);
            }

            // Handle Payment Gateways
            if ($request->payment_method !== 'cod') {
                $gatewayManager = new GatewayManager();
                $driver = $gatewayManager->getDriver($request->payment_method);

                if ($request->payment_method === 'razorpay') {
                    $razorpayOrder = $driver->createOrder([
                        'amount' => $order->total_amount,
                        'receipt' => $order->order_number,
                        'notes' => ['order_id' => $order->id]
                    ]);

                    $order->update(['gateway_order_id' => $razorpayOrder['gateway_order_id']]);

                    DB::commit();

                    return response()->json([
                        'status' => 'success',
                        'payment_required' => true,
                        'payment_method' => 'razorpay',
                        'razorpay_order_id' => $razorpayOrder['gateway_order_id'],
                        'amount' => $razorpayOrder['amount'],
                        'key' => $driver->getCredentials()['api_key'],
                        'order_number' => $order->order_number,
                        'customer' => [
                            'name' => Auth::guard('buyer')->user()->name ?? 'Customer',
                            'email' => Auth::guard('buyer')->user()->email ?? '',
                            'contact' => Auth::guard('buyer')->user()->phone ?? '',
                        ]
                    ]);
                }
            }

            // Clear Cart for COD
            $cart->items()->delete();
            $cart->delete();
            session()->forget('applied_coupon');

            DB::commit();

            // Send Notifications (Email & WhatsApp)
            try {
                Mail::to($order->customer->email)->send(new OrderPlacedUserMail($order));
                $adminEmail = get_setting('admin_email', config('mail.from.address'));
                Mail::to($adminEmail)->send(new OrderPlacedAdminMail($order));

                // Send WhatsApp Confirmation
                app(\App\Services\WhatsAppService::class)->sendOrderConfirmation($order);
            } catch (\Exception $e) {
                Log::error('Order Confirmation Notification Error: ' . $e->getMessage());
            }

            if ($request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'payment_required' => false,
                    'redirect_url' => route('frontend.checkout.success', $order->order_number)
                ]);
            }

            return redirect()->route('frontend.checkout.success', $order->order_number);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Checkout Store Error: ' . $e->getMessage(), [
                'customer_id' => $customerId,
                'payment_method' => $request->payment_method,
                'trace' => $e->getTraceAsString()
            ]);
            if ($request->ajax()) {
                return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    /**
     * Verify payment after successful gateway transaction
     */
    public function verifyPayment(Request $request)
    {
        $request->validate([
            'order_number' => 'required|exists:orders,order_number',
            'payment_method' => 'required',
            'payment_details' => 'required|array'
        ]);

        $order = Order::where('order_number', $request->order_number)->firstOrFail();
        $gatewayManager = new GatewayManager();
        $driver = $gatewayManager->getDriver($request->payment_method);

        $isVerified = $driver->verifyPayment($request->payment_details);

        if ($isVerified) {
            DB::beginTransaction();
            try {
                $order->update([
                    'status' => 'processing',
                    'payment_details' => $request->payment_details
                ]);

                // Update order items
                $order->items()->update(['status' => 'processing']);

                // Record payment
                Payment::create([
                    'order_id' => $order->id,
                    'method' => $request->payment_method,
                    'status' => 'success',
                    'amount' => $order->total_amount,
                    'paid_at' => now()
                ]);

                // Clear Cart
                $customerId = Auth::guard('buyer')->id() ?: session('guest_customer_id');
                ShoppingCart::where('customer_id', $customerId)->delete();
                session()->forget('applied_coupon');

                // Trigger Accounting (Ledger entries)
                $accountingService = app(\App\Services\AccountingService::class);
                $accountingService->recordOrderPayment($order);

                DB::commit();

                // Send Notifications (Email & WhatsApp)
                try {
                    Mail::to($order->customer->email)->send(new OrderPlacedUserMail($order));
                    $adminEmail = get_setting('admin_email', config('mail.from.address'));
                    Mail::to($adminEmail)->send(new OrderPlacedAdminMail($order));

                    // Send WhatsApp Confirmation
                    app(\App\Services\WhatsAppService::class)->sendOrderConfirmation($order);
                } catch (\Exception $e) {
                    Log::error('Order Confirmation Notification Error: ' . $e->getMessage());
                }

                Log::info('Payment Verification Successful and Accounting Recorded for Order: ' . $order->order_number);
                return response()->json(['status' => 'success', 'redirect_url' => route('frontend.checkout.success', $order->order_number)]);
            } catch (Exception $e) {
                DB::rollBack();
                Log::error('Payment Verification Transaction Error: ' . $e->getMessage());
                return response()->json(['status' => 'error', 'message' => 'Verification failed: ' . $e->getMessage()], 500);
            }
        }

        Log::warning('Payment Verification Failed (Invalid Signature) for Order: ' . $order->order_number);
        return response()->json(['status' => 'error', 'message' => 'Payment verification failed.'], 400);
    }

    public function success($orderNumber)
    {
        return view('frontend.checkout.success', compact('orderNumber'));
    }
}
