<!DOCTYPE html>
<html lang="<?= htmlspecialchars($_SESSION['lang'] ?? 'en', ENT_QUOTES, 'UTF-8') ?>" class="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Tailwind CSS CDN (dark mode via class strategy) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] }
                }
            }
        }
    </script>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom styles -->
    <link rel="stylesheet" href="<?= rtrim(BASE_URL, '/') ?>/public/assets/css/app.css">

    <!-- Dark mode — applied BEFORE paint to prevent flash of unstyled content -->
    <script>
        (function () {
            if (localStorage.getItem('darkMode') === 'true') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-white to-purple-50 dark:from-gray-950 dark:via-gray-900 dark:to-gray-950 min-h-screen flex flex-col font-sans antialiased">

    <div class="flex-1 flex items-center justify-center p-4 py-12">
        <div class="w-full max-w-md space-y-6">

            <!-- Brand -->
            <div class="text-center">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-indigo-600 shadow-lg mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?>
                </h1>
            </div>

            <!-- Flash message -->
            <?php require ROOT_PATH . '/app/views/components/alert.php'; ?>

            <!-- Page content (login or register card) -->
            <?= $content ?>

        </div>
    </div>

    <!-- Footer -->
    <footer class="py-4 text-center text-xs text-gray-400 dark:text-gray-600">
        <p>&copy; <?= date('Y') ?> <?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?> &mdash;
            <a href="https://wa.me/601154272790" class="hover:text-indigo-500 transition-colors" target="_blank" rel="noopener">+601154272790</a>
            &bull;
            <a href="mailto:sifuimmarketing@gmail.com" class="hover:text-indigo-500 transition-colors">sifuimmarketing@gmail.com</a>
        </p>
    </footer>

    <script src="<?= rtrim(BASE_URL, '/') ?>/public/assets/js/app.js"></script>
</body>
</html>
