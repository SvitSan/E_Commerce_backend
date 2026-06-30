<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            // Composite index for product reviews queries
            $table->index(['product_id', 'user_id']);
            // Index for product-specific reviews
            $table->index('product_id');
            // Index for rating queries
            $table->index('rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropIndex(['product_id', 'user_id']);
            $table->dropIndex(['product_id']);
            $table->dropIndex(['rating']);
        });
    }
};
