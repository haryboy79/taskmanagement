<?php
$basePath = rtrim(BASE_URL, '/');
$authUser = $authUser ?? Auth::user();
?>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white"><?= __('user.title') ?></h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            <?= count($users) ?> <?= __('user.total') ?>
        </p>
    </div>
</div>

<!-- User List -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">

    <?php if (empty($users)): ?>
        <div class="py-16 text-center">
            <p class="text-gray-500 dark:text-gray-400"><?= __('user.no_users') ?></p>
        </div>

    <?php else: ?>
        <!-- Desktop table -->
        <div class="hidden sm:block overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __('auth.full_name') ?></th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __('auth.email') ?></th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __('auth.whatsapp') ?></th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __('auth.role') ?></th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __('user.joined') ?></th>
                        <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider"><?= __('general.actions') ?></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php foreach ($users as $u): ?>
                <?php
                    $isSelf = (int)$u['id'] === (int)$authUser['id'];
                    $roleBadge = match($u['role']) {
                        'admin'  => 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300',
                        'team'   => 'bg-blue-100   text-blue-800   dark:bg-blue-900/30   dark:text-blue-300',
                        default  => 'bg-gray-100   text-gray-600   dark:bg-gray-700      dark:text-gray-400',
                    };
                ?>
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/40 flex items-center justify-center flex-shrink-0">
                                    <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400">
                                        <?= mb_strtoupper(mb_substr($u['full_name'], 0, 1)) ?>
                                    </span>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900 dark:text-white">
                                        <?= htmlspecialchars($u['full_name'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                    <?php if ($isSelf): ?>
                                    <span class="text-xs text-indigo-500 dark:text-indigo-400"><?= __('user.you') ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                            <?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                            <?= $u['whatsapp'] ? htmlspecialchars($u['whatsapp'], ENT_QUOTES, 'UTF-8') : '<span class="text-gray-400">—</span>' ?>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $roleBadge ?>">
                                <?= ucfirst($u['role']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400 text-sm">
                            <?= date('d M Y', strtotime($u['created_at'])) ?>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-3">
                                <a href="<?= $basePath ?>/users/<?= $u['id'] ?>/edit"
                                   class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors">
                                    <?= __('user.edit') ?>
                                </a>
                                <?php if (!$isSelf): ?>
                                <form method="POST" action="<?= $basePath ?>/users/<?= $u['id'] ?>/delete"
                                      onsubmit="return confirm('<?= htmlspecialchars(__('user.delete_confirm'), ENT_QUOTES, 'UTF-8') ?>')" class="inline">
                                    <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= htmlspecialchars($_SESSION[CSRF_TOKEN_NAME] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit"
                                            class="text-xs font-medium text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 transition-colors">
                                        <?= __('user.delete') ?>
                                    </button>
                                </form>
                                <?php else: ?>
                                <span class="text-xs text-gray-300 dark:text-gray-600"><?= __('user.delete') ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile card list -->
        <div class="sm:hidden divide-y divide-gray-100 dark:divide-gray-700">
        <?php foreach ($users as $u): ?>
        <?php
            $isSelf = (int)$u['id'] === (int)$authUser['id'];
            $roleBadge = match($u['role']) {
                'admin'  => 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300',
                'team'   => 'bg-blue-100   text-blue-800   dark:bg-blue-900/30   dark:text-blue-300',
                default  => 'bg-gray-100   text-gray-600   dark:bg-gray-700      dark:text-gray-400',
            };
        ?>
            <div class="px-5 py-4">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white text-sm">
                            <?= htmlspecialchars($u['full_name'], ENT_QUOTES, 'UTF-8') ?>
                            <?php if ($isSelf): ?>
                            <span class="text-xs text-indigo-500">(<?= __('user.you') ?>)</span>
                            <?php endif; ?>
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5"><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                    <a href="<?= $basePath ?>/users/<?= $u['id'] ?>/edit"
                       class="text-xs text-indigo-600 dark:text-indigo-400 flex-shrink-0">
                        <?= __('user.edit') ?>
                    </a>
                </div>
                <div class="mt-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium <?= $roleBadge ?>">
                        <?= ucfirst($u['role']) ?>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>
