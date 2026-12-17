<?php
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/_.php";

// Got help from Claude
// Get the products in the cart from the database. Used by all cart steps

$cart = $_SESSION["user"]["cart"] ?? [];
$products = [];
$cart_total = 0;
$cart_quantity = 0;

if (!empty($cart)) {
    // One ? for each product in the cart
    $placeholders = implode(", ", array_fill(0, count($cart), "?"));

    // LEFT JOIN, so products without specs are included
    $sql = "SELECT products.*, product_specs.* FROM products
            LEFT JOIN product_specs ON product_specs.product_fk = products.product_pk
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
        $cart_quantity += $product["cart_quantity"];
    }
    unset($product);
}
