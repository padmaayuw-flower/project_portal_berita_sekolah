<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

echo "Checking authentication status...\n\n";

if (Auth::check()) {
    $user = Auth::user();
    echo "✅ User is authenticated:\n";
    echo "  - ID: " . $user->id . "\n";
    echo "  - Name: " . $user->name . "\n";
    echo "  - Email: " . $user->email . "\n";
    echo "  - Role: " . $user->role . "\n";
    echo "  - Is Admin: " . ($user->isAdmin() ? 'Yes' : 'No') . "\n";
} else {
    echo "❌ No user is authenticated\n";
}

echo "\nChecking session...\n";
if (Session::has('login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d')) {
    echo "✅ Session exists\n";
} else {
    echo "❌ No session found\n";
}

echo "\nChecking middleware...\n";
$middlewares = ['auth', 'check.admin'];
foreach ($middlewares as $middleware) {
    echo "  - $middleware: ";
    try {
        // We can't easily test middleware here, but we can check if classes exist
        $className = "App\\Http\\Middleware\\" . ucfirst(str_replace('.', '', $middleware));
        if (class_exists($className)) {
            echo "✅ Class exists\n";
        } else {
            echo "❌ Class not found\n";
        }
    } catch (Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
}

echo "\nTest completed.\n";