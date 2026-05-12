<?php
// ============================================================
// Task Management — Front Controller (Bootstrap)
// Every HTTP request passes through this file via .htaccess.
// ============================================================

define('ROOT_PATH', __DIR__);
define('DS', DIRECTORY_SEPARATOR);

// Start session before any output
session_name('tm_session');
session_start();

// ---- Load configuration ------------------------------------
require_once ROOT_PATH . '/config/config.php';

// ---- Load core classes (order matters) ---------------------
require_once ROOT_PATH . '/core/Database.php';
require_once ROOT_PATH . '/core/Model.php';
require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/core/Auth.php';
require_once ROOT_PATH . '/core/Router.php';

// ---- Load language file ------------------------------------
// Defines the global __() translation function and $LANG array.
$lang = $_SESSION['lang'] ?? DEFAULT_LANG;
// Guard: only allow known lang codes to prevent path traversal
if (!in_array($lang, ['en', 'ms'], true)) {
    $lang = 'en';
}
require_once ROOT_PATH . '/lang/' . $lang . '.php';

// ---- Load models -------------------------------------------
require_once ROOT_PATH . '/app/models/User.php';
require_once ROOT_PATH . '/app/models/Task.php';

// ---- Load controllers --------------------------------------
require_once ROOT_PATH . '/app/controllers/AuthController.php';
require_once ROOT_PATH . '/app/controllers/DashboardController.php';
require_once ROOT_PATH . '/app/controllers/ProfileController.php';
require_once ROOT_PATH . '/app/controllers/TaskController.php';
require_once ROOT_PATH . '/app/controllers/UserController.php';

// ---- Dispatch request to router ----------------------------
$router = new Router();
$router->dispatch();
