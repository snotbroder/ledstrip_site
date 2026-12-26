<?php

/** @var array $product */

// Varenummer, length and diodetype
$subtitle_parts = [];
$subtitle_parts[] = $product["product_sku"];

if ($product["product_length"] !== null) {
    $subtitle_parts[] = _format_number($product["product_length"]) . " m";
}
if ($product["product_diode_mount"] !== null) {
    $subtitle_parts[] = $product["product_diode_mount"];
}

$subtitle = implode(" · ", $subtitle_parts);
?>

<article class="relative group flex flex-col gap-4 p-4 bg-(--light-eggshell) border-[1.5px] border-(--darkened-eggshell) rounded-md hover:bg-(--pure-eggshell) md:grid md:grid-cols-[4fr_1fr_1fr_1fr] md:items-center md:gap-x-4">
    <div class="col-start-1 col-end-4 flex items-center gap-4">
        <img class="w-24 h-18 shrink-0 rounded-sm object-cover" src="<?php _esc($product["product_img_path_1"]) ?>" alt="<?php _esc($product["product_name"]) ?>">
        <div class="flex flex-col gap-1">
            <p class="xsmall text-(--darkened-sea)"><?php _esc(_format_product_type($product["product_type"])) ?></p>
            <a href="/produkt/<?php _esc($product["product_type"]) ?>/<?php _esc($product["product_pk"]) ?>" class="font-sora font-semibold group-hover:underline after:absolute after:inset-0"><?php _esc($product["product_name"]) ?></a>
            <p class="small text-(--pure-blackbean)"><?php _esc($subtitle) ?></p>
        </div>
    </div>
    <div class="relative z-10 col-end-6 flex gap-2">
        <?php
        $item_pk = $product["product_pk"];
        $item_quantity = $product["cart_quantity"];
        require ROOT . "/views/components/__cart-quantity-buttons.php";
        ?>
        <!-- Got help from Claude: shows the dark X on hover, because the button turns transparent -->
        <button type="button" class="cta-danger cta-icon group/delete shrink-0" aria-label="Slet vare fra kurven" mix-delete="/api/cart-remove-item/<?php _esc($product["product_pk"]) ?>">

            <img class="w-5 h-5 pointer-events-none group-hover/delete:hidden" src="/static/assets/icons/trash-pure-eggshell.svg" alt="">
            <img class="w-5 h-5 pointer-events-none hidden group-hover/delete:block" src="/static/assets/icons/trash-darkened-blackbean.svg" alt="">
        </button>
    </div>
    <div class="row-start-2 col-start-1 col-end-6 flex justify-between gap-2">
        <div class="flex gap-2">
            <p><?php _esc($product["cart_quantity"]) ?></p>
            <p class="">&times;</p>
            <p><?php _esc(_format_number($product["product_price"])) ?> kr.</p>
        </div>
        <p class="font-semibold"><?php _esc(_format_number($product["cart_line_total"])) ?> kr.</p>
    </div>

</article>