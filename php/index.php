<?php
/**
 * Main entry point for PHP API
 * Router configuration and initialization
 */

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/Router.php';
require_once __DIR__ . '/middleware/ValidationMiddleware.php';
require_once __DIR__ . '/controllers/DataController.php';

// Initialize database
$db = new Database();

// Initialize router
$router = new Router();

// Middleware - log requests
function logRequest($method, $path) {
    $timestamp = date('Y-m-d H:i:s');
    echo "[$timestamp] $method $path\n";
}

// Health check endpoint
$router->get('/health', function() {
    http_response_code(200);
    echo json_encode([
        'status' => 'ok',
        'timestamp' => date('c'),
        'uptime' => intval(microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'])
    ]);
});

// Data endpoints
$router->post('/api/data', function() use ($db) {
    logRequest($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
    
    // Get JSON body
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate request
    $validation = ValidationMiddleware::validateRequest($input);
    if (!$validation['valid']) {
        http_response_code(400);
        echo json_encode($validation['error']);
        return;
    }
    
    // Process data
    $controller = new DataController($db);
    $controller->processData($input);
});

$router->get('/api/data/:id', function($id) use ($db) {
    logRequest($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
    
    $controller = new DataController($db);
    $controller->getData($id);
});

// Run router
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
?>
