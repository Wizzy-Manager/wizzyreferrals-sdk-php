<?php

declare(strict_types=1);

namespace Wemove\WizzyreferralsSdkPhp\Exceptions;

class TooManyRequestsException extends ApiException
{
    public function retryAfter(): ?int
    {
        return isset($this->response['retry_after'])
            ? (int) $this->response['retry_after']
            : null;
    }
}
