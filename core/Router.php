<?php
/**
 * Router — maps URLs to controller actions.
 *
 * URL patterns support {param} placeholders which are captured and
 * passed as arguments to the controller method.
 *
 * The URL is read from $_GET['url'] which is set by .htaccess QSA rewrite.
 */
class Router
{
    private array $routes = [];

    public function __construct()
    {
        $this->registerRoutes();
    }

    private function registerRoutes(): void
    {
        // Auth
        $this->add('GET',  '',                  'AuthController',      'indexRedirect');
        $this->add('GET',  'login',              'AuthController',      'loginForm');
        $this->add('POST', 'login',              'AuthController',      'loginPost');
        $this->add('GET',  'register',           'AuthController',      'registerForm');
        $this->add('POST', 'register',           'AuthController',      'registerPost');
        $this->add('GET',  'logout',             'AuthController',      'logout');

        // Dashboard
        $this->add('GET',  'dashboard',          'DashboardController', 'index');

        // Profile
        $this->add('GET',  'profile',            'ProfileController',   'index');
        $this->add('POST', 'profile',            'ProfileController',   'update');
        $this->add('POST', 'profile/password',   'ProfileController',   'changePassword');

        // Language switch
        $this->add('GET',  'lang/{code}',        'ProfileController',   'switchLang');

        // Tasks — 'tasks/create' MUST come before 'tasks/{id}/...' to avoid capture conflict
        $this->add('GET',  'tasks',              'TaskController',      'index');
        $this->add('GET',  'tasks/create',       'TaskController',      'create');
        $this->add('POST', 'tasks/create',       'TaskController',      'store');
        $this->add('GET',  'tasks/{id}/edit',    'TaskController',      'edit');
        $this->add('POST', 'tasks/{id}/edit',    'TaskController',      'update');
        $this->add('POST', 'tasks/{id}/delete',  'TaskController',      'destroy');
        $this->add('POST', 'tasks/{id}/status',  'TaskController',      'updateStatus');

        // Users (admin only)
        $this->add('GET',  'users',              'UserController',      'index');
        $this->add('GET',  'users/{id}/edit',    'UserController',      'edit');
        $this->add('POST', 'users/{id}/edit',    'UserController',      'update');
        $this->add('POST', 'users/{id}/delete',  'UserController',      'destroy');
    }

    private function add(string $method, string $pattern, string $controller, string $action): void
    {
        $this->routes[] = compact('method', 'pattern', 'controller', 'action');
    }

    public function dispatch(): void
    {
        $url    = trim($_GET['url'] ?? '', '/');
        $method = $_SERVER['REQUEST_METHOD'];

        foreach ($this->routes as $route) {
            $regex = $this->patternToRegex($route['pattern']);

            if ($route['method'] === $method && preg_match($regex, $url, $matches)) {
                array_shift($matches); // remove full match, keep captures

                $controller = new $route['controller']();
                call_user_func_array([$controller, $route['action']], $matches);
                return;
            }
        }

        $this->show404();
    }

    /** Convert route pattern like 'lang/{code}' to a regex like '#^lang/([^/]+)$#'. */
    private function patternToRegex(string $pattern): string
    {
        $escaped = preg_quote($pattern, '#');
        // Replace escaped {param} placeholders with capture groups
        $regex   = preg_replace('/\\\{(\w+)\\\}/', '([^/]+)', $escaped);
        return '#^' . $regex . '$#';
    }

    private function show404(): void
    {
        http_response_code(404);
        // Try to load a styled 404 via the main layout if auth is available
        if (Auth::check()) {
            $content = '<div class="text-center py-20">
                <h1 class="text-6xl font-bold text-gray-300 dark:text-gray-600">404</h1>
                <p class="text-xl text-gray-500 dark:text-gray-400 mt-4">Page not found.</p>
                <a href="' . BASE_URL . 'dashboard" class="mt-6 inline-block px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                    Back to Dashboard
                </a>
            </div>';
            require ROOT_PATH . '/app/views/layouts/main.php';
        } else {
            echo '<!DOCTYPE html><html><body style="font-family:sans-serif;text-align:center;padding:80px">
                <h1 style="font-size:4rem;color:#d1d5db">404</h1>
                <p style="color:#6b7280">Page not found.</p>
                <a href="' . BASE_URL . 'login" style="color:#6366f1">Back to Login</a>
            </body></html>';
        }
        exit;
    }
}
