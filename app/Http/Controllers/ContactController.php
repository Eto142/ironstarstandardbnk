<?php

namespace App\Http\Controllers;

use App\Mail\ContactAutoReply;
use App\Mail\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:10000'],
        ]);

        // Send admin notification — failure here must not block the auto-reply
        try {
            Mail::to(config('services.contact.recipient'))
                ->send(new ContactMessage(
                    $validated['email'],
                    $validated['subject'],
                    $validated['message'],
                ));
        } catch (\Throwable $e) {
            Log::error('ContactController: failed to send admin notification', [
                'from'    => $validated['email'],
                'subject' => $validated['subject'],
                'error'   => $e->getMessage(),
            ]);
        }

        // Send auto-reply to the user
        try {
            Mail::to($validated['email'])
                ->send(new ContactAutoReply($validated['subject']));
        } catch (\Throwable $e) {
            Log::error('ContactController: failed to send auto-reply', [
                'to'      => $validated['email'],
                'subject' => $validated['subject'],
                'error'   => $e->getMessage(),
            ]);
        }

        return redirect()->route('contact')
            ->with('status', 'Your message has been sent. A confirmation email is on its way.');
    }
}
