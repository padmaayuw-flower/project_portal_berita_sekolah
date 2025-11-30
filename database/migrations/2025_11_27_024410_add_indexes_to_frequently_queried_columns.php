<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add indexes to news table
        Schema::table('news', function (Blueprint $table) {
            // Check if indexes already exist before creating them
            if (!Schema::hasIndex('news', 'news_category_id_index')) {
                $table->index('category_id');
            }
            if (!Schema::hasIndex('news', 'news_created_by_index')) {
                $table->index('created_by');
            }
            if (!Schema::hasIndex('news', 'news_published_at_index')) {
                $table->index('published_at');
            }
            if (!Schema::hasIndex('news', 'news_views_count_index')) {
                $table->index('views_count');
            }
        });

        // Add indexes to comments table
        Schema::table('comments', function (Blueprint $table) {
            if (!Schema::hasIndex('comments', 'comments_news_id_index')) {
                $table->index('news_id');
            }
            if (!Schema::hasIndex('comments', 'comments_user_id_index')) {
                $table->index('user_id');
            }
            if (!Schema::hasIndex('comments', 'comments_parent_id_index')) {
                $table->index('parent_id');
            }
            if (!Schema::hasIndex('comments', 'comments_approved_index')) {
                $table->index('approved');
            }
        });

        // Add indexes to categories table
        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasIndex('categories', 'categories_slug_index')) {
                $table->index('slug');
            }
        });

        // Add indexes to users table
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasIndex('users', 'users_role_index')) {
                $table->index('role');
            }
        });

        // Add indexes to reactions table
        Schema::table('reactions', function (Blueprint $table) {
            if (!Schema::hasIndex('reactions', 'reactions_user_id_news_id_index')) {
                $table->index(['user_id', 'news_id']);
            }
            if (!Schema::hasIndex('reactions', 'reactions_reaction_type_index')) {
                $table->index('reaction_type');
            }
        });

        // Add indexes to bookmarks table
        Schema::table('bookmarks', function (Blueprint $table) {
            if (!Schema::hasIndex('bookmarks', 'bookmarks_user_id_news_id_index')) {
                $table->index(['user_id', 'news_id']);
            }
        });

        // Add indexes to reading_histories table
        Schema::table('reading_histories', function (Blueprint $table) {
            if (!Schema::hasIndex('reading_histories', 'reading_histories_user_id_news_id_index')) {
                $table->index(['user_id', 'news_id']);
            }
            if (!Schema::hasIndex('reading_histories', 'reading_histories_last_read_at_index')) {
                $table->index('last_read_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop indexes from news table
        Schema::table('news', function (Blueprint $table) {
            if (Schema::hasIndex('news', 'news_category_id_index')) {
                $table->dropIndex(['category_id']);
            }
            if (Schema::hasIndex('news', 'news_created_by_index')) {
                $table->dropIndex(['created_by']);
            }
            if (Schema::hasIndex('news', 'news_published_at_index')) {
                $table->dropIndex(['published_at']);
            }
            if (Schema::hasIndex('news', 'news_views_count_index')) {
                $table->dropIndex(['views_count']);
            }
        });

        // Drop indexes from comments table
        Schema::table('comments', function (Blueprint $table) {
            if (Schema::hasIndex('comments', 'comments_news_id_index')) {
                $table->dropIndex(['news_id']);
            }
            if (Schema::hasIndex('comments', 'comments_user_id_index')) {
                $table->dropIndex(['user_id']);
            }
            if (Schema::hasIndex('comments', 'comments_parent_id_index')) {
                $table->dropIndex(['parent_id']);
            }
            if (Schema::hasIndex('comments', 'comments_approved_index')) {
                $table->dropIndex(['approved']);
            }
        });

        // Drop indexes from categories table
        Schema::table('categories', function (Blueprint $table) {
            if (Schema::hasIndex('categories', 'categories_slug_index')) {
                $table->dropIndex(['slug']);
            }
        });

        // Drop indexes from users table
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasIndex('users', 'users_role_index')) {
                $table->dropIndex(['role']);
            }
        });

        // Drop indexes from reactions table
        Schema::table('reactions', function (Blueprint $table) {
            if (Schema::hasIndex('reactions', 'reactions_user_id_news_id_index')) {
                $table->dropIndex(['user_id', 'news_id']);
            }
            if (Schema::hasIndex('reactions', 'reactions_reaction_type_index')) {
                $table->dropIndex(['reaction_type']);
            }
        });

        // Drop indexes from bookmarks table
        Schema::table('bookmarks', function (Blueprint $table) {
            if (Schema::hasIndex('bookmarks', 'bookmarks_user_id_news_id_index')) {
                $table->dropIndex(['user_id', 'news_id']);
            }
        });

        // Drop indexes from reading_histories table
        Schema::table('reading_histories', function (Blueprint $table) {
            if (Schema::hasIndex('reading_histories', 'reading_histories_user_id_news_id_index')) {
                $table->dropIndex(['user_id', 'news_id']);
            }
            if (Schema::hasIndex('reading_histories', 'reading_histories_last_read_at_index')) {
                $table->dropIndex(['last_read_at']);
            }
        });
    }
};