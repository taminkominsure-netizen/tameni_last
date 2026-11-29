<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FormSubmitted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $formId;
    public string $status;
    public array $data;
    public ?array $errors;
    public string $timestamp;
    public string $message;

    /**
     * Create a new event instance.
     */
    public function __construct(
        string $formId,
        string $status = 'success',
        array $data = [],
        ?array $errors = null,
        string $message = ''
    ) {
        $this->formId = $formId;
        $this->status = $status;
        $this->data = $data;
        $this->errors = $errors;
        $this->timestamp = now()->format('Y-m-d H:i:s');
        $this->message = $message ?: ($status === 'success' ? 'تم إرسال النموذج بنجاح' : 'حدث خطأ في الإرسال');
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('realtime-forms'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'form.submitted';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'formId' => $this->formId,
            'status' => $this->status,
            'data' => $this->data,
            'errors' => $this->errors,
            'timestamp' => $this->timestamp,
            'message' => $this->message,
        ];
    }
}
