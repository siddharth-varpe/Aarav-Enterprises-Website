<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->text('excerpt')->nullable();
            $table->longText('body');
            $table->longText('body_html');
            $table->string('featured_image_path', 255)->nullable();
            $table->string('featured_image_alt', 255)->nullable();
            $table->foreignId('category_id')->nullable()->constrained('blog_categories')->nullOnDelete();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();
            $table->string('author_name', 120)->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->timestamp('published_at')->nullable()->index();

            // Article SEO configuration
            $table->string('seo_title', 255)->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->string('focus_keyword', 120)->nullable();
            $table->json('supporting_keywords')->nullable();
            $table->string('canonical_url', 255)->nullable();
            $table->string('og_image_path', 255)->nullable();
            $table->boolean('is_indexable')->default(true);

            $table->timestamps();

            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
