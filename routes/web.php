<?php declare(strict_types=1);

/**
 * iHuriro MS - Routing Configuration
 * Business Management System for Motorcycle/Bicycle Component Shop
 */

session_start();

class Router {
    private $routes = [];
    private $middlewares = [];

    public function get(string $path, callable $callback): void {
        $this->routes['GET'][$path] = $callback;
    }

    public function post(string $path, callable $callback): void {
        $this->routes['POST'][$path] = $callback;
    }

    public function put(string $path, callable $callback): void {
        $this->routes['PUT'][$path] = $callback;
    }

    public function delete(string $path, callable $callback): void {
        $this->routes['DELETE'][$path] = $callback;
    }

    public function middleware(string $name, callable $callback): void {
        $this->middlewares[$name] = $callback;
    }

    public function route(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $path = str_replace('/ihuriro_ms', '', $path);

        // Find matching route
        foreach ($this->routes[$method] ?? [] as $routePath => $callback) {
            $pattern = $this->convertPathToRegex($routePath);

            if (preg_match($pattern, $path, $matches)) {
                array_shift($matches);
                call_user_func_array($callback, $matches);
                return;
            }
        }

        // Route not found
        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
    }

    private function convertPathToRegex(string $path): string {
        $path = preg_replace('/\{(\w+)\}/', '(?P<$1>\d+)', $path);
        return '#^' . $path . '$#';
    }
}

$router = new Router();

// ============================================
// AUTHENTICATION ROUTES
// ============================================

$router->post('/api/auth/login', function () {
    require_once __DIR__ . '/../app/controllers/AuthConctroller.php';
    require_once __DIR__ . '/../config/database.php';

    $data = json_decode(file_get_contents('php://input'), true);
    $auth = new AuthController();
    $result = $auth->login($data['username'] ?? '', $data['password'] ?? '');

    header('Content-Type: application/json');
    echo json_encode($result);
});

$router->post('/api/auth/logout', function () {
    require_once __DIR__ . '/../app/controllers/AuthConctroller.php';

    $auth = new AuthController();
    $result = $auth->logout();

    header('Content-Type: application/json');
    echo json_encode($result);
});

$router->post('/api/auth/register', function () {
    require_once __DIR__ . '/../app/controllers/AuthConctroller.php';
    require_once __DIR__ . '/../config/database.php';

    $data = json_decode(file_get_contents('php://input'), true);
    $auth = new AuthController();
    $result = $auth->register($data);

    header('Content-Type: application/json');
    echo json_encode($result);
});

// ============================================
// PRODUCT ROUTES
// ============================================

$router->get('/api/products', function () {
    require_once __DIR__ . '/../app/controllers/ProductController.php';
    require_once __DIR__ . '/../config/database.php';

    $controller = new ProductController();
    $data = $controller->index();

    header('Content-Type: application/json');
    echo json_encode($data);
});

$router->post('/api/products', function () {
    require_once __DIR__ . '/../app/controllers/ProductController.php';
    require_once __DIR__ . '/../config/database.php';

    $data = json_decode(file_get_contents('php://input'), true);
    $controller = new ProductController();
    $result = $controller->store($data);

    header('Content-Type: application/json');
    echo json_encode($result);
});

$router->get('/api/products/{id}', function ($id) {
    require_once __DIR__ . '/../app/controllers/ProductController.php';
    require_once __DIR__ . '/../config/database.php';

    $controller = new ProductController();
    $data = $controller->show((int) $id);

    header('Content-Type: application/json');
    echo json_encode($data);
});

$router->put('/api/products/{id}', function ($id) {
    require_once __DIR__ . '/../app/controllers/ProductController.php';
    require_once __DIR__ . '/../config/database.php';

    $data = json_decode(file_get_contents('php://input'), true);
    $controller = new ProductController();
    $result = $controller->update((int) $id, $data);

    header('Content-Type: application/json');
    echo json_encode($result);
});

$router->delete('/api/products/{id}', function ($id) {
    require_once __DIR__ . '/../app/controllers/ProductController.php';
    require_once __DIR__ . '/../config/database.php';

    $controller = new ProductController();
    $result = $controller->delete((int) $id);

    header('Content-Type: application/json');
    echo json_encode($result);
});

$router->get('/api/products/search', function () {
    require_once __DIR__ . '/../app/controllers/ProductController.php';
    require_once __DIR__ . '/../config/database.php';

    $keyword = $_GET['q'] ?? '';
    $controller = new ProductController();
    $data = $controller->search($keyword);

    header('Content-Type: application/json');
    echo json_encode($data);
});

$router->get('/api/products/low-stock', function () {
    require_once __DIR__ . '/../app/controllers/ProductController.php';
    require_once __DIR__ . '/../config/database.php';

    $controller = new ProductController();
    $data = $controller->lowStock();

    header('Content-Type: application/json');
    echo json_encode($data);
});

// ============================================
// INVENTORY ROUTES (Ububiko)
// ============================================

$router->get('/api/inventory', function () {
    require_once __DIR__ . '/../app/controllers/InventoryController.php';
    require_once __DIR__ . '/../config/database.php';

    $controller = new InventoryController();
    $data = $controller->index();

    header('Content-Type: application/json');
    echo json_encode($data);
});

$router->get('/api/inventory/low-stock', function () {
    require_once __DIR__ . '/../app/controllers/InventoryController.php';
    require_once __DIR__ . '/../config/database.php';

    $controller = new InventoryController();
    $data = $controller->lowStock();

    header('Content-Type: application/json');
    echo json_encode($data);
});

$router->get('/api/inventory/{id}', function ($id) {
    require_once __DIR__ . '/../app/controllers/InventoryController.php';
    require_once __DIR__ . '/../config/database.php';

    $controller = new InventoryController();
    $data = $controller->view((int) $id);

    header('Content-Type: application/json');
    echo json_encode($data);
});

$router->post('/api/inventory/{id}/adjust', function ($id) {
    require_once __DIR__ . '/../app/controllers/InventoryController.php';
    require_once __DIR__ . '/../config/database.php';

    $data = json_decode(file_get_contents('php://input'), true);
    $controller = new InventoryController();
    $result = $controller->adjustQuantity((int) $id, (int) $data['quantity'] ?? 0);

    header('Content-Type: application/json');
    echo json_encode($result);
});

// ============================================
// SALES ROUTES (Igurisha)
// ============================================

$router->get('/api/sales', function () {
    require_once __DIR__ . '/../app/controllers/SalesController.php';
    require_once __DIR__ . '/../config/database.php';

    $controller = new SalesController();
    $data = $controller->index();

    header('Content-Type: application/json');
    echo json_encode($data);
});

$router->post('/api/sales', function () {
    require_once __DIR__ . '/../app/controllers/SalesController.php';
    require_once __DIR__ . '/../config/database.php';

    $data = json_decode(file_get_contents('php://input'), true);
    $controller = new SalesController();
    $result = $controller->store($data);

    header('Content-Type: application/json');
    echo json_encode($result);
});

$router->get('/api/sales/{id}', function ($id) {
    require_once __DIR__ . '/../app/controllers/SalesController.php';
    require_once __DIR__ . '/../config/database.php';

    $controller = new SalesController();
    $data = $controller->show((int) $id);

    header('Content-Type: application/json');
    echo json_encode($data);
});

$router->get('/api/sales/daily/{date}', function ($date) {
    require_once __DIR__ . '/../app/controllers/SalesController.php';
    require_once __DIR__ . '/../config/database.php';

    $controller = new SalesController();
    $data = $controller->daily($date);

    header('Content-Type: application/json');
    echo json_encode($data);
});

$router->get('/api/sales/pending-payments', function () {
    require_once __DIR__ . '/../app/controllers/SalesController.php';
    require_once __DIR__ . '/../config/database.php';

    $controller = new SalesController();
    $data = $controller->pendingPayments();

    header('Content-Type: application/json');
    echo json_encode($data);
});

// ============================================
// CUSTOMER ROUTES
// ============================================

$router->get('/api/customers', function () {
    require_once __DIR__ . '/../app/controllers/CustomerController.php';
    require_once __DIR__ . '/../config/database.php';

    $controller = new CustomerController();
    $data = $controller->index();

    header('Content-Type: application/json');
    echo json_encode($data);
});

$router->post('/api/customers', function () {
    require_once __DIR__ . '/../app/controllers/CustomerController.php';
    require_once __DIR__ . '/../config/database.php';

    $data = json_decode(file_get_contents('php://input'), true);
    $controller = new CustomerController();
    $result = $controller->store($data);

    header('Content-Type: application/json');
    echo json_encode($result);
});

$router->get('/api/customers/{id}', function ($id) {
    require_once __DIR__ . '/../app/controllers/CustomerController.php';
    require_once __DIR__ . '/../config/database.php';

    $controller = new CustomerController();
    $data = $controller->show((int) $id);

    header('Content-Type: application/json');
    echo json_encode($data);
});

$router->get('/api/customers/top', function () {
    require_once __DIR__ . '/../app/controllers/CustomerController.php';
    require_once __DIR__ . '/../config/database.php';

    $limit = (int) $_GET['limit'] ?? 10;
    $controller = new CustomerController();
    $data = $controller->topCustomers($limit);

    header('Content-Type: application/json');
    echo json_encode($data);
});

// ============================================
// SUPPLIER ROUTES
// ============================================

$router->get('/api/suppliers', function () {
    require_once __DIR__ . '/../app/controllers/SupplierController.php';
    require_once __DIR__ . '/../config/database.php';

    $controller = new SupplierController();
    $data = $controller->index();

    header('Content-Type: application/json');
    echo json_encode($data);
});

$router->post('/api/suppliers', function () {
    require_once __DIR__ . '/../app/controllers/SupplierController.php';
    require_once __DIR__ . '/../config/database.php';

    $data = json_decode(file_get_contents('php://input'), true);
    $controller = new SupplierController();
    $result = $controller->store($data);

    header('Content-Type: application/json');
    echo json_encode($result);
});

$router->get('/api/suppliers/{id}', function ($id) {
    require_once __DIR__ . '/../app/controllers/SupplierController.php';
    require_once __DIR__ . '/../config/database.php';

    $controller = new SupplierController();
    $data = $controller->show((int) $id);

    header('Content-Type: application/json');
    echo json_encode($data);
});

// ============================================
// Route the request
// ============================================

$router->route();
