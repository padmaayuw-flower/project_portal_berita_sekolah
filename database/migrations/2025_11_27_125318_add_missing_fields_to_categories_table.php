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
        Schema::table('categories', function (Blueprint $table) {
            // Add missing fields with checks
            if (!Schema::hasColumn('categories', 'color')) {
                $table->string('color')->default('#3B82F6');
            }
            
            if (!Schema::hasColumn('categories', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
            
            if (!Schema::hasColumn('categories', 'sort_order')) {
                $table->integer('sort_order')->default(0);
            }
            
            // Add missing indexes
            if (!Schema::hasIndex('categories', 'categories_slug_index')) {
                $table->index('slug');
            }
            
            if (!Schema::hasIndex('categories', 'categories_is_active_index')) {
                $table->index('is_active');
            }
            
            if (!Schema::hasIndex('categories', 'categories_sort_order_index')) {
                $table->index('sort_order');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Drop indexes first
            $table->dropIndex(['slug']);
            $table->dropIndex(['is_active']);
            $table->dropIndex(['sort_order']);
            
            // Drop columns (only if they exist)
            $columns = ['color', 'is_active', 'sort_order'];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('categories', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
