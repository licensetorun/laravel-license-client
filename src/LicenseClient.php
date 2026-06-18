<?php

namespace Licensetorun\LicenseClient;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Talks to the Licensetorun.com public licensing API on behalf of a single
 * product. All methods return a LicenseResult and never throw.
 *
 * @see https://licensetorun.com — issue keys & releases in the dashboard.
 */
class LicenseClient
{
    /**
     * @param  array<string, mixed>  $config
     */
    public function __construct(private array $config) {}

    /** Activate this installation and consume a seat. */
    public function activate(?string $instance = null, array $extra = []): LicenseResult
    {
        return $this->post('activate', array_merge([
            'instance' => $this->instance($instance),
        ], $extra));
    }

    /** Release the seat held by this installation. */
    public function deactivate(?string $instance = null): LicenseResult
    {
        $result = $this->post('deactivate', ['instance' => $this->instance($instance)]);
        $this->forgetCache();

        return $result;
    }

    /**
     * Validate the license + this installation. Cached for the configured TTL
     * so it's cheap to call on every request. Pass $fresh to bypass the cache.
     */
    public function validate(?string $instance = null, bool $fresh = false): LicenseResult
    {
        $ttl = (int) ($this->config['cache']['ttl'] ?? 0);
        $instance = $this->instance($instance);

        if (! $fresh && $ttl > 0) {
            $cached = Cache::get($this->cacheKey($instance));
            if (is_array($cached)) {
                return new LicenseResult($cached['ok'], $cached['status'], $cached['body']);
            }
        }

        $result = $this->post('validate', ['instance' => $instance]);

        if ($ttl > 0) {
            Cache::put($this->cacheKey($instance), [
                'ok' => $result->ok,
                'status' => $result->status,
                'body' => $result->body,
            ], $ttl);
        }

        return $result;
    }

    /** Convenience boolean wrapper over the cached validate(). */
    public function isValid(?string $instance = null): bool
    {
        return $this->validate($instance)->ok();
    }

    /** Move this seat to a new installation. */
    public function swap(string $fromInstance, string $toInstance, array $extra = []): LicenseResult
    {
        $result = $this->post('swap', array_merge([
            'from_instance' => $fromInstance,
            'to_instance' => $toInstance,
        ], $extra));
        $this->forgetCache();

        return $result;
    }

    /** List the installations currently holding a seat. */
    public function activations(): LicenseResult
    {
        return $this->post('activations', []);
    }

    /** Ask the update server whether a newer release exists. */
    public function checkForUpdate(string $currentVersion, ?string $instance = null): LicenseResult
    {
        return $this->get('update', [
            'instance' => $this->instance($instance),
            'version' => $currentVersion,
        ]);
    }

    /* --------------------------------------------------------------------- */

    private function post(string $path, array $payload): LicenseResult
    {
        return $this->send(fn () => $this->http()->asForm()->post($this->url($path), array_merge([
            'license_key' => $this->config['license_key'],
        ], $payload)));
    }

    private function get(string $path, array $query): LicenseResult
    {
        return $this->send(fn () => $this->http()->get($this->url($path), array_merge([
            'license_key' => $this->config['license_key'],
        ], $query)));
    }

    private function send(callable $request): LicenseResult
    {
        try {
            $response = $request();

            return new LicenseResult($response->successful(), $response->status(), (array) $response->json());
        } catch (Throwable $e) {
            return new LicenseResult(false, 0, ['error' => 'network_error', 'message' => $e->getMessage()]);
        }
    }

    private function http()
    {
        return Http::acceptJson()->timeout((int) ($this->config['timeout'] ?? 15));
    }

    private function url(string $path): string
    {
        return rtrim((string) $this->config['api_base'], '/')
            .'/api/v1/products/'.rawurlencode((string) $this->config['product_id'])
            .'/'.ltrim($path, '/');
    }

    /** Resolve the install identity, deriving a stable one if not configured. */
    private function instance(?string $override): string
    {
        if ($override) {
            return $override;
        }
        if (! empty($this->config['instance'])) {
            return (string) $this->config['instance'];
        }

        $host = parse_url((string) config('app.url'), PHP_URL_HOST);

        return $host ?: (gethostname() ?: 'app');
    }

    private function cacheKey(string $instance): string
    {
        return ($this->config['cache']['key'] ?? 'licensing.validation').':'.sha1($this->config['product_id'].'|'.$instance);
    }

    private function forgetCache(): void
    {
        Cache::forget($this->cacheKey($this->instance(null)));
    }
}
