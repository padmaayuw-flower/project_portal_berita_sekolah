<?php

namespace App\Services;

use App\Exceptions\ServiceException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

/**
 * ProfileService handles all business logic related to user profiles.
 * 
 * This service provides methods for managing user profile information,
 * including avatar handling and profile updates.
 * 
 * @package App\Services
 */
class ProfileService
{
    /**
     * @var CacheService The cache service instance for caching operations
     */
    protected $cacheService;

    /**
     * Create a new ProfileService instance.
     *
     * @param CacheService $cacheService The cache service for caching operations
     */
    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    /**
     * Update user profile information.
     *
     * This method updates a user's profile information, including handling
     * avatar uploads and email verification status.
     *
     * @param \App\Models\User $user The user to update
     * @param array $data The profile data to update
     * @param \Illuminate\Http\UploadedFile|null $avatar The avatar file to upload
     * @return \App\Models\User The updated user
     * @throws ServiceException If the profile cannot be updated
     */
    public function updateProfile($user, array $data, $avatar = null)
    {
        try {
            // Fill basic data
            $user->fill($data);

            // Handle avatar upload
            if ($avatar) {
                // Delete old avatar if exists
                if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }

                // Store new avatar
                $manager = new ImageManager(new Driver());
                $image = $manager->read($avatar);
                
                // Resize to 200x200
                $image->cover(200, 200);
                
                // Generate filename
                $filename = 'avatars/' . uniqid() . '.jpg';
                
                // Save to storage
                Storage::disk('public')->put($filename, $image->encode());
                
                $user->avatar = $filename;
            }

            // If email changed, unverify
            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            $user->save();

            // Clear user-related cache
            $this->cacheService->forgetByTag(['users', 'profile_' . $user->id]);

            return $user;
        } catch (\Exception $e) {
            throw new ServiceException(
                'Failed to update profile: ' . $e->getMessage(),
                'PROFILE_UPDATE_FAILED'
            );
        }
    }

    /**
     * Delete user account.
     *
     * This method deletes a user's account and associated data,
     * including their avatar file.
     *
     * @param \App\Models\User $user The user to delete
     * @return bool True if deletion was successful
     * @throws ServiceException If the account cannot be deleted
     */
    public function deleteAccount($user)
    {
        try {
            // Delete avatar if exists
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Clear user-related cache
            $this->cacheService->forgetByTag(['users', 'profile_' . $user->id]);

            return $user->delete();
        } catch (\Exception $e) {
            throw new ServiceException(
                'Failed to delete account: ' . $e->getMessage(),
                'ACCOUNT_DELETION_FAILED'
            );
        }
    }
}