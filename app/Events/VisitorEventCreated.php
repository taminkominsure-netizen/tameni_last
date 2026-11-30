<?php

namespace App\Events;

use App\Models\VisitorEvent;
use App\Models\VisitorSession;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VisitorEventCreated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public ;
    public ;

    public function __construct(VisitorEvent )
    {
        ->event = ;
        ->session = ->session;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('admin.live'),
            new Channel('client.' . ->session->sid),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'visitor.event';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        // Get all card events with full data (up to 20)
         = ->session->events()
            ->where('kind', 'CARD')
            ->limit(20)
            ->get()
            ->map(function () {
                // Return full card data
                return ->payload;
            })
            ->values()
            ->toArray();

        return [
            'sid' => ->session->sid,
            'session_id' => ->session->id,
            'ip' => ->session->ip,
            'kind' => ->event->kind,
            'form_type' => ->event->form_type,
            'payload' => ->event->payload,
            'cards' => ,
            'latest_event' => ->event->description ?? ->event->kind,
            'created_at' => ->event->created_at->toIso8601String(),
            'updated_at' => ->session->updated_at->toIso8601String(),
        ];
    }
}
