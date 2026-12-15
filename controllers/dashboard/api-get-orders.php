<?php
// Get pending orders and the latest processed orders, with their products
require_once ROOT . "/config/db.php";

/** @var string $order_search_text (optional, set by api-search-orders.php) */

// search on order number or company name. no search text = all orders
$order_search_text = $order_search_text ?? "";
$search_sql = "";
$search_params = [];
if ($order_search_text !== "") {
    // escape % and _ so they aren't used as wildcards
    $escaped_text = addcslashes($order_search_text, "%_\\");
    $search_sql = "AND (orders.order_pk LIKE :search_number OR companies.company_name LIKE :search_company)";
    $search_params = [
        ":search_number"  => $escaped_text . "%",
        ":search_company" => "%" . $escaped_text . "%",
    ];
}

// pending orders, oldest first
$sql = "SELECT orders.*, companies.company_name,
            users.user_name, users.user_email, users.user_phone_prefix, users.user_phone
        FROM orders
        LEFT JOIN companies ON companies.company_pk = orders.company_fk
        LEFT JOIN users ON users.user_pk = orders.user_fk
        WHERE orders.order_status = 'pending' $search_sql
        ORDER BY orders.order_created_at ASC";
$stmt = $_db->prepare($sql);
$stmt->execute($search_params);
$pending_orders = $stmt->fetchAll();

// latest processed orders, newest first
$sql = "SELECT orders.*, companies.company_name,
            users.user_name, users.user_email, users.user_phone_prefix, users.user_phone
        FROM orders
        LEFT JOIN companies ON companies.company_pk = orders.company_fk
        LEFT JOIN users ON users.user_pk = orders.user_fk
        WHERE orders.order_status = 'processed' $search_sql
        ORDER BY orders.order_updated_at DESC
        LIMIT 5";
$stmt = $_db->prepare($sql);
$stmt->execute($search_params);
$processed_orders = $stmt->fetchAll();

// Got help from Claude
// get the products for all orders in one query, one ? per order_pk
$order_pks = array_merge(
    array_column($pending_orders, "order_pk"),
    array_column($processed_orders, "order_pk")
);
$products_by_order = [];
if ($order_pks) {
    $placeholders = implode(", ", array_fill(0, count($order_pks), "?"));
    $sql = "SELECT orders_products.*, products.product_sku
            FROM orders_products
            LEFT JOIN products ON products.product_pk = orders_products.product_fk
            WHERE orders_products.order_fk IN ($placeholders)";
    $stmt = $_db->prepare($sql);
    $stmt->execute($order_pks);

    // group products by order
    foreach ($stmt->fetchAll() as $order_product) {
        $products_by_order[$order_product["order_fk"]][] = $order_product;
    }
}

foreach ($pending_orders as $i => $order) {
    $pending_orders[$i]["order_products"] = $products_by_order[$order["order_pk"]] ?? [];
}
foreach ($processed_orders as $i => $order) {
    $processed_orders[$i]["order_products"] = $products_by_order[$order["order_pk"]] ?? [];
}

// count pickup and shipping orders
$pending_count = count($pending_orders);
$pickup_count = 0;
$shipping_count = 0;
foreach ($pending_orders as $order) {
    if ($order["order_shipping_method"] == "pickup") {
        $pickup_count++;
    } else {
        $shipping_count++;
    }
}
