<?php

/** @var array $order */

$order_number = strtoupper(substr($order["order_pk"], 0, 6));
$formatted_price = _format_number($order["order_total"]); // used in the table

if ($order["order_shipping_method"] === "gls") {
    $delivery_text = "GLS forsendelse";
} else {
    $delivery_text = "Afhentning";
}
?>

<dialog id="order-modal-<?php _($order["order_pk"]) ?>" class="modal modal-wide" onclick="if (event.target === this) this.close()">
    <div class="flex justify-between items-center">
        <h5 class="font-medium">Ordre #<?php _($order_number) ?></h5>
        <form method="dialog">
            <button class="cta-secondary">Luk</button>
        </form>
    </div>
    <p class="small">Bestilt <?php _(date("d/m/Y, H:i", (int) $order["order_created_at"])) ?></p>
    <div class="flex gap-2 items-center">
        <?php if ($order["order_status"] === "processed") { ?>
            <p class="tag-active small">Behandlet</p>
        <?php } else { ?>
            <p class="tag-warning small">Afventer</p>
        <?php } ?>
        <p class="tag-inactive small"><?php _($delivery_text) ?></p>
    </div>

    <div class="overflow-x-auto">
        <div class="min-w-lg">
            <?php require ROOT . "/views/dashboard/dashboard_components/__order-products-table.php"; ?>
        </div>
    </div>
</dialog>
