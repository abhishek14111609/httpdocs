<x-mail::message>
# Order Confirmed! 🎉

Hi **{{ $order->first_name }}**,

Thank you for shopping with Lily's Nook. Your payment was successful and your order is being prepared.

<x-mail::panel>
**Order #{{ $order->id }}** &nbsp;|&nbsp; Invoice: {{ $order->invoice_number }}  
Placed on: {{ $order->ordered_at?->format('d M, Y') }}  
Payment: {{ ucfirst($order->payment_method) }} — **{{ ucfirst($order->payment_status) }}**
</x-mail::panel>

## Items Ordered

| Item | Size | Qty | Price |
|------|------|-----|-------|
@foreach ($order->items as $item)
| {{ $item->product_name }} | {{ $item->size ?: 'One Size' }} | {{ $item->quantity }} | ₹{{ number_format($item->price * $item->quantity, 2) }} |
@endforeach

| | | | |
|---|---|---|---|
| **Subtotal** | | | ₹{{ number_format(max(0, $order->total - $order->shipping_fee - $order->tax_amount), 2) }} |
| **Shipping** | | | ₹{{ number_format($order->shipping_fee, 2) }} |
| **Tax (GST)** | | | ₹{{ number_format($order->tax_amount, 2) }} |
| **Grand Total** | | | **₹{{ number_format($order->total, 2) }}** |

## Delivery Address

{{ $order->first_name }} {{ $order->last_name }}  
{{ $order->address }}, {{ $order->city }} – {{ $order->zip }}  
Phone: {{ $order->phone }}

> 📎 Your **Tax Invoice PDF** is attached to this email.

<x-mail::button :url="config('app.url') . '/orders/history/' . $order->id">
View Order Details
</x-mail::button>

We'll send you another email when your order is shipped with tracking info.

Warmly,<br>
**{{ config('app.name') }} Team**
</x-mail::message>
