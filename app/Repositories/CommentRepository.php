<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Repositories\BaseRepository;

/**
 * CommentRepository handles data access operations for Comment models.
 * 
 * This repository extends the BaseRepository and adds comment-specific
 * data access methods, including status filtering and relationship loading.
 * 
 * @package App\Repositories
 */
class CommentRepository extends BaseRepository
{
    /**
     * Create a new CommentRepository instance.
     *
     * @param Comment $comment The Comment model instance
     */
    public function __construct(Comment $comment)
    {
        parent::__construct($comment);
    }

    /**
     * Get comments with specified relationships.
     *
     * This method eager loads the specified relationships for comments.
     *
     * @param array $relationships The relationships to eager load
     * @return \Illuminate\Database\Eloquent\Builder The query builder instance
     */
    public function withRelationships(array $relationships = [])
    {
        return $this->model->with($relationships);
    }

    /**
     * Get approved comments.
     *
     * This method retrieves only approved comments using the model's approved scope.
     *
     * @return \Illuminate\Database\Eloquent\Builder The query builder instance
     */
    public function approved()
    {
        return $this->model->approved();
    }

    /**
     * Get pending comments.
     *
     * This method retrieves only pending comments using the model's pending scope.
     *
     * @return \Illuminate\Database\Eloquent\Builder The query builder instance
     */
    public function pending()
    {
        return $this->model->pending();
    }
}