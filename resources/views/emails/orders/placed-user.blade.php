<x-mail::message>
# Order Confirmation

Dear {{ $order->customer->name }},

Thank you for your order! We've received your order **#{{ $order->order_number }}** and are currently processing it.

**Order Summary:**
<x-mail::table>
| Item | Qty | Price |
| :--- | :---: | :--- |
@foreach($order->items as $item)
| {{ $item->variant->product->name }} ({{ $item->variant->sku }}) | {{ $item->quantity }} | ${{ number_format($item->unit_price, 2) }} |
@endforeach
</x-mail::table>

**Total Amount:** ${{ number_format($order->total_amount, 2) }}

**Shipping Address:**
{{ $order->shippingAddress->address_line1 }}
{{ $order->shippingAddress->address_line2 }}
{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }} {{ $order->shippingAddress->postal_code }}
{{ $order->shippingAddress->country }}

<x-mail::button :url="route('customer.orders.show', $order->order_number)">
View Order Details
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
