<?php

namespace App\Console\Commands;

use Database\Seeders\BlogSeeder;
use Illuminate\Console\Command;

class SeedBlogsCommand extends Command
{
    protected $signature = 'blogs:seed';

    protected $description = 'Seed six published RO water purifier educational blog articles with categories, relatable images, and SEO metadata (idempotent).';

    public function handle(): int
    {
        $this->call('db:seed', ['--class' => BlogSeeder::class, '--force' => true]);
        $this->info('Blog categories and six published blog articles have been seeded into the database.');

        return self::SUCCESS;
    }
}
