<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

try {
    // Check if admin.users.store route exists
    $route = Route::getRoutes()->getByName('admin.users.store');
    if ($route) {
        echo "Route exists: " . $route->uri() . "\n";
        echo "Methods: " . implode(', ', $route->methods()) . "\n";
        echo "Middleware: " . implode(', ', $route->middleware()) . "\n";
    } else {
        echo "Route admin.users.store not found!\n";
    }

    // Check if user is authenticated
    if (Auth::check()) {
        $user = Auth::user();
        echo "User authenticated: " . $user->name . " (" . $user->email . ")\n";
        echo "User role: " . $user->role . "\n";
        echo "Is admin: " . ($user->isAdmin() ? 'Yes' : 'No') . "\n";
    } else {
        echo "No user authenticated\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}