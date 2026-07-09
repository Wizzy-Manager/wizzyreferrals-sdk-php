<?php

declare(strict_types=1);

namespace Wemove\WizzyreferralsSdkPhp\Entities;

final readonly class Campaign
{
    public function __construct(
        public string $id,
        public string $name,
        public string $slug,
    ) {}
}
