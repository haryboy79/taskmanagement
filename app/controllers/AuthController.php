<?php
class AuthController extends Controller
{
    private User $user;

    public function __construct()
    {
        $this->user = new User();
    }

    /** Root URL — redirect based on auth state. */
    public function indexRedirect(): void
    {
        Auth::check() ? $this->redirect('dashboard') : $this->redirect('login');
    }

    // ----------------------------------------------------------------
    // Login
    // ----------------------------------------------------------------

    public function loginForm(): void
    {
        Auth::guest();
        $csrf  = $this->generateCsrf();
        $flash = $this->getFlash();
        $this->render('auth/login', compact('csrf', 'flash'), 'auth');
    }

    public function loginPost(): void
    {
        Auth::guest();
        $this->validateCsrf();

        $email    = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '';
        $password = $this->post('password');

        $errors = [];

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = htmlspecialchars(__('validation.invalid_email'), ENT_QUOTES, 'UTF-8');
        }
        if (empty($password)) {
            $errors[] = htmlspecialchars(__('validation.password_required'), ENT_QUOTES, 'UTF-8');
        }

        if (empty($errors)) {
            $userRow = $this->user->findByEmail($email);
            if ($userRow && $this->user->verifyPassword($password, $userRow['password'])) {
                Auth::login($userRow);
                $this->redirect('dashboard');
            } else {
                $errors[] = htmlspecialchars(__('auth.invalid_credentials'), ENT_QUOTES, 'UTF-8');
            }
        }

        $csrf  = $this->generateCsrf();
        $flash = ['type' => 'error', 'message' => implode('<br>', $errors)];
        $this->render('auth/login', compact('csrf', 'flash', 'email'), 'auth');
    }

    // ----------------------------------------------------------------
    // Register
    // ----------------------------------------------------------------

    public function registerForm(): void
    {
        Auth::guest();
        $csrf  = $this->generateCsrf();
        $flash = $this->getFlash();
        $old   = [];
        $this->render('auth/register', compact('csrf', 'flash', 'old'), 'auth');
    }

    public function registerPost(): void
    {
        Auth::guest();
        $this->validateCsrf();

        $fullName = $this->post('full_name');
        $email    = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '';
        $password = $this->post('password');
        $confirm  = $this->post('confirm_password');
        $whatsapp = $this->post('whatsapp', '+60');
        $roleInput = $this->post('role', 'client');
        $role     = in_array($roleInput, ['admin', 'team', 'client'], true) ? $roleInput : 'client';

        $errors = [];

        if (mb_strlen($fullName) < 2) {
            $errors[] = htmlspecialchars(__('validation.fullname_required'), ENT_QUOTES, 'UTF-8');
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = htmlspecialchars(__('validation.invalid_email'), ENT_QUOTES, 'UTF-8');
        }
        if (strlen($password) < 6) {
            $errors[] = htmlspecialchars(__('validation.password_min'), ENT_QUOTES, 'UTF-8');
        }
        if ($password !== $confirm) {
            $errors[] = htmlspecialchars(__('validation.password_mismatch'), ENT_QUOTES, 'UTF-8');
        }
        if (!empty($email) && $this->user->emailExists($email)) {
            $errors[] = htmlspecialchars(__('validation.email_taken'), ENT_QUOTES, 'UTF-8');
        }

        if (empty($errors)) {
            $this->user->create([
                'full_name' => $fullName,
                'email'     => $email,
                'password'  => $password,
                'whatsapp'  => $whatsapp,
                'role'      => $role,
            ]);
            $this->setFlash('success', htmlspecialchars(__('auth.register_success'), ENT_QUOTES, 'UTF-8'));
            $this->redirect('login');
        }

        $csrf  = $this->generateCsrf();
        $flash = ['type' => 'error', 'message' => implode('<br>', $errors)];
        $old   = compact('fullName', 'email', 'whatsapp', 'role');
        $old['full_name'] = $fullName;
        $this->render('auth/register', compact('csrf', 'flash', 'old'), 'auth');
    }

    // ----------------------------------------------------------------
    // Logout
    // ----------------------------------------------------------------

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('login');
    }
}
