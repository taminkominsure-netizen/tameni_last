<?php

namespace App\Domains\Customer\Listeners;

use App\Domains\Customer\Events\CustomerRegistered;
use App\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

/**
 * Send Welcome Notification Listener
 *
 * Sends welcome message to newly registered customers.
 */
final class SendWelcomeNotification implements ShouldQueue
{
    public function handle(CustomerRegistered $event): void
    {
        Notification::create([
            'user_id' => $event->client->id,
            'type' => 'welcome',
            'title' => 'مرحباً بك في تأمينون',
            'message' => 'نشكرك على تسجيلك في منصة تأمينون. يمكنك الآن البدء في الحصول على عرض أسعار التأمين.',
            'data' => json_encode([
                'registration_channel' => $event->registrationChannel,
            ]),
            'read_at' => null,
        ]);

        Log::info('Customer registered', $event->toArray());
    }
}
