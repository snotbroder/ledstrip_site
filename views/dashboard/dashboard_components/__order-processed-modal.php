<?php

/** @var array $order (from the loop in __order-lists.php) */
/** @var string $order_number (from __order-card-processed.php) */
/** @var string $formatted_price (from __order-card-processed.php) */
/** @var string $delivery_text (from __order-card-processed.php) */
/** @var bool $can_revert (from __order-card-processed.php) */
?>

<!-- An order is either pending or processed, so the id is still unique on the page -->
<dialog id="order-modal-<?php _($order["order_pk"]) ?>" class="modal modal-wide" onclick="if (event.target === this) this.close()">
    <div class="flex justify-between items-center">
        <h5 class="font-medium">Ordre #<?php _($order_number) ?></h5>
        <form method="dialog">
            <button class="cta-secondary">Luk</button>
        </form>
    </div>
    <p class="small">Behandlet <?php _timeago($order["order_updated_at"]) ?> (<?php _(date("d/m/Y, H:i", (int) $order["order_updated_at"])) ?>)</p>
    <div class="flex gap-2 items-center">
        <p class="tag-active small">Behandlet</p>
        <p class="tag-inactive small"><?php _($delivery_text) ?></p>
    </div>

    <?php require ROOT . "/views/dashboard/dashboard_components/__order-customer.php"; ?>
    <?php require ROOT . "/views/dashboard/dashboard_components/__order-products-table.php"; ?>

    <div class="flex gap-4 justify-end items-center">
        <?php if ($can_revert) { ?>
            <p class="small text-(--pure-blackbean)">Kan fortrydes indtil <?php _(date("H:i", (int) $order["order_updated_at"] + order_revert_seconds)) ?></p>
            <!-- moves the order back to pending, if it was marked as processed by mistake. No email is sent -->
            <button type="button" class="cta-danger w-fit" mix-post="/api/revert-order/<?php _($order["order_pk"]) ?>" mix-await='<img class="h-6 mx-auto" src="/static/assets/icons/loading-light.gif" alt="Indlæser">' mix-done="Fortryd">Fortryd</button>
        <?php } else { ?>
            <p class="small text-(--pure-blackbean)">Ordren kan kun fortrydes de første 2 timer</p>
            <button type="button" class="cta-danger opacity-30 w-fit" disabled>Fortryd</button>
        <?php } ?>
    </div>
</dialog>