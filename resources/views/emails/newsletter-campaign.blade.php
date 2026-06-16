<x-mail::message>
{!! $body !!}

<x-mail::button :url="config('app.url') . '/shop'">
Shop Now
</x-mail::button>

---
<small>You are receiving this because you subscribed to Lily's Nook newsletters.  
To unsubscribe, reply to this email with "Unsubscribe" in the subject line.</small>

**{{ config('app.name') }} Team**
</x-mail::message>
