<?php

namespace App\Domains\Motor\Events;

use App\Models\Client;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Policy Issued Event
 *
 * Fired when an insurance policy is successfully issued.
 */
final class PolicyIssued
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public readonly Client $client,
        public readonly string $policyNumber,
        public readonly array $policyDetails = []
    ) {}

    public function toArray(): array
    {
        return [
            'client_id' => $this->client->id,
            'policy_number' => $this->policyNumber,
            'policy_details' => $this->policyDetails,
            'issued_at' => now()->toISOString(),
        ];
    }
}
