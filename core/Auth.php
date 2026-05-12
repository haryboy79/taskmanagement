<?php
/**
 * Auth — static authentication helper.
 * Manages session-based login state and role checks.
 */
class Auth
{
    public static function login(array $user): void
    {
        // Regenerate session ID to prevent session fixation attacks
        session_regenerate_id(true);

        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['full_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role']  = $user['role'];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
    }

    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function user(): array
    {
        return [
            'id'    => $_SESSION['user_id']    ?? null,
            'name'  => $_SESSION['user_name']  ?? '',
            'email' => $_SESSION['user_email'] ?? '',
            'role'  => $_SESSION['user_role']  ?? '',
        ];
    }

    public static function id(): ?int
    {
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    public static function role(): string
    {
        return $_SESSION['user_role'] ?? '';
    }

    /** Redirect to login if not authenticated. */
    public static function requireAuth(): void
    {
        if (!self::check()) {
            header('Location: ' . BASE_URL . 'login');
            exit;
        }
    }

    /** Redirect to 403 if authenticated user lacks the required role(s). */
    public static function requireRole(string ...$roles): void
    {
        self::requireAuth();
        if (!in_array(self::role(), $roles, true)) {
            http_response_code(403);
            die('<h1>403 — Access Denied</h1><p>You do not have permission to view this page.</p>');
        }
    }

    /** Redirect to dashboard if already logged in (for guest-only pages). */
    public static function guest(): void
    {
        if (self::check()) {
            header('Location: ' . BASE_URL . 'dashboard');
            exit;
        }
    }
}
