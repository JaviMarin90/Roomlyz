<?php

namespace App\Services;

class PublishResult
{
    private function __construct(
        public readonly bool $ok,
        public readonly string $message,
        public readonly ?string $domain = null,
    ) {
    }

    public static function success(string $output, string $domain): self
    {
        return new self(true, $output, $domain);
    }

    public static function failure(string $message): self
    {
        return new self(false, $message);
    }
}
