<?php

/** @var array $product */
// For header search
$subtitle = implode(" \u{00B7} ",array_filter([$product["product_sku"] ?? null, _format_product_type($product["product_type"])]));
?>
<a href="/produkt/<?php _($product["product_type"]) ?>/<?php _($product["product_pk"]) ?>"
    class="flex items-center gap-3 p-3 border-t border-(--darkened-eggshell) first:border-t-0 hover:bg-(--pure-eggshell)">
    <img class="w-12 h-9 shrink-0 rounded-sm object-cover" src="<?php _($product["product_img_path_1"]) ?>" alt="<?php _($product["product_name"]) ?>">
    <div class="flex flex-col">
        <p class="small font-sora font-semibold"><?php _($product["product_name"]) ?></p>
        <p class="xsmall text-(--pure-blackbean)"><?php _($subtitle) ?></p>
    </div>
</a>