<?php

declare(strict_types=1);

namespace Wemove\WizzyreferralsSdkPhp\Exceptions;

use RuntimeException;

class ApiException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $statusCode,
        public readonly array $response = [],
    ) {
        parent::__construct($message, $statusCode);
    }
}
