<?php
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/_.php";

// Got help from Claude
// Get the products in the cart from the database

$cart = $_SESSION["user"]["cart"] ?? [];
$products = [];
$cart_total = 0;

if (!empty($cart)) {
    // One ? for each product in the cart
    $placeholders = implode(", ", array_fill(0, count($cart), "?"));

    $sql = "SELECT * FROM products
            WHERE product_pk IN ($placeholders) AND product_deleted_at = 0
            ORDER BY product_name";
    $stmt = $_db->prepare($sql);
    $stmt->execute(array_keys($cart));
    $products = $stmt->fetchAll();

    // Add quantity and line total to each product
    foreach ($products as &$product) {
        $product["cart_quantity"] = $cart[$product["product_pk"]];
        $product["cart_line_total"] = $product["product_price"] * $product["cart_quantity"];
        $cart_total += $product["cart_line_total"];
    }
    unset($product);
}
?>

<section class="flex flex-col gap-4">
    <?php if (empty($products)): ?>
        <p>Din kurv er tom.</p>
        <a href="/" class="hyperlink">Find produkter &rarr;</a>
    <?php else: ?>
        <!-- Column titles, only on desktop -->
        <div class="hidden md:grid md:grid-cols-[4fr_1fr_1fr_1fr] md:gap-x-4 px-4 small text-(--pure-blackbean)">
            <p>Produkt</p>
            <p>Antal</p>
            <p>Pris pr. stk.</p>
            <p class="text-right">I alt</p>
        </div>

        <?php foreach ($products as $product) {
            require ROOT . "/views/components/__cart_item.php";
        } ?>

        <div class="flex justify-between items-center p-4 border-t-2 border-(--darkened-eggshell)">
            <p class="font-sora font-semibold">Total</p>
            <div class="text-right">
                <p class="text-2xl font-medium"><?php _(_format_number($cart_total)) ?> kr.</p>
                <p class="xsmall text-(--pure-blackbean)">eksl. moms</p>
            </div>
        </div>
    <?php endif; ?>
</section>
