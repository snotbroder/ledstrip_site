<?php

/** @var int $cart_quantity */
/** @var float $cart_total */
/** @var ?int $delivery_price (null on step 1, before a delivery method is picked) */

$order_total = $cart_total + ($delivery_price ?? 0);
?>

<h4 class="font-sora text-(--darkened-blackbean) mb-4">Pris i alt</h4>
<div class="flex justify-between items-center p-4 border-t-2 border-(--darkened-eggshell)">
    <p>Tilføj rabatkode</p>
    <form action="">
        <label for="discount" class="hidden">Rabatkode</label>
        <input name="discount" id="discount" type="text">
    </form>
</div>
<div class="flex flex-col gap-3 p-4">
    <div class="flex justify-between items-center">
        <p><?php _esc($cart_quantity) ?> <?php _esc($cart_quantity === 1 ? "vare" : "varer") ?></p>
        <p><?php _esc(_format_number($cart_total)) ?> kr.</p>
    </div>
    <div class="flex justify-between items-center">
        <p>Rabat</p>
        <p>0 kr.</p>
    </div>
    <div class="flex justify-between items-center">
        <p>Levering</p>
        <?php if ($delivery_price === null): ?>
            <p class="text-(--pure-blackbean)">Se næste side</p>
        <?php else: ?>
            <p><?php _esc(_format_number($delivery_price)) ?> kr.</p>
        <?php endif; ?>
    </div>
</div>
<div class="flex justify-between items-center p-4 border-t-2 border-(--darkened-eggshell)">
    <p class="font-sora font-semibold">Total</p>
    <div class="text-right">
        <p class="text-2xl font-medium"><?php _esc(_format_number($order_total)) ?> kr.</p>
        <p class="xsmall text-(--pure-blackbean)">eksl. moms</p>
    </div>
</div>