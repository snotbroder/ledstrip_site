<?php

/** @var string $item_pk */
/** @var int $item_quantity */
?>

<!-- Each click saves the new quantity in the cart right away -->
<div class="btn-group-incremental items-center">
    <button class="btn-decrease" type="button" aria-label="Færre" mix-post="/api/cart-update-item/<?php _esc($item_pk) ?>/decrease">-</button>
    <p class="min-w-8 text-center"><?php _esc($item_quantity) ?></p>
    <button class="btn-increase" type="button" aria-label="Flere" mix-post="/api/cart-update-item/<?php _esc($item_pk) ?>/increase">+</button>
</div>
