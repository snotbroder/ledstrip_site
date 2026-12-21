<?php

/** @var array $order (from the loop in __order-lists.php) */
/** @var string $order_number (from __order-card-pending.php) */
/** @var string $formatted_price (from __order-card-pending.php) */
/** @var string $delivery_text (from __order-card-pending.php) */
?>

<dialog id="order-modal-<?php _($order["order_pk"]) ?>" class="modal modal-wide" onclick="if (event.target === this) this.close()">
    <div class="flex justify-between items-center">
        <h5 class="font-medium">Ordre #<?php _($order_number) ?></h5>
        <form method="dialog">
            <button class="cta-secondary">Luk</button>
        </form>
    </div>
    <p class="small "><?php _timeago($order["order_created_at"]) ?> (<?php _(date("d/m/Y, H:i", (int) $order["order_created_at"])) ?>)</p>
    <div class="flex gap-2 items-center">
        <p class="tag-warning small">Ubehandlet</p>
        <p class="tag-inactive small"><?php _($delivery_text) ?></p>
    </div>

    <?php require ROOT . "/views/dashboard/dashboard_components/__order-customer.php"; ?>
    <?php require ROOT . "/views/dashboard/dashboard_components/__order-products-table.php"; ?>

    <div class="flex justify-end">
        <!-- mix-await shows a loading gif and disables the button while the email is being sent -->
        <button type="button" class="cta-primary w-fit" mix-post="/api/approve-order/<?php _($order["order_pk"]) ?>" mix-await='<img class="h-6 mx-auto" src="/static/assets/icons/loading-light.gif" alt="Indlæser">' mix-done="Markér som behandlet">Markér som behandlet</button>
    </div>
</dialog>
