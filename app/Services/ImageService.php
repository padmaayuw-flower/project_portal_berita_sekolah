<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

/**
 * Comprehensive Image Management Service for News Articles
 *
 * Handles all image operations including:
 * - Upload and processing
 * - Storage management
 * - Path handling (cross-platform)
 * - Deletion and cleanup
 * - URL generation
 */
class ImageService
{
    protected $imageManager;

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    /**
     * Upload and process an image file
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $directory
     * @return string Relative path to stored image
     * @throws \Exception
     */
    public function uploadImage($file, $directory = 'news')
    {
        try {
            // Validate file
            $this->validateImageFile($file);

            // Generate unique filename
            $filename = $this->generateUniqueFilename($file);

            // Process and save image
            $path = $this->processAndSaveImage($file, $directory, $filename);

            return $path;
        } catch (\Exception $e) {
            throw new \Exception('Failed to upload image: ' . $e->getMessage());
        }
    }

    /**
     * Delete an image file
     *
     * @param string|null $imagePath Relative path to image
     * @return bool
     */
    public function deleteImage($imagePath)
    {
        if (!$imagePath || str_starts_with($imagePath, 'http')) {
            return true; // External URLs don't need deletion
        }

        try {
            // Convert path to storage format (cross-platform)
            $storagePath = $this->convertToStoragePath($imagePath);
            return Storage::disk('public')->delete($storagePath);
        } catch (\Exception $e) {
            \Log::warning('Failed to delete image: ' . $imagePath . ' - ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get full URL for an image
     *
     * @param string|null $imagePath
     * @return string|null
     */
    public function getImageUrl($imagePath)
    {
        if (!$imagePath) {
            return null;
        }

        if (str_starts_with($imagePath, 'http')) {
            return $imagePath; // External URL
        }

        return asset('storage/' . $imagePath);
    }

    /**
     * Replace an existing image with a new one
     *
     * @param string|null $oldImagePath
     * @param \Illuminate\Http\UploadedFile $newFile
     * @param string $directory
     * @return string New image path
     */
    public function replaceImage($oldImagePath, $newFile, $directory = 'news')
    {
        // Delete old image first
        $this->deleteImage($oldImagePath);

        // Upload new image
        return $this->uploadImage($newFile, $directory);
    }

    /**
     * Validate uploaded image file
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @throws \Exception
     */
    protected function validateImageFile($file)
    {
        // Check if file is valid
        if (!$file->isValid()) {
            throw new \Exception('Invalid file uploaded');
        }

        // Check file size (10MB limit)
        if ($file->getSize() > 10 * 1024 * 1024) {
            throw new \Exception('File size must be less than 10MB');
        }

        // Check MIME type
        $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw new \Exception('Only JPG, PNG, WebP, and GIF images are allowed');
        }
    }

    /**
     * Generate unique filename for uploaded image
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @return string
     */
    protected function generateUniqueFilename($file)
    {
        $extension = $file->getClientOriginalExtension();
        return time() . '_' . uniqid() . '.' . $extension;
    }

    /**
     * Process and save image with optimization
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $directory
     * @param string $filename
     * @return string Relative path
     */
    protected function processAndSaveImage($file, $directory, $filename)
    {
        $path = $directory . '/' . $filename;
        $fullPath = storage_path('app/public/' . $path);

        // Ensure directory exists
        $directoryPath = dirname($fullPath);
        if (!is_dir($directoryPath)) {
            mkdir($directoryPath, 0755, true);
        }

        // Process image
        $image = $this->imageManager->read($file);

        // Resize if too large (max 1200px width)
        if ($image->width() > 1200) {
            $image->scale(width: 1200);
        }

        // Save with optimization
        $image->save($fullPath, quality: 85);

        return $path;
    }

    /**
     * Convert image path to storage format (cross-platform)
     *
     * @param string $imagePath
     * @return string
     */
    protected function convertToStoragePath($imagePath)
    {
        // Handle both forward and backward slashes
        $path = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $imagePath);

        // Remove 'storage/' prefix if present
        $path = str_replace(['storage' . DIRECTORY_SEPARATOR, 'storage/'], '', $path);

        return $path;
    }

    /**
     * Check if image exists
     *
     * @param string|null $imagePath
     * @return bool
     */
    public function imageExists($imagePath)
    {
        if (!$imagePath || str_starts_with($imagePath, 'http')) {
            return true; // External URLs are assumed to exist
        }

        $storagePath = $this->convertToStoragePath($imagePath);
        return Storage::disk('public')->exists($storagePath);
    }
}