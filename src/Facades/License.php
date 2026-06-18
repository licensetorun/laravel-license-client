<?php

namespace Licensetorun\LicenseClient\Facades;

use Illuminate\Support\Facades\Facade;
use Licensetorun\LicenseClient\LicenseClient;

/**
 * @method static \Licensetorun\LicenseClient\LicenseResult activate(?string $instance = null, array $extra = [])
 * @method static \Licensetorun\LicenseClient\LicenseResult deactivate(?string $instance = null)
 * @method static \Licensetorun\LicenseClient\LicenseResult validate(?string $instance = null, bool $fresh = false)
 * @method static bool isValid(?string $instance = null)
 * @method static \Licensetorun\LicenseClient\LicenseResult swap(string $fromInstance, string $toInstance, array $extra = [])
 * @method static \Licensetorun\LicenseClient\LicenseResult activations()
 * @method static \Licensetorun\LicenseClient\LicenseResult checkForUpdate(string $currentVersion, ?string $instance = null)
 *
 * @see LicenseClient
 */
class License extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return LicenseClient::class;
    }
}
