<?php
/** @var array $products */
// Used by page-index.php on page load and by api-search-products.php after a search
?>
<?php if (count($products) === 0): ?>
    <p class="p-6">Ingen produkter matcher din søgning</p>
<?php endif; ?>
<?php foreach ($products as $product):
    require ROOT . "/views/components/__product_card.php";
endforeach; ?>
