<?php

namespace App\Services;

use App\Models\User;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * UserService handles all business logic related to user management.
 * 
 * This service provides methods for retrieving, updating, and deleting users,
 * including role management and security considerations.
 * 
 * @package App\Services
 */
class UserService
{
    /**
     * @var CacheService The cache service instance for caching operations
     */
    protected $cacheService;

    /**
     * @var ImageService The image service instance for image operations
     */
    protected $imageService;

    /**
     * Create a new UserService instance.
     *
     * @param CacheService $cacheService The cache service for caching operations
     * @param ImageService $imageService The image service for image operations
     */
    public function __construct(CacheService $cacheService, ImageService $imageService)
    {
        $this->cacheService = $cacheService;
        $this->imageService = $imageService;
    }

    /**
     * Get paginated users with optional filters.
     *
     * This method retrieves users with applied filters and pagination.
     * Results are cached based on the applied filters for improved performance.
     *
     * @param Request $request The HTTP request containing filter parameters
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator Paginated users
     */
    public function getUsersWithFilters(Request $request)
    {
        // Create a cache key based on filters
        $cacheKey = 'users_' . md5(serialize($request->only(['role', 'search', 'page'])));
        
        return $this->cacheService->rememberDefault($cacheKey, function () use ($request) {
            $query = User::query();

            // Filter by role
            if ($request->filled('role')) {
                $query->where('role', $request->role);
            }

            // Search
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            return $query->withCount(['news', 'comments'])->latest()->paginate(15);
        });
    }

    /**
     * Create a new user.
     *
     * This method creates a new user with the provided data.
     * The password will be hashed before saving.
     * If a profile photo is uploaded, it will be stored.
     *
     * @param Request $request The HTTP request containing user data
     * @return User The created user
     */
    public function createUser(Request $request)
    {
        // Since validation already happened in UserRequest, we can safely use the data
        $data = $request->only(['name', 'email', 'role', 'bio']);
        $data['password'] = Hash::make($request->password);

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $this->imageService->uploadImage(
                $request->file('profile_photo'),
                'profile-photos'
            );
        }

        $user = User::create($data);

        // Clear users cache to ensure the new user appears immediately
        $this->cacheService->clearUserCache();

        return $user;
    }

    /**
     * Update a user's information.
     *
     * This method updates a user's name, email, role, and profile photo.
     * If a password is provided, it will be hashed before saving.
     * If a profile photo is uploaded, it will be stored and the old one deleted.
     *
     * @param User $user The user to update
     * @param Request $request The HTTP request containing user data
     * @return User The updated user
     */
    public function updateUser(User $user, Request $request)
    {
        $data = $request->only(['name', 'email', 'role', 'bio']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old profile photo if exists
            if ($user->profile_photo) {
                $this->imageService->deleteImage($user->profile_photo);
            }

            // Upload new profile photo
            $data['profile_photo'] = $this->imageService->uploadImage(
                $request->file('profile_photo'),
                'profile-photos'
            );
        }

        $user->update($data);

        // Clear users cache to ensure changes appear immediately
        $this->cacheService->clearUserCache();

        return $user;
    }

    /**
     * Delete a user.
     *
     * This method deletes a user with security validation to prevent
     * users from deleting themselves.
     *
     * @param User $user The user to delete
     * @param int $authenticatedUserId The ID of the authenticated user
     * @return bool True if deletion was successful, false if trying to delete self
     */
    public function deleteUser(User $user, $authenticatedUserId)
    {
        // Prevent deleting self
        if ($user->id === $authenticatedUserId) {
            return false;
        }

        $user->delete();

        // Clear users cache to ensure the deleted user is removed immediately
        $this->cacheService->clearUserCache();

        return true;
    }
}