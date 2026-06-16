<?php

namespace App\Providers;

use App\Models\WishlistItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Symfony\Component\Mailer\Transport\Smtp\Stream\SocketStream;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('layouts.app', function ($view): void {
            $user = Auth::user();
            $view->with([
                'cartCount'     => $user ? (int) $user->cartItems()->sum('quantity') : 0,
                'wishlistCount' => $user ? (int) WishlistItem::query()->where('user_id', $user->id)->count() : 0,
            ]);
        });

        // Fix Plesk shared SSL certificate verification failure
        Mail::extend('smtp', function () {
            $transport = new EsmtpTransport(
                host: config('mail.mailers.smtp.host'),
                port: (int) config('mail.mailers.smtp.port'),
                tls: true,
            );

            $transport->setUsername(config('mail.mailers.smtp.username'));
            $transport->setPassword(config('mail.mailers.smtp.password'));

            /** @var SocketStream $stream */
            $stream = $transport->getStream();
            $stream->setStreamOptions([
                'ssl' => [
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true,
                ],
            ]);

            return $transport;
        });
    }
}
