<?php

namespace Licensetorun\LicenseClient\Commands;

use Illuminate\Console\Command;
use Licensetorun\LicenseClient\LicenseClient;

class ActivateCommand extends Command
{
    protected $signature = 'license:activate {key? : License key (defaults to config/.env)} {--instance=}';

    protected $description = 'Activate this installation against the licensing API';

    public function handle(LicenseClient $client): int
    {
        if ($key = $this->argument('key')) {
            config(['licensing.license_key' => $key]);
            $client = new LicenseClient(config('licensing'));
        }

        $result = $client->activate($this->option('instance') ?: null);

        if ($result->ok()) {
            $this->info('Activated. License is '.($result->license()['status'] ?? 'active').'.');

            return self::SUCCESS;
        }

        $this->error('Activation failed: '.($result->message() ?? $result->error() ?? 'unknown error'));

        return self::FAILURE;
    }
}
