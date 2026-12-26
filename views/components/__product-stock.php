<?php

/** @var array $product */

// The stock minus what the user already has in the cart
$cart_quantity = $_SESSION["user"]["cart"][$product["product_pk"]] ?? 0;
$available_amount = max(0, (int) $product["product_storage_amount"] - $cart_quantity);

if ($available_amount == 0) {
    $stock_tag = "tag-danger";
} elseif ($available_amount <= 7) {
    $stock_tag = "tag-warning";
} else {
    $stock_tag = "tag-success";
}
?>
<p class="small self-end <?php _esc($stock_tag) ?>">
    <?php _esc($available_amount) ?> på lager
</p>
