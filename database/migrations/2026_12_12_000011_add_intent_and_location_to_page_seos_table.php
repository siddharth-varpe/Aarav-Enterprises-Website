<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('page_seos', function (Blueprint $table): void {
            $table->string('search_intent', 40)->nullable()->after('supporting_keywords');
            $table->string('target_location', 120)->nullable()->after('search_intent');
        });
    }

    public function down(): void
    {
        Schema::table('page_seos', function (Blueprint $table): void {
            $table->dropColumn(['search_intent', 'target_location']);
        });
    }
};
