<x-mail::message>
# New Order Received

A new order **#{{ $order->order_number }}** has been placed.

**Customer Details:**
- Name: {{ $order->customer->name }}
- Email: {{ $order->customer->email }}

**Order Summary:**
<x-mail::table>
| Item | Qty | Price |
| :--- | :---: | :--- |
@foreach($order->items as $item)
| {{ $item->variant->product->name }} ({{ $item->variant->sku }}) | {{ $item->quantity }} | ${{ number_format($item->unit_price, 2) }} |
@endforeach
</x-mail::table>

**Total Amount:** ${{ number_format($order->total_amount, 2) }}

<x-mail::button :url="route('admin.orders.show', $order->id)">
Manage Order
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
