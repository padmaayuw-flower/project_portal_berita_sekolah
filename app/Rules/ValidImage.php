<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class ValidImage implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$value instanceof UploadedFile) {
            $fail('The :attribute must be a valid image file.');
            return;
        }

        // Check file size (max 10MB for more flexibility)
        if ($value->getSize() > 10240 * 1024) {
            $fail('The :attribute may not be greater than 10MB.');
            return;
        }

        // Check file type
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
        if (!in_array($value->getMimeType(), $allowedTypes)) {
            $fail('The :attribute must be a file of type: jpeg, jpg, png, webp, or gif.');
            return;
        }

        // Check if it's actually an image
        $imageInfo = getimagesize($value->getPathname());
        if (!$imageInfo) {
            $fail('The :attribute must be a valid image file.');
            return;
        }

        // Additional check: ensure it's a valid image dimension
        if ($imageInfo[0] < 10 || $imageInfo[1] < 10) {
            $fail('The :attribute must be at least 10x10 pixels.');
        }
    }
}
