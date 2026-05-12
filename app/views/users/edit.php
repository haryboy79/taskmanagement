<?php
$basePath = rtrim(BASE_URL, '/');
$authUser = $authUser ?? Auth::user();
$isSelf   = (int)$userData['id'] === (int)$authUser['id'];
?>

<div class="max-w-2xl mx-auto">
    <!-- Page Header -->
    <div class="flex items-center gap-4 mb-6">
        <a href="<?= $basePath ?>/users"
           class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= __('user.edit') ?></h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                <?= htmlspecialchars($userData['email'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <form method="POST" action="<?= $basePath ?>/users/<?= $userData['id'] ?>/edit" novalidate>
            <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">

            <div class="space-y-5">
                <!-- Full Name -->
                <div>
                    <label for="full_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        <?= __('auth.full_name') ?> <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="full_name" name="full_name" required
                           value="<?= htmlspecialchars($userData['full_name'], ENT_QUOTES, 'UTF-8') ?>"
                           class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600
                                  bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                                  focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
                </div>

                <!-- Email (read-only) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        <?= __('auth.email') ?>
                    </label>
                    <input type="email" disabled
                           value="<?= htmlspecialchars($userData['email'], ENT_QUOTES, 'UTF-8') ?>"
                           class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-700
                                  bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 text-sm cursor-not-allowed">
                </div>

                <!-- WhatsApp -->
                <div>
                    <label for="whatsapp" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        <?= __('auth.whatsapp') ?>
                    </label>
                    <input type="text" id="whatsapp" name="whatsapp"
                           value="<?= htmlspecialchars($userData['whatsapp'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="+601xxxxxxxx"
                           class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600
                                  bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                                  focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
                </div>

                <!-- Role -->
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        <?= __('auth.role') ?>
                    </label>
                    <?php if ($isSelf): ?>
                    <div class="flex items-center gap-2">
                        <input type="hidden" name="role" value="<?= htmlspecialchars($userData['role'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="text" disabled
                               value="<?= ucfirst($userData['role']) ?>"
                               class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-700
                                      bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 text-sm cursor-not-allowed">
                        <span class="text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap"><?= __('user.cannot_change_own_role') ?></span>
                    </div>
                    <?php else: ?>
                    <select id="role" name="role"
                            class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600
                                   bg-white dark:bg-gray-700 text-gray-900 dark:text-white
                                   focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm">
                        <?php foreach (['admin', 'team', 'client'] as $r): ?>
                        <option value="<?= $r ?>" <?= $userData['role'] === $r ? 'selected' : '' ?>>
                            <?= ucfirst($r) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-3 mt-6 pt-5 border-t border-gray-100 dark:border-gray-700">
                <button type="submit"
                        class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-sm transition-colors">
                    <?= __('general.save') ?>
                </button>
                <a href="<?= $basePath ?>/users"
                   class="px-5 py-2.5 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600
                          text-gray-700 dark:text-gray-300 font-semibold rounded-lg text-sm transition-colors">
                    <?= __('general.cancel') ?>
                </a>
            </div>
        </form>
    </div>
</div>
