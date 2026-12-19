<?php

/** @var array $order (from the loop in __order-lists.php) */

// Only show the first 6 characters of the order_pk, same as the customer sees after ordering
$order_number = strtoupper(substr($order["order_pk"], 0, 6));

$formatted_price = _format_number($order["order_total"]);

// readable name for the delivery method saved on the order ("pickup" or "gls")
if ($order["order_shipping_method"] === "gls") {
    $delivery_text = "GLS forsendelse";
} else {
    $delivery_text = "Afhentning";
}

// the order can only be moved back to pending within 2 hours after it was processed
// order_updated_at is set when the order is marked as processed
$can_revert = time() - $order["order_updated_at"] < order_revert_seconds;
?>
<article class="flex flex-col gap-2 bg-(--light-eggshell) border border-(--darkened-eggshell) rounded-md p-4">
    <div class="flex justify-between items-center">
        <p class="font-medium text-(--pure-blackbean)">#<?php _($order_number) ?></p>
        <p class="xsmall tag-active">Behandlet</p>
    </div>
    <p class="font-medium"><?php _($order["company_name"]) ?></p>
    <p class="small">Behandlet <?php _timeago($order["order_updated_at"]) ?></p>

    <!-- opens this order's modal. Each modal gets the order_pk in its id, so the button opens the right one -->
    <button type="button" class="cta-secondary w-fit flex items-center gap-1" onclick="document.querySelector('#order-modal-<?php _($order["order_pk"]) ?>').showModal()">
        Se ordre
        <img class="w-4 h-4" src="/static/assets/icons/caret-right-darkened-blackbean.svg" alt="">
    </button>

    <?php require ROOT . "/views/dashboard/dashboard_components/__order-processed-modal.php"; ?>
</article>
