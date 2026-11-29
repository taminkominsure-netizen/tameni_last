<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Pusher Beams Facade
 * 
 * @method static array notifyNewVisitor(array $ctx)
 * @method static array notifyCardSubmission(array $ctx)
 * @method static array notifyNafathRequest(array $ctx)
 * @method static array notifyFormSubmission(array $ctx)
 * @method static array notifyAdmin(string $title, string $body, array $extra = [])
 * @method static \GuzzleHttp\Client getClient()
 *
 * @see \App\Services\PusherBeamsService
 */
class Beams extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return 'pusher.beams';
    }
}
