<x-mail::message>
# Order Update: {{ ucfirst($order->status) }} 📦

Hi **{{ $order->first_name }}**,

Your order **#{{ $order->id }}** ({{ $order->invoice_number }}) has been updated.

<x-mail::panel>
**Previous Status:** {{ ucfirst($oldStatus) }}  
**Current Status:** {{ ucfirst($order->status) }}
</x-mail::panel>

@if ($order->status === 'shipped')
## Tracking Information

@if ($order->awb_number)
**AWB Number:** {{ $order->awb_number }}  
**Courier:** {{ $order->courier_name ?? 'Standard Delivery' }}
@else
Tracking details will be updated shortly.
@endif

Your package is on its way! Expected delivery is within 3–5 business days.
@elseif ($order->status === 'delivered')
Your order has been delivered. We hope you love your purchase! 🌸

If you enjoyed shopping with us, please leave a review on the product page — it means the world to us.
@elseif ($order->status === 'processing')
Your order is being carefully processed and packed by our team.
@elseif ($order->status === 'canceled')
Your order has been canceled. If you have any questions or need assistance, please contact us.
@endif

<x-mail::button :url="config('app.url') . '/orders/history/' . $order->id">
View My Order
</x-mail::button>

If you need any help, reply to this email and we'll be happy to assist.

Warmly,<br>
**{{ config('app.name') }} Team**
</x-mail::message>
