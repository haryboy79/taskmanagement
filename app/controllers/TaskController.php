<?php
class TaskController extends Controller
{
    private Task $task;
    private User $user;

    public function __construct()
    {
        Auth::requireAuth();
        $this->task = new Task();
        $this->user = new User();
    }

    // ----------------------------------------------------------------
    // List
    // ----------------------------------------------------------------

    public function index(): void
    {
        $authUser = Auth::user();
        $role     = Auth::role();

        $filters = [
            'status'   => $_GET['status']   ?? '',
            'priority' => $_GET['priority'] ?? '',
        ];

        if ($role === 'admin') {
            $tasks = $this->task->findAll($filters);
        } else {
            $tasks = $this->task->findByUser((int)$authUser['id'], $filters);
        }

        $flash = $this->getFlash();
        $this->render('tasks/index', compact('authUser', 'tasks', 'filters', 'flash'));
    }

    // ----------------------------------------------------------------
    // Create
    // ----------------------------------------------------------------

    public function create(): void
    {
        Auth::requireRole('admin');
        $users = $this->user->findAll();
        $csrf  = $this->generateCsrf();
        $flash = $this->getFlash();
        $old   = [];
        $this->render('tasks/create', compact('users', 'csrf', 'flash', 'old'));
    }

    public function store(): void
    {
        Auth::requireRole('admin');
        $this->validateCsrf();

        $title       = $this->post('title');
        $description = $this->post('description');
        $status      = $this->post('status', 'pending');
        $priority    = $this->post('priority', 'medium');
        $assignedTo  = $this->post('assigned_to');
        $dueDate     = $this->post('due_date');

        $errors = [];
        if (mb_strlen($title) < 2) {
            $errors[] = htmlspecialchars('Task title must be at least 2 characters.', ENT_QUOTES, 'UTF-8');
        }

        if (empty($errors)) {
            $this->task->createTask([
                'title'       => $title,
                'description' => $description,
                'status'      => $status,
                'priority'    => $priority,
                'assigned_to' => $assignedTo,
                'created_by'  => Auth::id(),
                'due_date'    => $dueDate,
            ]);
            $this->setFlash('success', htmlspecialchars(__('task.create_success'), ENT_QUOTES, 'UTF-8'));
            $this->redirect('tasks');
        }

        $users = $this->user->findAll();
        $csrf  = $this->generateCsrf();
        $flash = ['type' => 'error', 'message' => implode('<br>', $errors)];
        $old   = compact('title', 'description', 'status', 'priority', 'assignedTo', 'dueDate');
        $old['assigned_to'] = $assignedTo;
        $this->render('tasks/create', compact('users', 'csrf', 'flash', 'old'));
    }

    // ----------------------------------------------------------------
    // Edit
    // ----------------------------------------------------------------

    public function edit(string $id): void
    {
        Auth::requireRole('admin');
        $task = $this->task->findById((int)$id);
        if (!$task) {
            http_response_code(404);
            $this->setFlash('error', 'Task not found.');
            $this->redirect('tasks');
        }

        $users = $this->user->findAll();
        $csrf  = $this->generateCsrf();
        $flash = $this->getFlash();
        $this->render('tasks/edit', compact('task', 'users', 'csrf', 'flash'));
    }

    public function update(string $id): void
    {
        Auth::requireRole('admin');
        $this->validateCsrf();

        $taskId = (int)$id;
        $task   = $this->task->findById($taskId);
        if (!$task) {
            $this->setFlash('error', 'Task not found.');
            $this->redirect('tasks');
        }

        $title       = $this->post('title');
        $description = $this->post('description');
        $status      = $this->post('status', 'pending');
        $priority    = $this->post('priority', 'medium');
        $assignedTo  = $this->post('assigned_to');
        $dueDate     = $this->post('due_date');

        $errors = [];
        if (mb_strlen($title) < 2) {
            $errors[] = 'Task title must be at least 2 characters.';
        }

        if (empty($errors)) {
            $this->task->updateTask($taskId, [
                'title'       => $title,
                'description' => $description,
                'status'      => $status,
                'priority'    => $priority,
                'assigned_to' => $assignedTo,
                'due_date'    => $dueDate,
            ]);
            $this->setFlash('success', htmlspecialchars(__('task.update_success'), ENT_QUOTES, 'UTF-8'));
            $this->redirect('tasks');
        }

        $users = $this->user->findAll();
        $csrf  = $this->generateCsrf();
        $flash = ['type' => 'error', 'message' => implode('<br>', $errors)];
        $this->render('tasks/edit', compact('task', 'users', 'csrf', 'flash'));
    }

    // ----------------------------------------------------------------
    // Delete
    // ----------------------------------------------------------------

    public function destroy(string $id): void
    {
        Auth::requireRole('admin');
        $this->validateCsrf();

        $task = $this->task->findById((int)$id);
        if ($task) {
            $this->task->softDelete((int)$id);
            $this->setFlash('success', htmlspecialchars(__('task.delete_success'), ENT_QUOTES, 'UTF-8'));
        } else {
            $this->setFlash('error', 'Task not found.');
        }

        $this->redirect('tasks');
    }

    // ----------------------------------------------------------------
    // Status update (AJAX — admin + team)
    // ----------------------------------------------------------------

    public function updateStatus(string $id): void
    {
        Auth::requireRole('admin', 'team');
        $this->validateCsrf();

        $taskId    = (int)$id;
        $newStatus = $this->post('status');
        $task      = $this->task->findById($taskId);

        if (!$task) {
            $this->json(['success' => false, 'message' => 'Task not found.'], 404);
        }

        // Team members can only update tasks assigned to them
        if (Auth::role() === 'team' && (int)$task['assigned_to'] !== Auth::id()) {
            $this->json(['success' => false, 'message' => 'Access denied.'], 403);
        }

        $updated = $this->task->updateStatus($taskId, $newStatus);

        if ($updated) {
            $this->json(['success' => true, 'message' => __('task.status_updated')]);
        } else {
            $this->json(['success' => false, 'message' => 'Invalid status value.'], 422);
        }
    }
}
