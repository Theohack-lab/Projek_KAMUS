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
    case ('suara'): ?>
        <svg <?php echo e($attributes); ?> width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><path d="M2 6v4h3l4 3V3L5 6H2zm9.5-1.5a4 4 0 0 1 0 7l-.7-.9a2.9 2.9 0 0 0 0-5.2l.7-.9z"/></svg>
        <?php break; ?>
    <?php case ('centang'): ?>
        <svg <?php echo e($attributes); ?> width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8.5l3.2 3L13 4.5"/></svg>
        <?php break; ?>
    <?php case ('silang'): ?>
        <svg <?php echo e($attributes); ?> width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 4l8 8M12 4l-8 8"/></svg>
        <?php break; ?>
    <?php case ('cari'): ?>
        <svg <?php echo e($attributes); ?> width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="9" cy="9" r="5.5"/><path d="M13.5 13.5L17 17"/></svg>
        <?php break; ?>
    <?php case ('medali'): ?>
        <svg <?php echo e($attributes); ?> width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><circle cx="14" cy="14" r="10"/><path d="M7 15q3.5-5 7 0t7 0"/></svg>
        <?php break; ?>
<?php endswitch; ?>
<?php /**PATH C:\xampp_new\htdocs\bahasa-ulun\resources\views/components/ikon.blade.php ENDPATH**/ ?>