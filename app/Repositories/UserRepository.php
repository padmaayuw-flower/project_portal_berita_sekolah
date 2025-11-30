<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\BaseRepository;

/**
 * UserRepository handles data access operations for User models.
 * 
 * This repository extends the BaseRepository and adds user-specific
 * data access methods, including search and filtering capabilities.
 * 
 * @package App\Repositories
 */
class UserRepository extends BaseRepository
{
    /**
     * Create a new UserRepository instance.
     *
     * @param User $user The User model instance
     */
    public function __construct(User $user)
    {
        parent::__construct($user);
    }

    /**
     * Get users with search and filters applied.
     *
     * This method applies role and search filters to retrieve users.
     * Supports filtering by role and searching by name or email.
     *
     * @param array $filters Associative array of filters (role, search)
     * @return \Illuminate\Database\Eloquent\Builder The query builder instance
     */
    public function filter(array $filters = [])
    {
        $query = $this->model->query();

        // Filter by role
        if (!empty($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        // Search
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return $query;
    }
}