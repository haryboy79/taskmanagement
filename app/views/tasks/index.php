<?php
$basePath = rtrim(BASE_URL, '/');
$role     = Auth::role();
$authUser = $authUser ?? Auth::user();

$statusFilters = [
    ''            => __('task.filter_all'),
    'pending'     => __('task.status.pending'),
    'in_progress' => __('task.status.in_progress'),
    'completed'   => __('task.status.completed'),
    'cancelled'   => __('task.status.cancelled'),
];
$priorityFilters = [
    ''       => __('task.filter_all'),
    'high'   => __('task.priority.high'),
    'medium' => __('task.priority.medium'),
    'low'    => __('task.priority.low'),
];

$currentStatus   = $filters['status']   ?? '';
$currentPriority = $filters['priority'] ?? '';

function buildFilterUrl(string $status = '', string $priority = ''): string {
    $params = array_filter(['status' => $status, 'priority' => $priority]);
    return rtrim(BASE_URL, '/') . '/tasks' . ($params ? '?' . http_build_query($params) : '');
}
?>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white"><?= __('nav.tasks') ?></h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            <?= count($tasks) ?> <?= __('task.filter_all') ?> tasks
        </p>
    </div>
    <?php if ($role === 'admin'): ?>
    <a href="<?= $basePath ?>/tasks/create"
       class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-sm transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        <?= __('task.new') ?>
    </a>
    <?php endif; ?>
</div>

<!-- Filters -->
<div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-4 mb-6 flex flex-wrap gap-4">
    <!-- Status filter -->
    <div class="flex items-center gap-2 flex-wrap">
        <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __('general.status') ?>:</span>
        <?php foreach ($statusFilters as $val => $label): ?>
        <a href="<?= buildFilterUrl($val, $currentPriority) ?>"
           class="px-3 py-1 rounded-full text-xs font-medium transition-colors
                  <?= $currentStatus === $val
                      ? 'bg-indigo-600 text-white'
                      : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' ?>">
            <?= $label ?>
        </a>
        <?php endforeach; ?>
    </div>
    <!-- Priority filter -->
    <div class="flex items-center gap-2 flex-wrap">
        <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __('task.priority') ?>:</span>
        <?php foreach ($priorityFilters as $val => $label): ?>
        <a href="<?= buildFilterUrl($currentStatus, $val) ?>"
           class="px-3 py-1 rounded-full text-xs font-medium transition-colors
                  <?= $currentPriority === $val
                      ? 'bg-indigo-600 text-white'
                      : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' ?>">
            <?= $label ?>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<!-- Task List -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">

    <?php if (empty($tasks)): ?>
        <div class="py-16 text-center">
            <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="text-gray-500 dark:text-gray-400"><?= __('task.no_tasks') ?></p>
        </div>

    <?php else: ?>
        <!-- Desktop table -->
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __('task.title') ?></th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __('general.status') ?></th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __('task.priority') ?></th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __('task.assigned_to') ?></th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __('task.due_date') ?></th>
                        <?php if ($role !== 'client'): ?>
                        <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __('general.actions') ?></th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php foreach ($tasks as $task): ?>
                <?php
                    $statusBadge = match($task['status']) {
                        'completed'   => 'bg-green-100  text-green-800  dark:bg-green-900/30  dark:text-green-300',
                        'in_progress' => 'bg-blue-100   text-blue-800   dark:bg-blue-900/30   dark:text-blue-300',
                        'cancelled'   => 'bg-red-100    text-red-800    dark:bg-red-900/30    dark:text-red-300',
                        default       => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300',
                    };
                    $priorityBadge = match($task['priority']) {
                        'high'   => 'bg-red-100    text-red-700    dark:bg-red-900/30    dark:text-red-300',
                        'medium' => 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-300',
                        default  => 'bg-gray-100   text-gray-600   dark:bg-gray-700      dark:text-gray-400',
                    };
                    $isOverdue = !empty($task['due_date'])
                        && $task['status'] !== 'completed'
                        && $task['status'] !== 'cancelled'
                        && strtotime($task['due_date']) < strtotime('today');
                ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900 dark:text-white">
                                <?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                            <?php if (!empty($task['description'])): ?>
                            <div class="text-xs text-gray-400 dark:text-gray-500 mt-0.5 truncate max-w-xs">
                                <?= htmlspecialchars($task['description'], ENT_QUOTES, 'UTF-8') ?>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php if ($role !== 'client'): ?>
                            <!-- Inline status changer -->
                            <select data-task-id="<?= $task['id'] ?>"
                                    data-csrf="<?= htmlspecialchars($_SESSION[CSRF_TOKEN_NAME] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    onchange="updateTaskStatus(this)"
                                    class="text-xs font-medium px-2 py-1 rounded-full border-0 cursor-pointer
                                           <?= $statusBadge ?> bg-opacity-100">
                                <?php foreach (['pending','in_progress','completed','cancelled'] as $s): ?>
                                <option value="<?= $s ?>" <?= $task['status'] === $s ? 'selected' : '' ?>>
                                    <?= __('task.status.' . $s) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <?php else: ?>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $statusBadge ?>">
                                <?= __('task.status.' . $task['status']) ?>
                            </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $priorityBadge ?>">
                                <?= __('task.priority.' . $task['priority']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400 text-sm">
                            <?= htmlspecialchars($task['assigned_name'] ?? __('task.not_assigned'), ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td class="px-6 py-4 text-sm <?= $isOverdue ? 'text-red-600 dark:text-red-400 font-medium' : 'text-gray-600 dark:text-gray-400' ?>">
                            <?php if (!empty($task['due_date'])): ?>
                                <?= date('d M Y', strtotime($task['due_date'])) ?>
                                <?php if ($isOverdue): ?>
                                <span class="ml-1 text-xs">⚠</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-gray-400">—</span>
                            <?php endif; ?>
                        </td>
                        <?php if ($role !== 'client'): ?>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <?php if ($role === 'admin'): ?>
                                <a href="<?= $basePath ?>/tasks/<?= $task['id'] ?>/edit"
                                   class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors">
                                    <?= __('task.edit') ?>
                                </a>
                                <form method="POST" action="<?= $basePath ?>/tasks/<?= $task['id'] ?>/delete"
                                      onsubmit="return confirm('<?= __('task.delete_confirm') ?>')" class="inline">
                                    <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= htmlspecialchars($_SESSION[CSRF_TOKEN_NAME] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit"
                                            class="text-xs font-medium text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 transition-colors">
                                        <?= __('task.delete') ?>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile card list -->
        <div class="sm:hidden divide-y divide-gray-100 dark:divide-gray-700">
        <?php foreach ($tasks as $task): ?>
        <?php
            $statusBadge = match($task['status']) {
                'completed'   => 'bg-green-100  text-green-800  dark:bg-green-900/30  dark:text-green-300',
                'in_progress' => 'bg-blue-100   text-blue-800   dark:bg-blue-900/30   dark:text-blue-300',
                'cancelled'   => 'bg-red-100    text-red-800    dark:bg-red-900/30    dark:text-red-300',
                default       => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300',
            };
        ?>
            <div class="px-5 py-4">
                <div class="flex items-start justify-between gap-2">
                    <p class="font-medium text-gray-900 dark:text-white text-sm leading-snug flex-1">
                        <?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?>
                    </p>
                    <?php if ($role === 'admin'): ?>
                    <a href="<?= $basePath ?>/tasks/<?= $task['id'] ?>/edit"
                       class="text-xs text-indigo-600 dark:text-indigo-400 flex-shrink-0"><?= __('task.edit') ?></a>
                    <?php endif; ?>
                </div>
                <div class="flex items-center flex-wrap gap-2 mt-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium <?= $statusBadge ?>">
                        <?= __('task.status.' . $task['status']) ?>
                    </span>
                    <?php if (!empty($task['assigned_name'])): ?>
                    <span class="text-xs text-gray-400 dark:text-gray-500">
                        → <?= htmlspecialchars($task['assigned_name'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($task['due_date'])): ?>
                    <span class="text-xs text-gray-400 dark:text-gray-500">
                        📅 <?= date('d M Y', strtotime($task['due_date'])) ?>
                    </span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<script>
function updateTaskStatus(select) {
    var taskId = select.dataset.taskId;
    var csrf   = select.dataset.csrf;
    var status = select.value;
    var basePath = '<?= $basePath ?>';

    fetch(basePath + '/tasks/' + taskId + '/status', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: '<?= CSRF_TOKEN_NAME ?>=' + encodeURIComponent(csrf) + '&status=' + encodeURIComponent(status)
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (!data.success) {
            alert(data.message || 'Error updating status.');
            location.reload();
        }
    })
    .catch(function() { location.reload(); });
}
</script>
