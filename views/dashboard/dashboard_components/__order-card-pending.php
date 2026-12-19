<?php

/** @var array $order */

// Only show the first 6 characters of the order_pk, same as the customer sees after ordering
$order_number = strtoupper(substr($order["order_pk"], 0, 6));

$formatted_price = _format_number($order["order_total"]);

// number of different products (lines) and the total number of items across them
$product_count = count($order["order_products"]);
$item_count = 0;
foreach ($order["order_products"] as $order_product) {
    $item_count += $order_product["order_product_quantity"];
}

// readable name for the delivery method saved on the order ("pickup" or "gls")
if ($order["order_shipping_method"] === "gls") {
    $delivery_text = "GLS forsendelse";
} else {
    $delivery_text = "Afhentning";
}
?>
<!-- id: unique per order, handy for targeting one card with mixhtml -->
<article id="order-<?php _($order["order_pk"]) ?>" class="flex flex-col gap-4 bg-(--light-eggshell) border border-(--system-warning) rounded-md p-4">
    <div class="flex justify-between">
        <p class="font-medium text-xl text-(--pure-blackbean)">#<span><?php _($order_number) ?></span></p>
        <p class="xsmall tag-warning">Ubehandlet</p>
    </div>
    <div class="grid grid-cols-2 gap-2 items-center">
        <div>
            <p class="text-lg font-medium"><?php _($order["company_name"]) ?></p>
            <p class="small "><?php _timeago($order["order_created_at"]) ?> (<?php _(date("d/m/Y, H:i", (int) $order["order_created_at"])) ?>)</p>
        </div>
        <div class="grid grid-cols-2 gap-1">
            <div>
                <p class="font-medium xsmall mb-2">Ordrestørrelse</p>
                <p class=""><?php _($product_count == 1 ? "1 artikel" : "$product_count artikler") ?> &middot; <?php _("$item_count stk.") ?></p>
            </div>
            <div>
                <p class="font-medium xsmall mb-2">Total eksl. moms</p>
                <p class=""><?php _($formatted_price) ?> kr.</p>
            </div>
        </div>
    </div>
    <p>Leveringsmetode: <span class="font-medium"><?php _($delivery_text) ?></span></p>

    <section class="flex gap-4 justify-between border-t border-(--darkened-eggshell) pt-4">
        <!-- opens this order's modal. Each modal gets the order_pk in its id, so the button opens the right one -->
        <button type="button" class="cta-secondary flex items-center gap-1" onclick="document.querySelector('#order-modal-<?php _($order["order_pk"]) ?>').showModal()">
            Se ordre
            <img class="w-4 h-4" src="/static/assets/icons/caret-right-darkened-blackbean.svg" alt="">
        </button>
        <!-- <button class="cta-primary">Markér som behandlet</button> -->
    </section>

    <?php require ROOT . "/views/dashboard/dashboard_components/__order-pending-modal.php"; ?>
</article>