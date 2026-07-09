<?php

declare(strict_types=1);

namespace Wemove\WizzyreferralsSdkPhp\Entities;

final class ResolvedReferral
{
    public function __construct(
        public Referral $referral,
        public string $attributionToken,
    ) {}
}
