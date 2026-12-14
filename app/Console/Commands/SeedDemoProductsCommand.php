<?php

namespace App\Console\Commands;

use Database\Seeders\DemoProductCatalogueSeeder;
use Illuminate\Console\Command;

class SeedDemoProductsCommand extends Command
{
    protected $signature = 'products:seed-demo {--force : Allow seeding illustrative sample products even when APP_ENV=production}';

    protected $description = 'Seed the 6 illustrative sample RO water purifier catalogue items idempotently (refuses production unless --force is passed).';

    public function handle(): int
    {
        if (app()->isProduction() && ! $this->option('force')) {
            $this->error('Refusing to seed sample demo products in production without --force.');

            return self::FAILURE;
        }

        DemoProductCatalogueSeeder::$allowProductionSeed = (bool) $this->option('force');

        try {
            $this->call('db:seed', [
                '--class' => DemoProductCatalogueSeeder::class,
                '--force' => true,
            ]);
        } finally {
            DemoProductCatalogueSeeder::$allowProductionSeed = false;
        }

        $this->info('Illustrative sample RO water purifier catalogue seeded cleanly.');

        return self::SUCCESS;
    }
}
