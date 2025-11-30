<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\UserService;
use Illuminate\Http\Request;

try {
    $userService = app(UserService::class);

    // Create a test request
    $request = new Request();
    $request->merge([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'role' => 'user',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'bio' => 'Test bio'
    ]);

    $user = $userService->createUser($request);

    echo "User created successfully!\n";
    echo "ID: " . $user->id . "\n";
    echo "Name: " . $user->name . "\n";
    echo "Email: " . $user->email . "\n";
    echo "Role: " . $user->role . "\n";

} catch (Exception $e) {
    echo "Error creating user: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}