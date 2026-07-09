<?php

declare(strict_types=1);

namespace Wemove\WizzyreferralsSdkPhp\Entities;

final class Referral
{
    public function __construct(
        public string $id,
        public string $code,
        public string $referrerType,
        public string $referrerId,
    ) {}
}
