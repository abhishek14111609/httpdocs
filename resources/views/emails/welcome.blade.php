<x-mail::message>
# Welcome to Lily's Nook, {{ $user->name }}! 🌸

Thank you for creating an account with us. We're thrilled to have you as part of our community.

Your account is ready. Here's what you can do:

<x-mail::panel>
- Browse and shop our exclusive collections
- Save favourites to your wishlist
- Track your orders in real-time
- Download invoice PDFs for every purchase
</x-mail::panel>

<x-mail::button :url="config('app.url') . '/shop'">
Start Shopping
</x-mail::button>

If you have any questions, simply reply to this email and we'll be happy to help.

Warmly,<br>
**{{ config('app.name') }} Team**
</x-mail::message>
