<?php

namespace Licensetorun\LicenseClient\Middleware;

use Closure;
use Illuminate\Http\Request;
use Licensetorun\LicenseClient\LicenseClient;
use Symfony\Component\HttpFoundation\Response;

/**
 * Block access unless the product is licensed. Apply with the `licensed` alias:
 *
 *   Route::middleware('licensed')->group(...);
 *
 * Uses the cached validate() so it costs nothing on the hot path.
 */
class EnsureLicensed
{
    public function __construct(private LicenseClient $license) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->license->isValid()) {
            return $next($request);
        }

        $route = config('licensing.gate.redirect_route');
        if ($route) {
            return redirect()->route($route);
        }

        abort((int) config('licensing.gate.abort_status', 403), 'A valid license is required.');
    }
}
