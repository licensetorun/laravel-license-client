<?php

namespace Licensetorun\LicenseClient;

use Illuminate\Support\Arr;

/**
 * Immutable wrapper around an API response. Never throws — inspect ->ok().
 */
class LicenseResult
{
    /**
     * @param  array<string, mixed>  $body
     */
    public function __construct(
        public readonly bool $ok,
        public readonly int $status,
        public readonly array $body = [],
    ) {}

    public function ok(): bool
    {
        return $this->ok;
    }

    public function failed(): bool
    {
        return ! $this->ok;
    }

    /** Stable machine-readable error code (e.g. "license_expired"), or null. */
    public function error(): ?string
    {
        return $this->body['error'] ?? null;
    }

    public function message(): ?string
    {
        return $this->body['message'] ?? null;
    }

    /**
     * The license summary block, when present.
     *
     * @return array<string, mixed>
     */
    public function license(): array
    {
        return (array) ($this->body['license'] ?? []);
    }

    /** Dot-access into the response body. */
    public function get(string $key, mixed $default = null): mixed
    {
        return Arr::get($this->body, $key, $default);
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return $this->body;
    }
}
