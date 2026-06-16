<x-mail::message>
# You're In! 🌸

Thank you for subscribing to the **Lily's Nook** newsletter.

<x-mail::panel>
You'll be among the first to know about:
- **New collection launches**
- **Exclusive member offers**
- **Seasonal sales and events**
- **Style tips for little ones**
</x-mail::panel>

<x-mail::button :url="config('app.url') . '/shop'">
Explore Our Collection
</x-mail::button>

If you did not subscribe to this newsletter, you can safely ignore this email.

Warmly,<br>
**{{ config('app.name') }} Team**
</x-mail::message>
