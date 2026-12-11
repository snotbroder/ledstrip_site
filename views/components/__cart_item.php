<?php

/** @var array $product */

// Varenummer · diodetype
$subtitle = implode(" \u{00B7} ", array_filter([$product["product_sku"] ?? null, $product["product_diode_mount"] ?? null]));
?>

<article class="flex flex-col gap-4 p-4 bg-(--light-eggshell) border-[1.5px] border-(--darkened-eggshell) rounded-md md:grid md:grid-cols-[4fr_1fr_1fr_1fr] md:items-center md:gap-x-4">

    <div class="flex items-center gap-4">
        <img class="w-24 h-18 shrink-0 rounded-sm object-cover" src="<?php _($product["product_img_path_1"]) ?>" alt="<?php _($product["product_name"]) ?>">
        <div class="flex flex-col gap-1">
            <p class="xsmall text-(--darkened-sea) capitalize"><?php _($product["product_type"]) ?></p>
            <a href="/produkt/<?php _($product["product_type"]) ?>/<?php _($product["product_pk"]) ?>" class="font-sora font-semibold hover:underline"><?php _($product["product_name"]) ?></a>
            <p class="small text-(--pure-blackbean)"><?php _($subtitle) ?></p>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-4 md:contents">
        <div>
            <p class="small text-(--pure-blackbean) md:hidden">Antal</p>
            <p><?php _($product["cart_quantity"]) ?> stk.</p>
        </div>
        <div>
            <p class="small text-(--pure-blackbean) md:hidden">Pris pr. stk.</p>
            <p><?php _(_format_number($product["product_price"])) ?> kr.</p>
        </div>
        <div class="md:text-right">
            <p class="small text-(--pure-blackbean) md:hidden">I alt</p>
            <p class="font-semibold"><?php _(_format_number($product["cart_line_total"])) ?> kr.</p>
        </div>
    </div>
</article>
