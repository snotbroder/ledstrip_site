<?php

// Fetch products from db
require_once ROOT . "/config/db.php";
// Only products that aren't deleted
// LEFT JOIN, so products without specs are included
$sql = "SELECT products.*, product_specs.* FROM products
        LEFT JOIN product_specs ON product_specs.product_fk = products.product_pk
        WHERE product_deleted_at = 0 ORDER BY product_pk"; //ASC LIMIT 6
$stmt = $_db->prepare($sql);
$stmt->execute();
$products = $stmt->fetchAll();
