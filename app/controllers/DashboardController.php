<?php
class DashboardController extends Controller
{
    private Task $task;

    public function __construct()
    {
        Auth::requireAuth();
        $this->task = new Task();
    }

    public function index(): void
    {
        $authUser = Auth::user();
        $role     = Auth::role();

        // Admins see aggregate stats across all tasks;
        // team and client see only their own assigned tasks.
        if ($role === 'admin') {
            $stats  = $this->task->countAll();
            $recent = $this->task->recentAll(5);
        } else {
            $userId = (int) $authUser['id'];
            $stats  = $this->task->countByUser($userId);
            $recent = $this->task->recentByUser($userId, 5);
        }

        $dueSoon = $this->task->getDueSoon($role === 'admin' ? 0 : (int)$authUser['id'], 3);

        $flash = $this->getFlash();
        $this->render('dashboard/index', compact('authUser', 'stats', 'recent', 'flash', 'dueSoon'));
    }
}
