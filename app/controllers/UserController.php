<?php
class UserController extends Controller
{
    private User $user;

    public function __construct()
    {
        Auth::requireRole('admin');
        $this->user = new User();
    }

    // ----------------------------------------------------------------
    // List all users
    // ----------------------------------------------------------------

    public function index(): void
    {
        $users    = $this->user->findAll();
        $authUser = Auth::user();
        $flash    = $this->getFlash();
        $this->render('users/index', compact('users', 'authUser', 'flash'));
    }

    // ----------------------------------------------------------------
    // Edit user
    // ----------------------------------------------------------------

    public function edit(string $id): void
    {
        $userData = $this->user->findById((int)$id);
        if (!$userData) {
            $this->setFlash('error', 'User not found.');
            $this->redirect('users');
        }

        $authUser = Auth::user();
        $csrf     = $this->generateCsrf();
        $flash    = $this->getFlash();
        $this->render('users/edit', compact('userData', 'authUser', 'csrf', 'flash'));
    }

    public function update(string $id): void
    {
        $this->validateCsrf();

        $userId   = (int)$id;
        $authUser = Auth::user();
        $userData = $this->user->findById($userId);

        if (!$userData) {
            $this->setFlash('error', 'User not found.');
            $this->redirect('users');
        }

        $fullName = $this->post('full_name');
        $whatsapp = $this->post('whatsapp');
        $role     = $this->post('role', $userData['role']);

        $errors = [];

        if (mb_strlen($fullName) < 2) {
            $errors[] = htmlspecialchars(__('validation.fullname_required'), ENT_QUOTES, 'UTF-8');
        }

        // Admin cannot change their own role
        if ($userId === (int)$authUser['id'] && $role !== $userData['role']) {
            $errors[] = htmlspecialchars(__('user.cannot_change_own_role'), ENT_QUOTES, 'UTF-8');
            $role = $userData['role'];
        }

        if (!in_array($role, ['admin', 'team', 'client'], true)) {
            $role = $userData['role'];
        }

        if (empty($errors)) {
            $this->user->updateProfile($userId, [
                'full_name' => $fullName,
                'whatsapp'  => $whatsapp,
            ]);
            if ($role !== $userData['role']) {
                $this->user->updateRole($userId, $role);
            }
            $this->setFlash('success', htmlspecialchars(__('user.update_success'), ENT_QUOTES, 'UTF-8'));
            $this->redirect('users');
        }

        $csrf  = $this->generateCsrf();
        $flash = ['type' => 'error', 'message' => implode('<br>', $errors)];
        // Refresh userData with posted values for re-display
        $userData['full_name'] = $fullName;
        $userData['whatsapp']  = $whatsapp;
        $userData['role']      = $role;
        $this->render('users/edit', compact('userData', 'authUser', 'csrf', 'flash'));
    }

    // ----------------------------------------------------------------
    // Delete user (soft)
    // ----------------------------------------------------------------

    public function destroy(string $id): void
    {
        $this->validateCsrf();

        $userId   = (int)$id;
        $authUser = Auth::user();

        // Prevent self-deletion
        if ($userId === (int)$authUser['id']) {
            $this->setFlash('error', htmlspecialchars(__('user.delete_self'), ENT_QUOTES, 'UTF-8'));
            $this->redirect('users');
        }

        $userData = $this->user->findById($userId);
        if ($userData) {
            $this->user->softDelete($userId);
            $this->setFlash('success', htmlspecialchars(__('user.delete_success'), ENT_QUOTES, 'UTF-8'));
        } else {
            $this->setFlash('error', 'User not found.');
        }

        $this->redirect('users');
    }
}
