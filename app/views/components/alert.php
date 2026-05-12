<?php
/**
 * Alert / flash message component.
 * Expects $flash = ['type' => 'success|error|warning|info', 'message' => '...']
 * $flash is either passed from the controller or read from session here.
 */
$flash = $flash ?? ($_SESSION['flash'] ?? []);
if (!empty($flash) && !empty($flash['type'])):
    $type = $flash['type'];
    $colorMap = [
        'success' => 'bg-green-50  border-green-400  text-green-800  dark:bg-green-900/20  dark:border-green-500  dark:text-green-300',
        'error'   => 'bg-red-50    border-red-400    text-red-800    dark:bg-red-900/20    dark:border-red-500    dark:text-red-300',
        'warning' => 'bg-yellow-50 border-yellow-400 text-yellow-800 dark:bg-yellow-900/20 dark:border-yellow-500 dark:text-yellow-300',
        'info'    => 'bg-blue-50   border-blue-400   text-blue-800   dark:bg-blue-900/20   dark:border-blue-500   dark:text-blue-300',
    ];
    $iconMap = [
        'success' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'error'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'warning' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>',
        'info'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    ];
    $classes = $colorMap[$type] ?? $colorMap['info'];
    $icon    = $iconMap[$type]  ?? $iconMap['info'];
?>
<div class="mb-5 flex items-start gap-3 px-4 py-3 border-l-4 rounded-r-lg <?= $classes ?>" role="alert">
    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <?= $icon ?>
    </svg>
    <div class="flex-1 text-sm leading-snug">
        <?= $flash['message'] /* upstream controllers use htmlspecialchars before storing; multi-line joined with <br> is safe */ ?>
    </div>
</div>
<?php
    // Clear flash from session after displaying
    unset($_SESSION['flash']);
endif;
?>
