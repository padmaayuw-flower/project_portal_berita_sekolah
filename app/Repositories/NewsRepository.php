<?php

namespace App\Repositories;

use App\Exceptions\RepositoryException;
use App\Models\News;
use App\Repositories\BaseRepository;

/**
 * NewsRepository handles data access operations for News models.
 * 
 * This repository extends the BaseRepository and adds news-specific
 * data access methods, including soft delete operations and custom queries.
 * 
 * @package App\Repositories
 */
class NewsRepository extends BaseRepository
{
    /**
     * Create a new NewsRepository instance.
     *
     * @param News $news The News model instance
     */
    public function __construct(News $news)
    {
        parent::__construct($news);
    }

    /**
     * Get news with specified relationships.
     *
     * This method eager loads the specified relationships for news articles.
     *
     * @param array $relationships The relationships to eager load
     * @return \Illuminate\Database\Eloquent\Builder The query builder instance
     */
    public function withRelationships(array $relationships = [])
    {
        return $this->model->with($relationships);
    }

    /**
     * Get published news articles.
     *
     * This method retrieves only published news articles using the model's
     * published scope.
     *
     * @return \Illuminate\Database\Eloquent\Builder The query builder instance
     */
    public function published()
    {
        return $this->model->published();
    }

    /**
     * Get news ordered by latest creation date.
     *
     * This method orders news articles by their creation date in descending order.
     *
     * @return \Illuminate\Database\Eloquent\Builder The query builder instance
     */
    public function latest()
    {
        return $this->model->latest();
    }

    /**
     * Get news ordered by popularity.
     *
     * This method retrieves news articles ordered by popularity using
     * the model's popular scope.
     *
     * @return \Illuminate\Database\Eloquent\Builder The query builder instance
     */
    public function popular()
    {
        return $this->model->popular();
    }

    /**
     * Get only trashed news articles.
     *
     * This method retrieves only soft-deleted news articles.
     *
     * @return \Illuminate\Database\Eloquent\Builder The query builder instance
     */
    public function onlyTrashed()
    {
        return $this->model->onlyTrashed();
    }

    /**
     * Restore a trashed news article.
     *
     * This method restores a soft-deleted news article.
     *
     * @param int $id The ID of the trashed news article
     * @return bool|null True if restoration was successful
     */
    public function restore($id)
    {
        $news = $this->model->onlyTrashed()->findOrFail($id);
        return $news->restore();
    }

    /**
     * Force delete a trashed news article.
     *
     * This method permanently deletes a soft-deleted news article.
     *
     * @param int $id The ID of the trashed news article
     * @return bool|null True if deletion was successful
     */
    public function forceDelete($id)
    {
        $news = $this->model->onlyTrashed()->findOrFail($id);
        return $news->forceDelete();
    }
}