<?php

/** @var array $product */

// Only show the specs this product has (optional columns can be NULL, e.g. beslag has no voltage)
$specs = [];
if ($product["product_length"] !== null)   $specs[] = _format_number($product["product_length"]) . " m";
if ($product["product_voltage"] !== null)  $specs[] = _format_number($product["product_voltage"]) . " V";
if ($product["product_ip_class"] !== null) $specs[] = "IP" . _format_number($product["product_ip_class"]);
?>

<!-- Same grid-cols as the header in page-dashboard-catalogue.php, so the columns line up -->
<article id="product-<?php _esc($product["product_pk"]); ?>" class="grid grid-cols-[3fr_2fr_2fr_1fr_1fr_1fr_2.75rem] gap-6 items-center bg-(--light-eggshell) px-4 py-6 border-t border-t-(--darkened-eggshell) last:rounded-b-lg group hover:bg-(--pure-eggshell)">
    <div class="flex flex-col gap-1 ">
        <p class="font-medium group-hover:text-(--darkened-sea)"><?php _esc($product["product_name"]); ?></p>
        <div class="flex gap-1">
            <?php foreach ($specs as $index => $spec) : ?>
                <?php if ($index > 0) : ?>
                    <p class="xsmall group-hover:text-(--darkened-sea)">&middot;</p>
                <?php endif; ?>
                <p class="xsmall group-hover:text-(--darkened-sea)"><?php _esc($spec); ?></p>
            <?php endforeach; ?>
        </div>
    </div>
    <p class="text-(--pure-blackbean) group-hover:text-(--darkened-sea)"><?php _esc($product["product_sku"]); ?></p>
    <p class="text-(--pure-blackbean) group-hover:text-(--darkened-sea)"><?php _esc(_format_product_type($product["product_type"])); ?></p>
    <p class="text-right text-(--pure-blackbean) group-hover:text-(--darkened-sea)"><?php _esc(number_format((float) $product["product_price"], 2, ',', '.')); ?></p>

    <p class="small <?php _esc($product["product_status"] == 1 ? "tag-active" : "tag-inactive"); ?>"><?php _esc($product["product_status"] == 1 ? "Aktiv" : "Inaktiv") ?></p>
    <input class="storage-input w-full" type="number" min="0" step="1" required aria-label="Lagerantal for <?php _esc($product["product_name"]); ?>" data-name="storage[<?php _esc($product["product_pk"]); ?>]" value="<?php _esc($product["product_storage_amount"]); ?>">
    <a href="/dashboard/katalog/rediger-produkt/<?php _esc($product["product_pk"]); ?>" class="cta-warning cta-icon group/edit" aria-label="Ret produkt">
        <img class="w-5 h-5 pointer-events-none group-hover/edit:hidden" src="/static/assets/icons/pencil-pure-eggshell.svg" alt="">
        <img class="w-5 h-5 pointer-events-none hidden group-hover/edit:block" src="/static/assets/icons/pencil-darkened-blackbean.svg" alt="">
    </a>
</article>