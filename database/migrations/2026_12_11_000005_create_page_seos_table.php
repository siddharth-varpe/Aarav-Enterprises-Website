<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_seos', function (Blueprint $table) {
            $table->id();
            $table->string('page_key', 50)->unique();
            $table->string('page_label', 100);
            $table->string('seo_title', 255)->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->string('focus_keyword', 120)->nullable();
            $table->json('supporting_keywords')->nullable();
            $table->string('canonical_url', 255)->nullable();
            $table->boolean('is_indexable')->default(true);
            $table->string('og_image_path', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_seos');
    }
};
