<x-mail::message>
# Reset Your Password

Hi,

You are receiving this email because we received a password reset request for your account.

<x-mail::button :url="$url">
Reset Password
</x-mail::button>

This password reset link will expire in **{{ $count }} minutes**.

If you did not request a password reset, no further action is required.

Warmly,<br>
**{{ config('app.name') }} Team**
</x-mail::message>
