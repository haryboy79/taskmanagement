<?php
class ProfileController extends Controller
{
    private User $user;

    public function __construct()
    {
        $this->user = new User();
    }

    public function index(): void
    {
        Auth::requireAuth();
        $authUser = Auth::user();
        $userData = $this->user->findById((int) $authUser['id']);
        $csrf     = $this->generateCsrf();
        $flash    = $this->getFlash();
        $this->render('profile/index', compact('authUser', 'userData', 'csrf', 'flash'));
    }

    public function update(): void
    {
        Auth::requireAuth();
        $this->validateCsrf();

        $authUser = Auth::user();
        $fullName = $this->post('full_name');
        $whatsapp = $this->post('whatsapp');

        $errors = [];
        if (mb_strlen($fullName) < 2) {
            $errors[] = htmlspecialchars(__('validation.fullname_required'), ENT_QUOTES, 'UTF-8');
        }

        if (empty($errors)) {
            $this->user->updateProfile((int) $authUser['id'], [
                'full_name' => $fullName,
                'whatsapp'  => $whatsapp,
            ]);
            // Refresh name in session
            $_SESSION['user_name'] = $fullName;
            $this->setFlash('success', htmlspecialchars(__('profile.update_success'), ENT_QUOTES, 'UTF-8'));
        } else {
            $this->setFlash('error', implode('<br>', $errors));
        }

        $this->redirect('profile');
    }

    public function changePassword(): void
    {
        Auth::requireAuth();
        $this->validateCsrf();

        $authUser = Auth::user();
        $current  = $this->post('current_password');
        $new      = $this->post('new_password');
        $confirm  = $this->post('confirm_password');

        $userData = $this->user->findById((int) $authUser['id']);
        $errors   = [];

        if (!$userData || !$this->user->verifyPassword($current, $userData['password'])) {
            $errors[] = htmlspecialchars(__('profile.wrong_current_password'), ENT_QUOTES, 'UTF-8');
        }
        if (strlen($new) < 6) {
            $errors[] = htmlspecialchars(__('validation.password_min'), ENT_QUOTES, 'UTF-8');
        }
        if ($new !== $confirm) {
            $errors[] = htmlspecialchars(__('validation.password_mismatch'), ENT_QUOTES, 'UTF-8');
        }

        if (empty($errors)) {
            $this->user->updatePassword((int) $authUser['id'], $new);
            $this->setFlash('success', htmlspecialchars(__('profile.password_changed'), ENT_QUOTES, 'UTF-8'));
        } else {
            $this->setFlash('error', implode('<br>', $errors));
        }

        $this->redirect('profile');
    }

    /** Switch UI language — accessible without full auth check. */
    public function switchLang(string $code): void
    {
        $allowed = ['en', 'ms'];
        if (in_array($code, $allowed, true)) {
            $_SESSION['lang'] = $code;
        }

        // Redirect back to the referring page, or dashboard/login as fallback
        $back = $_SERVER['HTTP_REFERER'] ?? '';
        if (empty($back) || !str_starts_with($back, BASE_URL)) {
            $back = BASE_URL . (Auth::check() ? 'dashboard' : 'login');
        }

        header('Location: ' . $back);
        exit;
    }
}
