<?php
// Total number of items in the cart, shown on the cart icon in the header
$header_cart_count = array_sum($_SESSION["user"]["cart"] ?? []);
?>

<?php if ($header_cart_count > 0): ?>
    <span class="absolute -top-1 -right-1 size-6 flex items-center justify-center rounded-full bg-(--darkened-blackbean) text-(--pure-eggshell) border-2 border-(--darkened-blackbean) xsmall font-semibold leading-none tabular-nums">
        <?php _esc($header_cart_count) ?>
    </span>
<?php endif; ?>