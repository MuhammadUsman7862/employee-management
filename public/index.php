<?php
/**
 * Front controller: every request comes through this file.
 * It loads the code, checks CSRF, finds the right controller method and runs it.
 */
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/app/core/helpers.php';

spl_autoload_register(function (string $class): void {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $file = BASE_PATH . "/app/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

// ---- Routes: 'path' => [Controller, method] ---------------------------------
$routes = [
    'GET' => [
        ''                  => [DashboardController::class, 'index'],
        'dashboard'         => [DashboardController::class, 'index'],
        'login'             => [AuthController::class, 'showLogin'],
        'register'          => [AuthController::class, 'showRegister'],
        'employees'         => [EmployeeController::class, 'index'],
        'employees/create'  => [EmployeeController::class, 'create'],
        'employees/edit'    => [EmployeeController::class, 'edit'],
        'departments'       => [DepartmentController::class, 'index'],
        'departments/create'=> [DepartmentController::class, 'create'],
        'departments/edit'  => [DepartmentController::class, 'edit'],
        'users'             => [UserController::class, 'index'],
    ],
    'POST' => [
        'login'              => [AuthController::class, 'login'],
        'register'           => [AuthController::class, 'register'],
        'logout'             => [AuthController::class, 'logout'],
        'employees/store'    => [EmployeeController::class, 'store'],
        'employees/update'   => [EmployeeController::class, 'update'],
        'employees/delete'   => [EmployeeController::class, 'destroy'],
        'departments/store'  => [DepartmentController::class, 'store'],
        'departments/update' => [DepartmentController::class, 'update'],
        'departments/delete' => [DepartmentController::class, 'destroy'],
        'users/role'         => [UserController::class, 'updateRole'],
    ],
];

// ---- Error handling ---------------------------------------------------------
function show_error(int $status, string $message): void
{
    if (!headers_sent()) {
        http_response_code($status);
    }
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    View::render('errors/error', ['status' => $status, 'message' => $message], "Error $status");
}

set_exception_handler(function (Throwable $e): void {
    if ($e instanceof HttpException) {
        show_error($e->getCode(), $e->getMessage() ?: 'Something went wrong.');
        return;
    }
    log_error(get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    $msg = config('app.debug')
        ? get_class($e) . ': ' . $e->getMessage()
        : 'Something went wrong on our side. Please try again later.';
    show_error(500, $msg);
});

set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }
    throw new ErrorException($message, 0, $severity, $file, $line);
});

ini_set('display_errors', '0');

// ---- Run --------------------------------------------------------------------
Session::start();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$route = trim((string) ($_GET['route'] ?? ''), '/');

if ($method === 'POST' && !Session::verifyCsrf($_POST['csrf_token'] ?? null)) {
    throw new HttpException(403, 'Your form expired. Please go back, refresh the page and try again.');
}

if (!isset($routes[$method][$route])) {
    throw new HttpException(isset($routes['GET'][$route]) || isset($routes['POST'][$route]) ? 405 : 404,
        'The page you asked for does not exist.');
}

[$controllerClass, $action] = $routes[$method][$route];
(new $controllerClass())->$action();
