<?php
require_once ROOT . "/config/db.php";
require_once ROOT . "/models/ProductSearch.php";

try {
    $search_text = _validate_search($_POST["search"] ?? "");
} catch (Exception $e) {
    http_response_code(400);
?>
    <browser mix-update="#search-error"><?php _esc($e->getMessage()) ?></browser>
<?php
    exit;
}

// Sent by the search form on the index page (the type radios, the search field and the filters)
$search = new ProductSearch($_db);
$search->setType($_POST["type"] ?? "");
$search->setFilters($_POST);
$search->setSearchText($search_text);
$products = $search->getProducts();

http_response_code(200);
?>
<browser mix-update="#search-error"></browser>

<browser mix-update="#product-count"><?php _esc(count($products)) ?> produkter</browser>

<!-- The filter options change with the type -->
<browser mix-update="#filter-status">
    <?php require ROOT . "/views/components/__filter-status.php" ?>
</browser>
<browser mix-update="#filter-list">
    <?php require ROOT . "/views/components/_product_filters.php" ?>
</browser>

<browser mix-update="#product-list">
    <?php require ROOT . "/views/components/_product_list.php" ?>
</browser>

<browser mix-function="animate_products"></browser>
