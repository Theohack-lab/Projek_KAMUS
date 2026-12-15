<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['pangkat' => 'perunggu', 'terkunci' => false]));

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

foreach (array_filter((['pangkat' => 'perunggu', 'terkunci' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $warna = [
        'perunggu'    => ['#7a3f17', '#c97a3e', '#f6c590'],
        'perak'       => ['#68707d', '#b8c0cc', '#f2f4f7'],
        'emas'        => ['#a8740a', '#edb458', '#fff3c9'],
        'platinum'    => ['#2f8186', '#7fd1d4', '#e8fcfc'],
        'berlian'     => ['#2858b0', '#5fa8f0', '#e3f2ff'],
        'master'      => ['#64288f', '#a566e0', '#f3e6ff'],
        'grandmaster' => ['#7d1029', '#e0455f', '#ffe2b8'],
    ];
    [$gelap, $tengah, $terang] = $warna[$pangkat] ?? $warna['perunggu'];
    $badan = 'M20 1.5 37 7v17c0 9.5-7.5 16.5-17 20.5C10.5 40.5 3 33.5 3 24V7z';
?>

<svg viewBox="0 0 40 46" aria-hidden="true" <?php echo e($attributes->class(['liga-lencana', 'terkunci' => $terkunci])); ?>>
    <?php if($terkunci): ?>
        <path d="<?php echo e($badan); ?>" fill="#cdb9a6"/>
        <path d="<?php echo e($badan); ?>" fill="#e6d7c8" transform="translate(20 23) scale(.86) translate(-20 -23)"/>
        <circle cx="20" cy="20.5" r="3.6" fill="none" stroke="#a99381" stroke-width="2.4"/>
        <rect x="15" y="22" width="10" height="8" rx="2" fill="#a99381"/>
    <?php else: ?>
        <path d="<?php echo e($badan); ?>" fill="<?php echo e($gelap); ?>"/>
        <path d="<?php echo e($badan); ?>" fill="<?php echo e($tengah); ?>" transform="translate(20 23) scale(.84) translate(-20 -23)"/>
        <path d="M20 4.5 8 8.6v11c3-1 9-3.4 12-6.6z" fill="#fff" opacity=".28"/>
        <g fill="<?php echo e($terang); ?>" stroke="<?php echo e($gelap); ?>" stroke-opacity=".35" stroke-width=".8" stroke-linejoin="round">
            <?php switch($pangkat):
                case ('perunggu'): ?>
                    <circle cx="20" cy="22" r="6.2"/>
                    <?php break; ?>
                <?php case ('perak'): ?>
                    <path d="M12 20.5 20 14l8 6.5M12 28.5 20 22l8 6.5" fill="none" stroke="<?php echo e($terang); ?>" stroke-opacity="1" stroke-width="3.2" stroke-linecap="round"/>
                    <?php break; ?>
                <?php case ('emas'): ?>
                    <path d="M28 14C18 14 13.5 21 13.5 31 23 31 28 25 28 14z"/>
                    <path d="M15 29.5 24 20" fill="none" stroke="<?php echo e($tengah); ?>" stroke-width="1.4" stroke-linecap="round"/>
                    <?php break; ?>
                <?php case ('platinum'): ?>
                    <path d="M20 14.5 26.5 18.2v7.6L20 29.5l-6.5-3.7v-7.6z"/>
                    <path d="M20 14.5v15M13.5 18.2 26.5 25.8M26.5 18.2 13.5 25.8" fill="none" stroke="<?php echo e($tengah); ?>" stroke-width="1"/>
                    <?php break; ?>
                <?php case ('berlian'): ?>
                    <path d="M20 13.5 28.5 21 20 31.5 11.5 21z"/>
                    <path d="M11.5 21h17M16 21l4-7.5 4 7.5-4 10.5z" fill="none" stroke="<?php echo e($tengah); ?>" stroke-width="1"/>
                    <?php break; ?>
                <?php case ('master'): ?>
                    <path d="m20 14 2.2 6 6.4.2-5.1 3.9 1.8 6.2L20 26.7l-5.3 3.6 1.8-6.2-5.1-3.9 6.4-.2z"/>
                    <?php break; ?>
                <?php case ('grandmaster'): ?>
                    <path d="M12 29.5V18l4.6 5L20 15.5 23.4 23l4.6-5v11.5z"/>
                    <path d="M12 32h16" fill="none" stroke="<?php echo e($terang); ?>" stroke-width="2.4" stroke-linecap="round"/>
                    <?php break; ?>
            <?php endswitch; ?>
        </g>
    <?php endif; ?>
</svg><?php /**PATH C:\xampp_new\htdocs\Projek_KAMUS\resources\views/components/lencana-liga.blade.php ENDPATH**/ ?>