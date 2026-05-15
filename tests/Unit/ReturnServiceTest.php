<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\ReturnService;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shipment;
use App\Models\Customer;
use App\Models\Vendor;
use App\Models\Brand;
use App\Models\Address;
use App\Models\Country;
use App\Models\State;
use App\Models\ReturnReason;
use App\Models\ReturnRequest;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Carbon\Carbon;

class ReturnServiceTest extends TestCase
{
    use DatabaseTransactions;

    protected $returnService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->returnService = new ReturnService();
    }

    public function test_validate_return_eligibility_not_delivered()
    {
        $orderItem = $this->createMockOrderStructure(['delivered' => false]);
        $result = $this->returnService->validateReturnEligibility($orderItem->id);

        $this->assertFalse($result['eligible']);
        $this->assertStringContainsString('not been delivered', $result['message']);
    }

    public function test_validate_return_eligibility_non_returnable()
    {
        $orderItem = $this->createMockOrderStructure(['delivered' => true, 'is_returnable' => false]);
        $result = $this->returnService->validateReturnEligibility($orderItem->id);

        $this->assertFalse($result['eligible']);
        $this->assertStringContainsString('non-returnable', $result['message']);
    }

    public function test_validate_return_eligibility_outside_window()
    {
        $orderItem = $this->createMockOrderStructure([
            'delivered' => true, 
            'is_returnable' => true, 
            'return_window_days' => 7,
            'delivered_at' => Carbon::now()->subDays(10)
        ]);
        $result = $this->returnService->validateReturnEligibility($orderItem->id);

        $this->assertFalse($result['eligible']);
        $this->assertStringContainsString('window of 7 days has expired', $result['message']);
    }

    public function test_validate_return_eligibility_success()
    {
        $orderItem = $this->createMockOrderStructure([
            'delivered' => true, 
            'is_returnable' => true, 
            'return_window_days' => 7,
            'delivered_at' => Carbon::now()->subDays(2)
        ]);
        $result = $this->returnService->validateReturnEligibility($orderItem->id);

        $this->assertTrue($result['eligible']);
    }

    public function test_create_return_request_success()
    {
        $orderItem = $this->createMockOrderStructure([
            'delivered' => true, 
            'is_returnable' => true, 
            'return_window_days' => 7,
            'delivered_at' => Carbon::now()->subDays(2)
        ]);

        $reason = ReturnReason::create(['title' => 'Damaged', 'type' => 'both']);

        $data = [
            'order_id' => $orderItem->order_id,
            'customer_id' => $orderItem->order->customer_id,
            'items' => [
                [
                    'order_item_id' => $orderItem->id,
                    'quantity' => 1,
                    'reason_id' => $reason->id,
                    'type' => 'return',
                    'description' => 'Product arrived broken'
                ]
            ]
        ];

        $returnRequest = $this->returnService->createReturnRequest($data);

        $this->assertInstanceOf(ReturnRequest::class, $returnRequest);
        $this->assertEquals(ReturnService::STATUS_REQUESTED, $returnRequest->status);
        $this->assertDatabaseHas('return_requests', ['id' => $returnRequest->id]);
        $this->assertDatabaseHas('return_request_items', ['return_request_id' => $returnRequest->id]);
        $this->assertDatabaseHas('return_status_history', ['return_request_id' => $returnRequest->id, 'status' => ReturnService::STATUS_REQUESTED]);
    }

    public function test_approve_return_success()
    {
        $orderItem = $this->createMockOrderStructure(['delivered' => true, 'is_returnable' => true]);
        $reason = ReturnReason::create(['title' => 'Damaged', 'type' => 'both']);
        $returnRequest = $this->returnService->createReturnRequest([
            'order_id' => $orderItem->order_id,
            'customer_id' => $orderItem->order->customer_id,
            'items' => [['order_item_id' => $orderItem->id, 'quantity' => 1, 'reason_id' => $reason->id, 'type' => 'return']]
        ]);

        $this->returnService->approveReturn($returnRequest->id, 'admin');

        $this->assertEquals(ReturnService::STATUS_APPROVED, $returnRequest->fresh()->status);
        $this->assertDatabaseHas('return_status_history', ['return_request_id' => $returnRequest->id, 'status' => ReturnService::STATUS_APPROVED]);
    }

    public function test_process_qc_passed_return_refunds()
    {
        try {
            $orderItem = $this->createMockOrderStructure(['delivered' => true, 'is_returnable' => true]);
            $reason = ReturnReason::create(['title' => 'Damaged', 'type' => 'both']);
            $returnRequest = $this->returnService->createReturnRequest([
                'order_id' => $orderItem->order_id,
                'customer_id' => $orderItem->order->customer_id,
                'items' => [['order_item_id' => $orderItem->id, 'quantity' => 1, 'reason_id' => $reason->id, 'type' => 'return']]
            ]);

            $this->returnService->processQC($returnRequest->id, true, 'Excellent condition');

            $this->assertEquals(ReturnService::STATUS_REFUNDED, $returnRequest->fresh()->status);
            $this->assertDatabaseHas('refund_transactions', ['return_request_id' => $returnRequest->id]);
        } catch (\Throwable $e) {
            echo "\nRefund Error: " . $e->getMessage() . "\n";
            if (method_exists($e, 'getSql')) echo "SQL: " . $e->getSql() . "\n";
            throw $e;
        }
    }

    public function test_process_qc_passed_replacement_creates_order()
    {
        try {
            $orderItem = $this->createMockOrderStructure(['delivered' => true, 'is_returnable' => true]);
            $reason = ReturnReason::create(['title' => 'Damaged', 'type' => 'both']);
            $returnRequest = $this->returnService->createReturnRequest([
                'order_id' => $orderItem->order_id,
                'customer_id' => $orderItem->order->customer_id,
                'items' => [['order_item_id' => $orderItem->id, 'quantity' => 1, 'reason_id' => $reason->id, 'type' => 'replacement']]
            ]);

            $this->returnService->processQC($returnRequest->id, true, 'Looks good');

            $this->assertEquals(ReturnService::STATUS_REPLACEMENT_CREATED, $returnRequest->fresh()->status);
        } catch (\Throwable $e) {
            echo "\nReplacement Error: " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    public function test_process_qc_failed_rejects()
    {
        $orderItem = $this->createMockOrderStructure(['delivered' => true, 'is_returnable' => true]);
        $reason = ReturnReason::create(['title' => 'Damaged', 'type' => 'both']);
        $returnRequest = $this->returnService->createReturnRequest([
            'order_id' => $orderItem->order_id,
            'customer_id' => $orderItem->order->customer_id,
            'items' => [['order_item_id' => $orderItem->id, 'quantity' => 1, 'reason_id' => $reason->id, 'type' => 'return']]
        ]);

        $this->returnService->processQC($returnRequest->id, false, 'Tampered seal');

        $this->assertEquals(ReturnService::STATUS_REJECTED, $returnRequest->fresh()->status);
        $this->assertDatabaseHas('return_status_history', [
            'return_request_id' => $returnRequest->id, 
            'status' => ReturnService::STATUS_REJECTED,
            'remarks' => 'Quality Check failed: Tampered seal'
        ]);
    }

    private function createMockOrderStructure(array $options)
    {
        $customer = Customer::create(['name' => 'Test Customer', 'email' => 'test_service_' . uniqid() . '@example.com', 'password' => 'secret']);
        $vendor = Vendor::create(['name' => 'Test Vendor', 'email' => 'vendor_service_' . uniqid() . '@example.com', 'password' => 'secret']);
        $brand = Brand::create(['name' => 'Test Brand']);

        $country = Country::firstOrCreate(['iso_code' => 'IN'], ['name' => 'India']);
        $state = State::firstOrCreate(['code' => 'DL'], ['country_id' => $country->id, 'name' => 'Delhi', 'gst_code' => '07']);

        $address = Address::create([
            'customer_id' => $customer->id,
            'full_name' => 'Test Customer',
            'phone' => '1234567890',
            'street' => 'Test Street',
            'city' => 'Test City',
            'state_id' => $state->id,
            'country_id' => $country->id,
            'postal_code' => '110001',
            'is_default' => true
        ]);

        $product = Product::create([
            'name' => 'Test Product',
            'description' => 'Description',
            'base_price' => 100,
            'vendor_id' => $vendor->id,
            'brand_id' => $brand->id,
            'is_returnable' => $options['is_returnable'] ?? true,
            'return_window_days' => $options['return_window_days'] ?? 7,
            'slug' => 'test-product-' . uniqid(),
            'status' => 'active'
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'TEST-SKU-' . uniqid(),
            'price' => 100,
            'stock_quantity' => 10,
        ]);

        $order = Order::create([
            'customer_id' => $customer->id,
            'shipping_address_id' => $address->id,
            'status' => 'delivered',
            'total_amount' => 100,
            'order_number' => 'ORD-' . strtoupper(uniqid()),
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'variant_id' => $variant->id,
            'quantity' => 1,
            'unit_price' => 100,
        ]);

        if ($options['delivered'] ?? false) {
            Shipment::create([
                'order_id' => $order->id,
                'carrier' => 'Test Carrier',
                'tracking_number' => 'TEST-' . uniqid(),
                'status' => 'delivered',
                'shipped_at' => Carbon::now()->subDays(5),
                'delivered_at' => $options['delivered_at'] ?? Carbon::now()->subDays(1),
            ]);
        }

        return $orderItem;
    }
}
