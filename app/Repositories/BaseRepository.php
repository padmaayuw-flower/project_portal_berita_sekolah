<?php

namespace App\Repositories;

use App\Exceptions\RepositoryException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * BaseRepository provides a foundation for all repository classes.
 * 
 * This abstract class implements common database operations that can be
 * shared across all model-specific repositories, promoting code reuse
 * and consistency in data access patterns.
 * 
 * @package App\Repositories
 */
abstract class BaseRepository
{
    /**
     * @var Model The Eloquent model instance
     */
    protected $model;

    /**
     * Create a new BaseRepository instance.
     *
     * @param Model $model The Eloquent model instance
     */
    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * Get all records from the model.
     *
     * This method retrieves all records from the associated database table.
     *
     * @return \Illuminate\Database\Eloquent\Collection All model records
     */
    public function all()
    {
        return $this->model->all();
    }

    /**
     * Find a record by ID.
     *
     * This method retrieves a single record by its primary key.
     * Returns null if the record is not found.
     *
     * @param int $id The primary key of the record to find
     * @return Model|null The found model instance or null
     */
    public function find($id)
    {
        return $this->model->find($id);
    }

    /**
     * Find a record by ID or fail.
     *
     * This method retrieves a single record by its primary key.
     * Throws a ModelNotFoundException if the record is not found.
     *
     * @param int $id The primary key of the record to find
     * @return Model The found model instance
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function findOrFail($id)
    {
        return $this->model->findOrFail($id);
    }

    /**
     * Create a new record.
     *
     * This method creates a new record in the database with the provided data.
     *
     * @param array $data The data to create the record with
     * @return Model The created model instance
     * @throws RepositoryException If the record cannot be created
     */
    public function create(array $data)
    {
        try {
            return $this->model->create($data);
        } catch (\Exception $e) {
            throw new RepositoryException(
                'Failed to create record: ' . $e->getMessage(),
                get_class($this->model),
                'CREATE_FAILED'
            );
        }
    }

    /**
     * Update an existing record.
     *
     * This method updates an existing record with the provided data.
     *
     * @param int $id The primary key of the record to update
     * @param array $data The data to update the record with
     * @return bool True if the update was successful
     * @throws RepositoryException If the record cannot be updated
     */
    public function update($id, array $data)
    {
        try {
            $record = $this->findOrFail($id);
            return $record->update($data);
        } catch (\Exception $e) {
            throw new RepositoryException(
                'Failed to update record: ' . $e->getMessage(),
                get_class($this->model),
                'UPDATE_FAILED'
            );
        }
    }

    /**
     * Delete a record.
     *
     * This method deletes a record from the database.
     *
     * @param int $id The primary key of the record to delete
     * @return bool|null True if the deletion was successful
     * @throws RepositoryException If the record cannot be deleted
     */
    public function delete($id)
    {
        try {
            $record = $this->findOrFail($id);
            return $record->delete();
        } catch (\Exception $e) {
            throw new RepositoryException(
                'Failed to delete record: ' . $e->getMessage(),
                get_class($this->model),
                'DELETE_FAILED'
            );
        }
    }

    /**
     * Get paginated records.
     *
     * This method retrieves records with pagination applied.
     *
     * @param int $perPage The number of records per page
     * @return LengthAwarePaginator The paginated records
     */
    public function paginate($perPage = 15)
    {
        return $this->model->paginate($perPage);
    }
}