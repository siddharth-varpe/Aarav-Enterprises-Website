<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_demo')->default(false)->index()->after('is_featured');
            $table->index(['status', 'is_demo', 'display_order'], 'products_status_demo_order_idx');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_status_demo_order_idx');
            $table->dropIndex(['is_demo']);
            $table->dropColumn('is_demo');
        });
    }
};
