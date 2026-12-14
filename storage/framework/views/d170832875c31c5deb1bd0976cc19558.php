<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['nama']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['nama']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php switch($nama):
    case ('api'): ?>
        <svg <?php echo e($attributes->merge(['viewBox' => '0 0 32 32', 'aria-hidden' => 'true'])); ?>><path d="M16 2c1 5 8 8 8 15a8 8 0 0 1-16 0c0-3 1.5-5 3-6.5 0 2 1 3 2 3 0-4 1-8 3-11.5z" fill="#ff9a1f"/><path d="M16 15c2 2.5 4 4 4 7a4 4 0 0 1-8 0c0-2 1.5-3.5 2-4.5.5 1 1 1.5 2 1.5 0-1.5 0-2.5 0-4z" fill="#ffd23f"/></svg>
        <?php break; ?>
    <?php case ('koin'): ?>
        <svg <?php echo e($attributes->merge(['viewBox' => '0 0 32 32', 'aria-hidden' => 'true'])); ?>><circle cx="16" cy="18" r="13" fill="#7a3b17"/><circle cx="16" cy="15" r="13" fill="#c8793c"/><circle cx="16" cy="15" r="9.5" fill="#d98f50" stroke="#a85a26" stroke-width="1.5"/><path d="M16 9.5 20.5 15 16 20.5 11.5 15z" fill="#a85a26"/><path d="M10.5 11a7 7 0 0 1 6-3" stroke="#f6c590" stroke-width="2" stroke-linecap="round" fill="none"/></svg>
        <?php break; ?>
    <?php case ('tumpukan'): ?>
        <svg <?php echo e($attributes->merge(['viewBox' => '0 0 120 90', 'aria-hidden' => 'true'])); ?>>
            <?php $__currentLoopData = [[26, 68], [60, 68], [94, 68], [43, 54], [77, 54], [60, 40], [60, 34]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$x, $y]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <ellipse cx="<?php echo e($x); ?>" cy="<?php echo e($y + 5); ?>" rx="22" ry="9" fill="#7a3b17"/>
                <ellipse cx="<?php echo e($x); ?>" cy="<?php echo e($y); ?>" rx="22" ry="9" fill="#c8793c" stroke="#a85a26" stroke-width="1.5"/>
                <ellipse cx="<?php echo e($x); ?>" cy="<?php echo e($y); ?>" rx="15" ry="5.5" fill="#d98f50"/>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <path d="M60 30.5 64 34 60 37.5 56 34z" fill="#a85a26"/>
            <path d="M14 20l2 5 5 2-5 2-2 5-2-5-5-2 5-2zM104 30l1.5 3.5 3.5 1.5-3.5 1.5-1.5 3.5-1.5-3.5-3.5-1.5 3.5-1.5z" fill="#edb458"/>
        </svg>
        <?php break; ?>
    <?php case ('peti'): ?>
        <svg <?php echo e($attributes->merge(['viewBox' => '0 0 40 40', 'aria-hidden' => 'true'])); ?>><rect x="4" y="17" width="32" height="19" rx="3" fill="#a65a22"/><path d="M4 19v-5a9 9 0 0 1 9-9h14a9 9 0 0 1 9 9v5z" fill="#c8793c"/><rect x="4" y="17" width="32" height="4" fill="#7a3b17"/><rect x="9" y="6" width="4" height="30" fill="#edb458"/><rect x="27" y="6" width="4" height="30" fill="#edb458"/><rect x="16" y="15" width="8" height="10" rx="2" fill="#edb458"/><circle cx="20" cy="19.5" r="1.7" fill="#6d1129"/></svg>
        <?php break; ?>
    <?php case ('xp'): ?>
        <svg <?php echo e($attributes->merge(['viewBox' => '0 0 32 32', 'aria-hidden' => 'true'])); ?>><path d="M19 2 6 18h8l-2 12 14-17h-9z" fill="#ffc800" stroke="#e6a100" stroke-width="1.5" stroke-linejoin="round"/></svg>
        <?php break; ?>
    <?php case ('level'): ?>
        <svg <?php echo e($attributes->merge(['viewBox' => '0 0 32 32', 'aria-hidden' => 'true'])); ?>><circle cx="16" cy="16" r="13" fill="#9e1b3f"/><path d="M10 16.5l4 4 8-9" stroke="#fff7ec" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <?php break; ?>
    <?php case ('hafal'): ?>
        <svg <?php echo e($attributes->merge(['viewBox' => '0 0 32 32', 'aria-hidden' => 'true'])); ?>><rect x="4" y="6" width="24" height="20" rx="3" fill="#9e1b3f"/><rect x="7" y="9" width="18" height="14" rx="2" fill="#fbf3e6"/><path d="M16 9v14" stroke="#edb458" stroke-width="2"/></svg>
        <?php break; ?>
    <?php case ('sempurna'): ?>
        <svg <?php echo e($attributes->merge(['viewBox' => '0 0 32 32', 'aria-hidden' => 'true'])); ?>><circle cx="16" cy="16" r="13" fill="#9e1b3f"/><circle cx="16" cy="16" r="9" fill="#fbf3e6"/><circle cx="16" cy="16" r="5" fill="#9e1b3f"/><circle cx="16" cy="16" r="2" fill="#edb458"/></svg>
        <?php break; ?>
    <?php case ('terjemah'): ?>
        <svg <?php echo e($attributes->merge(['viewBox' => '0 0 32 32', 'aria-hidden' => 'true'])); ?>><rect x="2" y="4" width="18" height="14" rx="4" fill="#e8879c"/><rect x="12" y="13" width="18" height="14" rx="4" fill="#edb458"/></svg>
        <?php break; ?>
        <?php case ('kopi'): ?>
        <svg <?php echo e($attributes->merge(['viewBox' => '0 0 32 32', 'aria-hidden' => 'true'])); ?>><path d="M10 2.5c-1.6 2 1.6 3 0 5.5M16 2.5c-1.6 2 1.6 3 0 5.5" stroke="#e0a066" stroke-width="1.8" fill="none" stroke-linecap="round"/><path d="M24 15h2a3.5 3.5 0 0 1 0 7h-2.8" fill="none" stroke="#7a3b17" stroke-width="2.2"/><path d="M4 11h20v9a8 8 0 0 1-8 8h-4a8 8 0 0 1-8-8z" fill="#c8793c"/><ellipse cx="14" cy="11" rx="10" ry="2.8" fill="#4a2410"/><path d="M8 17v3a5 5 0 0 0 2 4" stroke="#e8a468" stroke-width="2" stroke-linecap="round" fill="none"/></svg>
        <?php break; ?>
    <?php case ('teko'): ?>
        <svg <?php echo e($attributes->merge(['viewBox' => '0 0 32 32', 'aria-hidden' => 'true'])); ?>><path d="M6 16H3.6a2.6 2.6 0 0 0 0 6H6" fill="none" stroke="#7a3b17" stroke-width="2.2"/><path d="M25 14l5-3.5V18l-4.4-1.5z" fill="#a85a26"/><path d="M5 17a10 8.5 0 0 1 20 0v6a4 4 0 0 1-4 4H9a4 4 0 0 1-4-4z" fill="#c8793c"/><rect x="9" y="7" width="12" height="3.5" rx="1.7" fill="#7a3b17"/><circle cx="15" cy="5.6" r="2" fill="#edb458"/><path d="M8.5 19v3.5a3 3 0 0 0 1.5 2.5" stroke="#e8a468" stroke-width="2" stroke-linecap="round" fill="none"/></svg>
        <?php break; ?>
    <?php case ('termos'): ?>
        <svg <?php echo e($attributes->merge(['viewBox' => '0 0 32 32', 'aria-hidden' => 'true'])); ?>><rect x="8" y="9" width="16" height="21" rx="4.5" fill="#9e1b3f"/><rect x="10.5" y="2.5" width="11" height="7" rx="2.2" fill="#edb458"/><rect x="8" y="16" width="16" height="4.5" fill="#edb458"/><path d="M12 12v14" stroke="#c8486a" stroke-width="2" stroke-linecap="round"/></svg>
        <?php break; ?>
    <?php case ('ramuan'): ?>
        <svg <?php echo e($attributes->merge(['viewBox' => '0 0 32 32', 'aria-hidden' => 'true'])); ?>><path d="M12 5h8v6.5l5.6 11.2A5 5 0 0 1 21.1 30H10.9a5 5 0 0 1-4.5-7.3L12 11.5z" fill="#fbf3e6" stroke="#9e1b3f" stroke-width="2" stroke-linejoin="round"/><path d="M8 20h16l1.6 3.2A3.3 3.3 0 0 1 22.6 28H9.4a3.3 3.3 0 0 1-3-4.8z" fill="#e8879c"/><rect x="11" y="2" width="10" height="4.5" rx="1.8" fill="#edb458"/><circle cx="13.5" cy="24" r="1.4" fill="#fff7ec"/><circle cx="19" cy="22.5" r="1" fill="#fff7ec"/></svg>
        <?php break; ?>
<?php endswitch; ?><?php /**PATH C:\xampp_new\htdocs\bahasa-ulun\resources\views/components/gim.blade.php ENDPATH**/ ?>