<?php
require_once ROOT . "/config/db.php";
require_once ROOT . "/models/ProductSearch.php";

try {
    $search_text = _validate_search($_POST["search"] ?? "");
} catch (Exception $e) {
    // Show the error under the search field and leave the product list as it is
    http_response_code(400);
?>
    <browser mix-update="#search-error"><?php _($e->getMessage()) ?></browser>
<?php
    exit;
}

// Sent by the search form on the index page (the type radios + the search field)
$search = new ProductSearch($_db);
$search->setType($_POST["type"] ?? "");
$search->setSearchText($search_text);
$products = $search->getProducts();

http_response_code(200);
?>
<browser mix-update="#search-error"></browser>

<browser mix-update="#product-count"><?php _(count($products)) ?> produkter</browser>

<browser mix-update="#product-list">
    <?php require ROOT . "/views/components/_product_list.php" ?>
</browser>
