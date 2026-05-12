<?php
$basePath = rtrim(BASE_URL, '/');
$users    = $users ?? [];
?>

<div class="max-w-2xl mx-auto">
    <!-- Page Header -->
    <div class="flex items-center gap-4 mb-6">
        <a href="<?= $basePath ?>/tasks"
           class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('task.edit') ?></h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                #<?= $task['id'] ?>
            </p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <form method="POST" action="<?= $basePath ?>/tasks/<?= $task['id'] ?>/edit" novalidate>
            <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">

            <div class="space-y-5">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        <?= __('task.title') ?> <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" required
                           value="<?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?>"
                           class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600
                                  bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                                  focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        <?= __('task.description') ?>
                    </label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600
                                     bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                                     focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm resize-none"><?= htmlspecialchars($task['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <!-- Status + Priority -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            <?= __('general.status') ?>
                        </label>
                        <select id="status" name="status"
                                class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600
                                       bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                                       focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
                            <?php foreach (['pending', 'in_progress', 'completed', 'cancelled'] as $s): ?>
                            <option value="<?= $s ?>" <?= $task['status'] === $s ? 'selected' : '' ?>>
                                <?= __('task.status.' . $s) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="priority" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            <?= __('task.priority') ?>
                        </label>
                        <select id="priority" name="priority"
                                class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600
                                       bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                                       focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
                            <?php foreach (['low', 'medium', 'high'] as $p): ?>
                            <option value="<?= $p ?>" <?= $task['priority'] === $p ? 'selected' : '' ?>>
                                <?= __('task.priority.' . $p) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Assigned To + Due Date -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="assigned_to" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            <?= __('task.assigned_to') ?>
                        </label>
                        <select id="assigned_to" name="assigned_to"
                                class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600
                                       bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                                       focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
                            <option value=""><?= __('task.not_assigned') ?></option>
                            <?php foreach ($users as $u): ?>
                            <option value="<?= $u['id'] ?>"
                                <?= (string)($task['assigned_to'] ?? '') === (string)$u['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($u['full_name'], ENT_QUOTES, 'UTF-8') ?>
                                (<?= htmlspecialchars($u['role'], ENT_QUOTES, 'UTF-8') ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="due_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            <?= __('task.due_date') ?>
                        </label>
                        <input type="date" id="due_date" name="due_date"
                               value="<?= htmlspecialchars($task['due_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                               class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600
                                      bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                                      focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-3 mt-6 pt-5 border-t border-gray-100 dark:border-gray-700">
                <button type="submit"
                        class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-sm transition-colors">
                    <?= __('general.save') ?>
                </button>
                <a href="<?= $basePath ?>/tasks"
                   class="px-5 py-2.5 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600
                          text-gray-700 dark:text-gray-300 font-semibold rounded-lg text-sm transition-colors">
                    <?= __('general.cancel') ?>
                </a>
            </div>
        </form>
    </div>
</div>
