<?php

namespace App\Http\Controllers;

use App\Mail\ContactAutoReply;
use App\Mail\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        Mail::to(config('services.contact.recipient'))
            ->send(new ContactMessage(
                $validated['email'],
                $validated['subject'],
                $validated['message'],
            ));

        Mail::to($validated['email'])
            ->send(new ContactAutoReply($validated['subject']));

        return redirect()->route('contact')
            ->with('status', 'Your message has been sent. A confirmation email is on its way.');
    }
}
