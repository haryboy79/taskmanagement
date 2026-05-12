<?php
$basePath = rtrim(BASE_URL, '/');
$role     = $authUser['role'];

// Badge colours per role
$roleBadge = match($role) {
    'admin'  => 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-300',
    'team'   => 'bg-blue-100   text-blue-700   dark:bg-blue-900/30   dark:text-blue-300',
    default  => 'bg-green-100  text-green-700  dark:bg-green-900/30  dark:text-green-300',
};

// Stat card helper
$stats = [
    'total'     => (int)($stats['total']     ?? 0),
    'completed' => (int)($stats['completed'] ?? 0),
    'pending'   => (int)($stats['pending']   ?? 0),
];
?>

<?php if (!empty($dueSoon)): ?>
<!-- Due-Soon Alert Banner -->
<div id="dueSoonAlert" class="mb-6 p-4 bg-orange-50 dark:bg-orange-900/20 border border-orange-300 dark:border-orange-700 rounded-xl">
    <div class="flex items-start justify-between gap-3">
        <div class="flex-1">
            <p class="font-semibold text-orange-800 dark:text-orange-300 text-sm">
                ⚠ <?= __('task.due_soon') ?> — <?= count($dueSoon) ?> <?= __('task.due_soon_msg') ?>
            </p>
            <ul class="mt-2 space-y-1">
                <?php foreach ($dueSoon as $dt): ?>
                <li class="text-xs text-orange-700 dark:text-orange-400">
                    • <?= htmlspecialchars($dt['title'], ENT_QUOTES, 'UTF-8') ?>
                    <span class="text-orange-500 dark:text-orange-500">(<?= date('d M Y', strtotime($dt['due_date'])) ?>)</span>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <button onclick="dismissDueSoonAlert()"
                class="flex-shrink-0 text-orange-500 dark:text-orange-400 hover:text-orange-700 dark:hover:text-orange-200 transition-colors text-lg leading-none font-bold"
                aria-label="Dismiss">✕</button>
    </div>
</div>
<script>
    if (sessionStorage.getItem('dueSoonDismissed')) {
        var el = document.getElementById('dueSoonAlert');
        if (el) el.remove();
    }
    function dismissDueSoonAlert() {
        sessionStorage.setItem('dueSoonDismissed', '1');
        document.getElementById('dueSoonAlert').remove();
    }
</script>
<?php endif; ?>

<!-- Welcome Header -->
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">
        <?= __('dashboard.welcome', ['name' => htmlspecialchars($authUser['name'], ENT_QUOTES, 'UTF-8')]) ?>
    </h1>
    <div class="flex items-center gap-2 mt-2">
        <span class="text-sm text-gray-500 dark:text-gray-400"><?= __('dashboard.your_role') ?>:</span>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize <?= $roleBadge ?>">
            <?= __('auth.role_' . $role) ?>
        </span>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">

    <!-- Total Tasks -->
    <div class="stat-card bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400"><?= __('dashboard.total_tasks') ?></p>
            <p class="text-3xl font-bold text-gray-900 dark:text-white mt-0.5"><?= $stats['total'] ?></p>
        </div>
    </div>

    <!-- Completed -->
    <div class="stat-card bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-green-100 dark:bg-green-900/30 flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400"><?= __('dashboard.completed') ?></p>
            <p class="text-3xl font-bold text-green-600 dark:text-green-400 mt-0.5"><?= $stats['completed'] ?></p>
        </div>
    </div>

    <!-- Pending -->
    <div class="stat-card bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-orange-100 dark:bg-orange-900/30 flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400"><?= __('dashboard.pending') ?></p>
            <p class="text-3xl font-bold text-orange-600 dark:text-orange-400 mt-0.5"><?= $stats['pending'] ?></p>
        </div>
    </div>

</div>

<!-- Recent Activity -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">

    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
            <?= __('dashboard.recent') ?>
        </h2>
    </div>

    <?php if (empty($recent)): ?>
        <div class="px-6 py-12 text-center">
            <svg class="w-12 h-12 text-gray-300 dark:text-gray-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="text-gray-500 dark:text-gray-400 text-sm"><?= __('dashboard.no_tasks') ?></p>
        </div>

    <?php else: ?>
        <!-- Desktop table -->
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <?= __('dashboard.title') ?>
                        </th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <?= __('general.status') ?>
                        </th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <?= __('dashboard.assigned_to') ?>
                        </th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            <?= __('general.status') === 'Status' ? 'Priority' : 'Keutamaan' ?>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <?php foreach ($recent as $task): ?>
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
                    ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white max-w-xs truncate">
                            <?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $statusBadge ?>">
                                <?= __('task.status.' . $task['status']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                            <?= htmlspecialchars($task['assigned_name'] ?? '—', ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $priorityBadge ?>">
                                <?= __('task.priority.' . $task['priority']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile card list -->
        <div class="sm:hidden divide-y divide-gray-100 dark:divide-gray-700">
            <?php foreach ($recent as $task): ?>
            <?php
            $statusBadge = match($task['status']) {
                'completed'   => 'bg-green-100  text-green-800  dark:bg-green-900/30  dark:text-green-300',
                'in_progress' => 'bg-blue-100   text-blue-800   dark:bg-blue-900/30   dark:text-blue-300',
                'cancelled'   => 'bg-red-100    text-red-800    dark:bg-red-900/30    dark:text-red-300',
                default       => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300',
            };
            ?>
            <div class="px-5 py-4">
                <p class="font-medium text-gray-900 dark:text-white text-sm">
                    <?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?>
                </p>
                <div class="flex items-center gap-2 mt-1.5">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium <?= $statusBadge ?>">
                        <?= __('task.status.' . $task['status']) ?>
                    </span>
                    <span class="text-xs text-gray-400 dark:text-gray-500">
                        <?= htmlspecialchars($task['assigned_name'] ?? '—', ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>
