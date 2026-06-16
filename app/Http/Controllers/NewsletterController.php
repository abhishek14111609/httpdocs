<?php

namespace App\Http\Controllers;

use App\Mail\NewsletterConfirmationMail;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ]);

        $subscriber = NewsletterSubscriber::query()->firstOrNew([
            'email' => $validated['email'],
        ]);

        $subscriber->source = $request->input('source', 'website');
        $subscriber->ip_address = $request->ip();
        $subscriber->status = 'active';

        if (Auth::check() && ! $subscriber->user_id) {
            $subscriber->user_id = Auth::id();
        }

        $isNew = !$subscriber->exists;
        $subscriber->save();

        if ($isNew) {
            try {
                Mail::to($subscriber->email)->send(new NewsletterConfirmationMail($subscriber->email));
            } catch (\Throwable) {}
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Thanks for subscribing to the newsletter!',
            ]);
        }

        return back()->with('status', 'Thanks for subscribing to the newsletter!');
    }
}
