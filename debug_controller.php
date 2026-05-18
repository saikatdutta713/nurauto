<?php

use App\Http\Controllers\LeadController;
use Illuminate\Container\Container;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

try {
    $controller = $app->make(\App\Http\Controllers\LeadController::class);
    echo "Successfully resolved " . get_class($controller);
} catch (\Exception $e) {
    echo "Error resolving LeadController: " . $e->getMessage();
}

try {
    echo "\nChecking route...\n";
    $routes = \Illuminate\Support\Facades\Route::getRoutes();
    $route = $routes->getByName('lead.converted-customers');
    if ($route) {
        echo "Route action: " . json_encode($route->getAction()) . "\n";
    } else {
        echo "Route not found\n";
    }
} catch (\Exception $e) {
    echo "Error checking route: " . $e->getMessage();
}
