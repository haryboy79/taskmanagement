<?php
/**
 * Controller — base class for all controllers.
 * Provides rendering, redirects, CSRF protection, and flash messages.
 */
abstract class Controller
{
    /**
     * Render a view file wrapped inside a layout.
     * The inner view's output is captured and exposed as $content to the layout.
     */
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        // Expose all data keys as variables inside the view
        extract($data);

        // Buffer the inner view
        ob_start();
        require ROOT_PATH . '/app/views/' . $view . '.php';
        $content = ob_get_clean();

        // Render layout — layout file uses $content
        require ROOT_PATH . '/app/views/layouts/' . $layout . '.php';
    }

    protected function redirect(string $path = ''): void
    {
        header('Location: ' . BASE_URL . ltrim($path, '/'));
        exit;
    }

    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    /** Generate (or retrieve existing) CSRF token for the current session. */
    protected function generateCsrf(): string
    {
        if (empty($_SESSION[CSRF_TOKEN_NAME])) {
            $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        }
        return $_SESSION[CSRF_TOKEN_NAME];
    }

    /** Validate CSRF token from POST data — timing-safe comparison. */
    protected function validateCsrf(): void
    {
        $submitted    = $_POST[CSRF_TOKEN_NAME] ?? '';
        $sessionToken = $_SESSION[CSRF_TOKEN_NAME] ?? '';

        if (!hash_equals($sessionToken, $submitted)) {
            http_response_code(403);
            die('Security check failed. Please go back and try again.');
        }
    }

    /** Escape output to prevent XSS. */
    protected function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** Store a flash message in session (displayed once on next page). */
    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /** Retrieve and clear the stored flash message. */
    protected function getFlash(): array
    {
        $flash = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flash;
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function isGet(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }

    /** Get sanitized POST value. */
    protected function post(string $key, string $default = ''): string
    {
        return trim($_POST[$key] ?? $default);
    }
}
