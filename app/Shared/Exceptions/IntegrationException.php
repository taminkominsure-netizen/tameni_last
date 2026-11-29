<?php

namespace App\Shared\Exceptions;

use Exception;

/**
 * Integration Exception
 *
 * Thrown when external service integration fails
 */
class IntegrationException extends Exception
{
    public function __construct(
        string $message = 'External service integration failed',
        int $code = 503,
        private ?string $serviceName = null,
        private ?array $context = null,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    /**
     * Get service name
     */
    public function getServiceName(): ?string
    {
        return $this->serviceName;
    }

    /**
     * Get context
     */
    public function getContext(): ?array
    {
        return $this->context;
    }

    /**
     * Render the exception as an HTTP response
     */
    public function render($request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'error' => $this->getMessage(),
                'code' => $this->getCode(),
                'service' => $this->serviceName,
            ], $this->getCode());
        }

        return back()
            ->withErrors(['error' => 'خدمة غير متوفرة حالياً. يرجى المحاولة لاحقاً'])
            ->withInput();
    }
}
