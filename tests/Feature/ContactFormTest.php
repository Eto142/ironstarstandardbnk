<?php

namespace Tests\Feature;

use App\Mail\ContactAutoReply;
use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    public function test_contact_submission_notifies_support_and_sends_an_automatic_reply(): void
    {
        Mail::fake();
        config(['services.contact.recipient' => 'support@example.com']);

        $this->post(route('contact.store'), [
            'email' => 'customer@example.com',
            'subject' => 'Account inquiry',
            'message' => 'I need help with my account.',
        ])
            ->assertRedirect(route('contact'))
            ->assertSessionHas('status');

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail): bool {
            return $mail->hasTo('support@example.com')
                && $mail->senderEmail === 'customer@example.com'
                && $mail->messageSubject === 'Account inquiry'
                && $mail->messageBody === 'I need help with my account.';
        });

        Mail::assertSent(ContactAutoReply::class, function (ContactAutoReply $mail): bool {
            return $mail->hasTo('customer@example.com')
                && $mail->messageSubject === 'Account inquiry';
        });
    }

    public function test_invalid_contact_submission_does_not_send_email(): void
    {
        Mail::fake();

        $this->from(route('contact'))
            ->post(route('contact.store'), [
                'email' => 'not-an-email',
                'subject' => '',
                'message' => '',
            ])
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['email', 'subject', 'message']);

        Mail::assertNothingSent();
    }
}
