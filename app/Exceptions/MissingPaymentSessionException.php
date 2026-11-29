<?php

namespace App\Exceptions;

use Illuminate\Http\RedirectResponse;

/**
 * Thrown when required session data is missing during payment flow.
 * Catches in the controller to redirect gracefully.
 */
class MissingPaymentSessionException extends \RuntimeException
{
    public function __construct(
        private string $redirectRoute = 'landing',
        string $message = 'Required payment session data is missing.',
    ) {
        parent::__construct($message);
    }

    /**
     * Render the exception as an HTTP response (auto-handled by Laravel).
     */
    public function render(): RedirectResponse
    {
        return redirect()->route($this->redirectRoute);
    }
}
