<?php
$title = "Katalog";
$active = "index";

require_once ROOT . "/config/db.php";
require_once ROOT . "/views/components/_header.php";
require_once ROOT . "/models/ProductSearch.php";

// Search comes from the query string
$search = new ProductSearch($_db);
$search->setType($_GET["type"] ?? "");
$search->setFilters($_GET);

// A link with an invalid search still opens the page: the search is skipped and the error shown
$search_error = "";
try {
    $search->setSearchText(_validate_search($_GET["search"] ?? ""));
} catch (Exception $e) {
    $search_error = $e->getMessage();
}

$products = $search->getProducts();

// The radio buttons and their labels
$type_options = [
    "" => "Alle produkter",
    "ledstrip" => "LED-strips",
    "controller" => "Controllere",
    "beslag-og-montering" => "Beslag og montering",
];
?>


<section class="full-bleed py-8 -mt-8">
    <!-- Empty line, same height as the breadcrumb -->
    <p class="small mb-4" aria-hidden="true">&nbsp;</p>
    <h1 class="font-bungee text-(--light-eggshell)">Vores katalog</h1>
</section>
<!-- Got a little help from Claude -->
<form id="product-search" mix-post="/api/search-products" mix-delay="300" class="flex flex-wrap gap-4 lg:gap-6 my-8 lg:my-6">
    <?php foreach ($type_options as $value => $label): ?>
        <div class="type-button">
            <input name="type" id="type-<?php _esc($value ?: "all") ?>" type="radio" value="<?php _esc($value) ?>"
                <?php if ($value === $search->getType()) echo "checked"; ?>
                data-auto-submit>
            <label for="type-<?php _esc($value ?: "all") ?>"><?php _esc($label) ?></label>
        </div>
    <?php endforeach; ?>
</form>
<section class="grid gap-4 grid-cols-1 lg:grid-cols-4">
    <section id="product-filters" class="self-start overflow-hidden border border-b-[1.5px] border-(--darkened-eggshell) rounded-md">
        <div class="bg-(--darkened-blackbean) p-6">
            <div class="flex justify-between items-center gap-4">
                <h5 class="font-bungee text-(--pure-eggshell)">Filter</h5>
                <button id="filter-button" type="button" class="cta-secondary lg:hidden" aria-expanded="false" aria-controls="filter-list">Vis filtre</button>
            </div>
            <div id="filter-status">
                <?php require ROOT . "/views/components/__filter-status.php" ?>
            </div>
        </div>
        <div id="filter-list" class="hidden lg:block overflow-hidden">
            <?php require ROOT . "/views/components/_product_filters.php" ?>
        </div>
    </section>

    <section class="lg:col-start-2 lg:col-end-5 flex flex-col gap-4">
        <div class="flex justify-between items-center">
            <h2 class="font-bungee text-(--darkened-blackbean)">Alle produkter</h2>
            <p id="product-count" class=" text-(--pure-blackbean)"><?php _esc(count($products)) ?> produkter</p>
        </div>
        <div>
            <label class="hidden" for="search">Search</label>
            <input form="product-search" class="search-input" data-auto-submit id="search" name="search" type="text" maxlength="<?php _esc(search_max) ?>" value="<?php _esc($search->getSearchText()) ?>" placeholder="Søg på produktnavn, varenummer eller specifikation">
            <p id="search-error" class="small text-(--system-failure) mt-1"><?php _esc($search_error) ?></p>
        </div>
        <section class="flex flex-col gap-4  md:gap-0 md:border-[1.5px] md:border-(--darkened-eggshell) md:rounded-md md:overflow-hidden md:bg-(--light-eggshell) ">

            <div class="hidden md:grid md:grid-cols-[4fr_1fr_1fr_2fr_1fr_1fr_2fr] gap-x-4 px-6 py-4 bg-(--pure-eggshell) border-b-[1.5px] border-(--darkened-eggshell)">
                <p class="small font-semibold">Produkt</p>
                <p class="small font-semibold">Længde</p>
                <p class="small font-semibold">Spænding</p>
                <p class="small font-semibold">Farve</p>
                <p class="small font-semibold">IP</p>
                <p class="small font-semibold">Effekt</p>
                <p class="small font-semibold">Detaljer</p>
            </div>
            <div id="product-list" class="overflow-hidden">
                <?php require ROOT . "/views/components/_product_list.php" ?>
            </div>
        </section>
        <div>
            <?php require_once ROOT . "/views/components/__contact_cta.php" ?>
        </div>

    </section>

</section>
<?php
require_once ROOT . "/views/components/_footer.php";
