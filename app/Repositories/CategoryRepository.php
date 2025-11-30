<?php

namespace App\Repositories;

use App\Models\Category;
use App\Repositories\BaseRepository;

/**
 * CategoryRepository handles data access operations for Category models.
 * 
 * This repository extends the BaseRepository and adds category-specific
 * data access methods, including retrieving categories with news counts.
 * 
 * @package App\Repositories
 */
class CategoryRepository extends BaseRepository
{
    /**
     * Create a new CategoryRepository instance.
     *
     * @param Category $category The Category model instance
     */
    public function __construct(Category $category)
    {
        parent::__construct($category);
    }

    /**
     * Get categories with news count.
     *
     * This method retrieves categories along with the count of associated news articles.
     *
     * @return \Illuminate\Database\Eloquent\Builder The query builder instance
     */
    public function withNewsCount()
    {
        return $this->model->withCount('news');
    }
}