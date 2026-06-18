<?php

namespace Licensetorun\LicenseClient\Commands;

use Illuminate\Console\Command;
use Licensetorun\LicenseClient\LicenseClient;

class StatusCommand extends Command
{
    protected $signature = 'license:status {--fresh : Bypass the cache}';

    protected $description = 'Show the current license validation status';

    public function handle(LicenseClient $client): int
    {
        $result = $client->validate(fresh: (bool) $this->option('fresh'));

        if ($result->ok()) {
            $license = $result->license();
            $this->info('Valid.');
            $this->table(['Field', 'Value'], [
                ['Status', $license['status'] ?? '—'],
                ['Expires', $license['expires_at'] ?? 'lifetime'],
                ['Seats used', ($license['activations_used'] ?? '?').' / '.($license['max_activations'] ?? '?')],
            ]);

            return self::SUCCESS;
        }

        $this->error('Invalid: '.($result->message() ?? $result->error() ?? 'unknown'));

        return self::FAILURE;
    }
}
