<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use App\Rules\StrongPassword;

echo "Testing user creation validation...\n\n";

// Simulate form data
$formData = [
    'name' => 'Test User 2',
    'email' => 'testuser2@example.com',
    'role' => 'user',
    'password' => 'Password123!',
    'password_confirmation' => 'Password123!',
    'profile_photo' => null,
    'bio' => 'Test bio'
];

echo "Form data:\n";
print_r($formData);
echo "\n";

// Test StrongPassword rule
echo "Testing StrongPassword rule...\n";
$password = $formData['password'];
$rule = new StrongPassword();

try {
    // Create a mock fail closure
    $failures = [];
    $fail = function($message) use (&$failures) {
        $failures[] = $message;
    };

    $rule->validate('password', $password, $fail);

    if (empty($failures)) {
        echo "✅ Password validation PASSED\n";
    } else {
        echo "❌ Password validation FAILED:\n";
        foreach ($failures as $failure) {
            echo "  - $failure\n";
        }
    }
} catch (Exception $e) {
    echo "❌ Password validation ERROR: " . $e->getMessage() . "\n";
}

echo "\n";

// Test full validation rules
echo "Testing full validation rules...\n";
$rules = [
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users',
    'role' => 'required|in:admin,user',
    'password' => ['required', 'confirmed', new StrongPassword],
];

$validator = Validator::make($formData, $rules);

if ($validator->fails()) {
    echo "❌ Validation FAILED:\n";
    foreach ($validator->errors()->all() as $error) {
        echo "  - $error\n";
    }
} else {
    echo "✅ Validation PASSED\n";
}

echo "\n";

// Test route resolution
echo "Testing route resolution...\n";
try {
    $route = Route::getRoutes()->getByName('admin.users.store');
    if ($route) {
        echo "✅ Route found: " . $route->uri() . " [" . implode(', ', $route->methods()) . "]\n";
    } else {
        echo "❌ Route not found\n";
    }
} catch (Exception $e) {
    echo "❌ Route error: " . $e->getMessage() . "\n";
}

echo "\nTest completed.\n";