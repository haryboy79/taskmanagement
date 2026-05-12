<!DOCTYPE html>
<html lang="<?= htmlspecialchars($_SESSION['lang'] ?? 'en', ENT_QUOTES, 'UTF-8') ?>" class="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen flex flex-col font-sans antialiased">

    <!-- Sticky top navigation -->
    <?php require ROOT_PATH . '/app/views/components/navbar.php'; ?>

    <!-- Main content area -->
    <main class="flex-1 container mx-auto px-4 py-8 max-w-7xl w-full">
        <?php require ROOT_PATH . '/app/views/components/alert.php'; ?>
        <?= $content ?>
    </main>

    <!-- Footer -->
    <?php require ROOT_PATH . '/app/views/components/footer.php'; ?>

    <script src="<?= rtrim(BASE_URL, '/') ?>/public/assets/js/app.js"></script>
</body>
</html>
