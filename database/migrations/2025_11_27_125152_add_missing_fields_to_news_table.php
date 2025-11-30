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
        Schema::table('news', function (Blueprint $table) {
            // Add missing fields with checks
            if (!Schema::hasColumn('news', 'author_id')) {
                $table->foreignId('author_id')->nullable()->constrained('users')->onDelete('set null');
            }
            
            if (!Schema::hasColumn('news', 'meta_title')) {
                $table->string('meta_title')->nullable();
            }
            
            if (!Schema::hasColumn('news', 'meta_description')) {
                $table->text('meta_description')->nullable();
            }
            
            if (!Schema::hasColumn('news', 'meta_keywords')) {
                $table->string('meta_keywords')->nullable();
            }
            
            if (!Schema::hasColumn('news', 'featured_image')) {
                $table->string('featured_image')->nullable();
            }
            
            if (!Schema::hasColumn('news', 'image_alt')) {
                $table->string('image_alt')->nullable();
            }
            
            if (!Schema::hasColumn('news', 'likes_count')) {
                $table->integer('likes_count')->default(0);
            }
            
            if (!Schema::hasColumn('news', 'shares_count')) {
                $table->integer('shares_count')->default(0);
            }
            
            if (!Schema::hasColumn('news', 'comments_count')) {
                $table->integer('comments_count')->default(0);
            }
            
            if (!Schema::hasColumn('news', 'excerpt')) {
                $table->text('excerpt')->nullable();
            }
            
            if (!Schema::hasColumn('news', 'reading_time')) {
                $table->integer('reading_time')->default(5);
            }
            
            if (!Schema::hasColumn('news', 'status')) {
                $table->enum('status', ['draft', 'published', 'scheduled', 'archived'])->default('draft');
            }
            
            if (!Schema::hasColumn('news', 'is_featured')) {
                $table->boolean('is_featured')->default(false);
            }
            
            if (!Schema::hasColumn('news', 'is_breaking')) {
                $table->boolean('is_breaking')->default(false);
            }
            
            if (!Schema::hasColumn('news', 'allow_comments')) {
                $table->boolean('allow_comments')->default(true);
            }
            
            if (!Schema::hasColumn('news', 'published_at')) {
                $table->timestamp('published_at')->nullable();
            }
            
            if (!Schema::hasColumn('news', 'slug')) {
                $table->string('slug')->nullable()->unique();
            }
            
            // Add missing indexes
            if (!Schema::hasIndex('news', 'news_status_index')) {
                $table->index('status');
            }
            
            if (!Schema::hasIndex('news', 'news_is_featured_index')) {
                $table->index('is_featured');
            }
            
            if (!Schema::hasIndex('news', 'news_published_at_index')) {
                $table->index('published_at');
            }
            
            if (!Schema::hasIndex('news', 'news_views_count_index')) {
                $table->index('views_count');
            }
            
            if (!Schema::hasIndex('news', 'news_category_id_index')) {
                $table->index('category_id');
            }
            
            if (!Schema::hasIndex('news', 'news_author_id_index')) {
                $table->index('author_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            // Drop indexes first
            $table->dropIndex(['status']);
            $table->dropIndex(['is_featured']);
            $table->dropIndex(['published_at']);
            $table->dropIndex(['views_count']);
            $table->dropIndex(['category_id']);
            $table->dropIndex(['author_id']);
            
            // Drop foreign key
            $table->dropForeign(['author_id']);
            
            // Drop columns (only if they exist)
            $columns = [
                'author_id', 'meta_title', 'meta_description', 'meta_keywords',
                'featured_image', 'image_alt', 'likes_count', 'shares_count',
                'comments_count', 'excerpt', 'reading_time', 'status',
                'is_featured', 'is_breaking', 'allow_comments', 'published_at', 'slug'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('news', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
