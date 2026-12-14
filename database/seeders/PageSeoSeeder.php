<?php

namespace Database\Seeders;

use App\Models\PageSeo;
use Illuminate\Database\Seeder;

class PageSeoSeeder extends Seeder
{
    /**
     * Populate baseline SEO metadata and researched keywords for the five
     * primary public pages without overwriting existing customized values.
     */
    public function run(): void
    {
        PageSeo::ensureDefaultsExist();

        $defaults = config('seo.defaults', []);

        foreach (array_keys(PageSeo::PAGES) as $pageKey) {
            $pageSeo = PageSeo::query()->where('page_key', $pageKey)->first();
            $config = $defaults[$pageKey] ?? null;

            if (! $pageSeo || ! is_array($config)) {
                continue;
            }

            $updates = [];

            if (blank($pageSeo->seo_title) && ! empty($config['title'])) {
                $updates['seo_title'] = $config['title'];
            }

            if (blank($pageSeo->meta_description) && ! empty($config['description'])) {
                $updates['meta_description'] = $config['description'];
            }

            if (blank($pageSeo->focus_keyword) && ! empty($config['focus_keyword'])) {
                $updates['focus_keyword'] = $config['focus_keyword'];
            }

            if (empty($pageSeo->supporting_keywords) && ! empty($config['supporting_keywords'])) {
                $updates['supporting_keywords'] = $config['supporting_keywords'];
            }

            if (blank($pageSeo->search_intent) && ! empty($config['search_intent'])) {
                $updates['search_intent'] = $config['search_intent'];
            }

            if (blank($pageSeo->target_location) && ! empty($config['target_location'])) {
                $updates['target_location'] = $config['target_location'];
            }

            if ($updates !== []) {
                $pageSeo->update($updates);
            }
        }
    }
}
