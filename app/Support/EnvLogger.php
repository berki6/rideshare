<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;

class EnvLogger
{
    /**
     * Log at debug level only in local or testing environments.
     *
     * @param  array|mixed  $context
     */
    public static function debug(string $message, $context = []): void
    {
        if (app()->environment('local', 'testing')) {
            // Normalize context to array for Log::debug
            $ctx = is_array($context) ? $context : [$context];
            Log::debug($message, $ctx);
        }
    }
}
