<?php
require_once ROOT . "/config/db.php";
require_once ROOT . "/models/ProductSearch.php";

// Sent by the search field in the header. Shows max 4 products in a dropdown under the field
define("header_search_limit", 4);

try {
    $search_text = _validate_search($_POST["search"] ?? "");
} catch (Exception $e) {
    http_response_code(400);
?>
    <browser mix-update=".header-search-results">
        <p class="small p-3 text-(--system-failure)"><?php _esc($e->getMessage()) ?></p>
    </browser>
<?php
    exit;
}

// Empty field: close the dropdown
if ($search_text === "") {
?>
    <browser mix-update=".header-search-results"></browser>
<?php
    exit;
}

// Same class as the index page, just limited to a few products
$search = new ProductSearch($_db);
$search->setSearchText($search_text);
$search->setLimit(header_search_limit);
$products = $search->getProducts();

http_response_code(200);
?>
<browser mix-update=".header-search-results">
    <?php if (count($products) === 0): ?>
        <p class="small p-3">Ingen produkter fundet</p>
    <?php endif; ?>
    <?php foreach ($products as $product):
        require ROOT . "/views/components/__product_card_small.php";
    endforeach; ?>
    <!-- The full results on the index page, using the query string from before -->
    <a class="hyperlink block small p-3 border-t border-(--darkened-eggshell)" href="/?search=<?php _esc(urlencode($search_text)) ?>">Se alle resultater &rarr;</a>
</browser>
