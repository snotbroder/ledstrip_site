<?php

/** @var array $order (with "order_products", from api-get-orders.php) */
/** @var string $formatted_price (from the order card) */
?>

<!-- Products table, same setup as the users table but smaller -->
<section class="border border-(--darkened-eggshell) rounded-lg">
    <div class="grid grid-cols-[1.5fr_3fr_1fr_1.5fr_1.5fr] gap-4 bg-(--pure-eggshell) px-4 py-3 rounded-t-lg">
        <p class="small text-(--darkened-blackbean) font-medium">SKU</p>
        <p class="small text-(--darkened-blackbean) font-medium">Artikel</p>
        <p class="small text-(--darkened-blackbean) font-medium text-right">Antal</p>
        <p class="small text-(--darkened-blackbean) font-medium text-right">Stk. pris</p>
        <p class="small text-(--darkened-blackbean) font-medium text-right">I alt</p>
    </div>

    <?php foreach ($order["order_products"] as $order_product):
        // the price is the one from when the order was made, not the product's current price
        $line_total = $order_product["order_product_price"] * $order_product["order_product_quantity"];
    ?>
        <div class="grid grid-cols-[1.5fr_3fr_1fr_1.5fr_1.5fr] gap-4 items-center px-4 py-3 border-t border-(--darkened-eggshell)">
            <p class="small text-(--pure-blackbean)"><?php _esc($order_product["product_sku"]) ?></p>
            <p class="small font-medium"><?php _esc($order_product["order_product_name"]) ?></p>
            <p class="small text-right"><?php _esc($order_product["order_product_quantity"]) ?></p>
            <p class="small text-right"><?php _esc(_format_number($order_product["order_product_price"])) ?> kr.</p>
            <p class="small text-right font-medium"><?php _esc(_format_number($line_total)) ?> kr.</p>
        </div>
    <?php endforeach ?>

    <!-- Shipping is part of order_total, so it's shown here to make the rows add up to the total -->
    <div class="flex justify-between px-4 py-3 border-t border-(--darkened-eggshell)">
        <p class="small text-(--pure-blackbean)">Levering</p>
        <p class="small"><?php _esc(_format_number($order["order_shipping_price"])) ?> kr.</p>
    </div>
    <div class="flex justify-between px-4 py-3 border-t border-(--darkened-eggshell) bg-(--pure-eggshell) rounded-b-lg">
        <p class="font-medium">Total eksl. moms</p>
        <p class="font-medium"><?php _esc($formatted_price) ?> kr.</p>
    </div>
</section>
