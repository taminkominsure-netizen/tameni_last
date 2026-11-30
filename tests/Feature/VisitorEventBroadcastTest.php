<?php

namespace Tests\Feature;

use App\Events\VisitorEventCreated;
use App\Models\VisitorEvent;
use App\Models\VisitorSession;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Tests\TestCase;

class VisitorEventBroadcastTest extends TestCase
{
    /**
     * Test VisitorEventCreated broadcasts on private-admin.live with full synthetic payload & card data.
     */
    public function test_visitor_event_broadcasts_on_private_channel_with_full_synthetic_data(): void
    {
         = new VisitorSession();
        ->id = 999;
        ->sid = (string) Str::uuid();
        ->ip = '192.168.1.100';
        ->updated_at = Carbon::now();

         = [
            'card_number' => 'SYNTHETIC_TEST_CARD_4111_0000',
            'card_holder' => 'SYNTHETIC TEST USER',
            'expiry' => '99/99',
            'cvv' => '999',
            'otp' => '000000',
            'step' => 'payment_verification',
        ];

         = new VisitorEvent();
        ->id = 1234;
        ->visitor_session_id = ->id;
        ->kind = 'CARD';
        ->form_type = 'insurance_payment';
        ->metadata = ;
        ->created_at = Carbon::now();
        ->setRelation('session', );

         = new VisitorEventCreated();

        // 1. Assert channels
         = ->broadcastOn();
        ->assertCount(2, );

         = [0];
        ->assertInstanceOf(PrivateChannel::class, );
        ->assertEquals('private-admin.live', ->name);

         = [1];
        ->assertInstanceOf(Channel::class, );
        ->assertEquals('client.' . ->sid, ->name);

        // 2. Assert broadcast name
        ->assertEquals('visitor.event', ->broadcastAs());

        // 3. Assert broadcast payload integrity
         = ->broadcastWith();

        ->assertEquals(->sid, ['sid']);
        ->assertEquals(999, ['session_id']);
        ->assertEquals('192.168.1.100', ['ip']);
        ->assertEquals('CARD', ['kind']);
        ->assertEquals('insurance_payment', ['form_type']);

        // Assert full synthetic payload is intact without truncation or modification
        ->assertEquals(, ['payload']);
        ->assertEquals('SYNTHETIC_TEST_CARD_4111_0000', ['payload']['card_number']);
        ->assertEquals('999', ['payload']['cvv']);
        ->assertEquals('000000', ['payload']['otp']);
    }
}
