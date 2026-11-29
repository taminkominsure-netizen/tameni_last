<?php

namespace App\Domains\Motor\Listeners;

use App\Domains\Motor\Events\PolicyIssued;
use App\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

/**
 * Send Policy Document Listener
 *
 * Sends policy document to customer and creates notification.
 */
final class SendPolicyDocument implements ShouldQueue
{
    public function handle(PolicyIssued $event): void
    {
        // Create notification for customer
        Notification::create([
            'user_id' => $event->client->id,
            'type' => 'policy_issued',
            'title' => 'تم إصدار وثيقة التأمين',
            'message' => "تم إصدار وثيقة التأمين رقم {$event->policyNumber} بنجاح",
            'data' => json_encode([
                'policy_number' => $event->policyNumber,
                'policy_details' => $event->policyDetails,
            ]),
            'read_at' => null,
        ]);

        Log::info('Policy issued', [
            'client_id' => $event->client->id,
            'policy_number' => $event->policyNumber,
        ]);

        // TODO: Send email/SMS in future
    }
}
