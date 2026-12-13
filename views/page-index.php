<?php
$title = "Hjem";
$active = "index";
require_once ROOT . "/views/components/_header.php";
require_once ROOT . "/config/db.php";
require_once ROOT . "/models/ProductSearch.php";

// Search comes from the query string
$search = new ProductSearch($_db);
$search->setType($_GET["type"] ?? "");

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
    <h1 class="font-bungee text-(--light-eggshell)">Vores katalog</h1>
    <p class="text-(--light-eggshell) mt-4">Find produkter efter spænding, IP-klasse, lysfarve og længde. Se også specifikationer om vores controllere.</p>
</section>

<form id="product-search" mix-post="/api/search-products" mix-delay="300" class="flex flex-wrap gap-4 lg:gap-6 my-8 lg:my-6">
    <?php foreach ($type_options as $value => $label): ?>
        <div class="type-button">
            <input name="type" id="type-<?php _($value ?: "all") ?>" type="radio" value="<?php _($value) ?>"
                <?php if ($value === $search->getType()) echo "checked"; ?>
                onchange="this.form.requestSubmit()">
            <label for="type-<?php _($value ?: "all") ?>"><?php _($label) ?></label>
        </div>
    <?php endforeach; ?>
</form>
<script>
    // Got help from Claude
    document.querySelector("#product-search").addEventListener("submit", (event) => {
        const params = new URLSearchParams();
        for (const [key, value] of new FormData(event.target)) {
            // Clean the URL to show all products
            if (value.trim() !== "") {
                params.set(key, value.trim());
            }
        }
        const query = params.toString();
        history.replaceState(null, "", query ? "?" + query : location.pathname);
    });
</script>
<section class="grid gap-4 grid-cols-1 lg:grid-cols-4">
    <section class="border border-b-[1.5px] border-(--darkened-eggshell) rounded-md">
        <div class="bg-(--darkened-blackbean) p-6 rounded-t-md">
            <h5 class="font-bungee text-(--pure-eggshell)">Filter</h5>
            <p class="small text-(--pure-eggshell) mt-1">Ingen filtre valgt</p>
        </div>
        <p>Text</p>
    </section>

    <section class="lg:col-start-2 lg:col-end-5 flex flex-col gap-4">
        <div class="flex justify-between items-center">
            <h2 class="font-bungee text-(--darkened-blackbean)">Alle produkter</h2>
            <p id="product-count" class=" text-(--pure-blackbean)"><?php _(count($products)) ?> produkter</p>
        </div>
        <div class="my-4">
            <label class="hidden" for="search">Search</label>
            <input form="product-search" class="search-input" oninput="this.form.requestSubmit()" id="search" name="search" type="text" maxlength="<?php _(search_max) ?>" value="<?php _($search->getSearchText()) ?>" placeholder="Søg på produktnavn, varenummer eller specifikation">
            <p id="search-error" class="small text-(--system-failure) mt-1"><?php _($search_error) ?></p>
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
            <div id="product-list">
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
