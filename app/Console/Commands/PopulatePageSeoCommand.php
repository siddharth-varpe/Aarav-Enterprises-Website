<?php

namespace App\Console\Commands;

use Database\Seeders\PageSeoSeeder;
use Illuminate\Console\Command;

class PopulatePageSeoCommand extends Command
{
    protected $signature = 'seo:populate-pages';

    protected $description = 'Populate missing baseline SEO titles, descriptions, keywords, intent, and target location for all primary public pages.';

    public function handle(): int
    {
        $this->call('db:seed', ['--class' => PageSeoSeeder::class, '--force' => true]);
        $this->info('Primary page SEO records have been populated (existing customized fields preserved).');

        return self::SUCCESS;
    }
}
