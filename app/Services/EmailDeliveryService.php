<?php

namespace App\Services;

use App\Jobs\SendCrmEmail;
use App\Mail\CrmEmailMessage;
use App\Models\Email;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Throwable;

class EmailDeliveryService
{
    public function queue(Email $email): void
    {
        $email->update([
            'status' => 'queued',
            'failure_reason' => null,
        ]);

        SendCrmEmail::dispatch($email)->afterCommit();
    }

    public function send(Email $email): void
    {
        $email->loadMissing('contact');

        if (blank($email->contact?->email)) {
            $email->update(['status' => 'failed', 'failure_reason' => 'The contact has no email address.']);

            throw new RuntimeException('The contact has no email address.');
        }

        try {
            Mail::to($email->contact->email)->send(new CrmEmailMessage($email));
            $email->update([
                'status' => 'sent',
                'sent_at' => now(),
                'failure_reason' => null,
            ]);
        } catch (Throwable $exception) {
            $email->update([
                'status' => 'failed',
                'failure_reason' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }
}
