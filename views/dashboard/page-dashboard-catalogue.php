<?php
require_once ROOT . "/config/_.php";
_require_employee();
$title = "Katalog";
$active = "katalog";
require_once ROOT . "/views/dashboard/dashboard_components/_header.php";

require_once ROOT . "/controllers/api-get-products.php";

// count sold out and inactive products for the status line under the heading
$sold_out_count = 0;
$inactive_count = 0;
foreach ($products as $product) {
    if ($product["product_storage_amount"] == 0) {
        $sold_out_count++;
    }
    if ($product["product_status"] == 0) {
        $inactive_count++;
    }
}
?>

<section class="flex flex-col gap-6">
    <div class="flex gap-4 justify-between items-center">
        <div class="flex flex-col gap-2">
            <h1 class="font-sora text-(--darkened-blackbean) font-medium">Katalog</h1>
            <p><?php _(count($products) . " produkter · $sold_out_count udsolgt · $inactive_count inaktive"); ?></p>
        </div>
        <a class="cta-primary" href="/dashboard/katalog/opret-produkt">+ Opret produkt</a>
    </div>

    <form id="storage-form" mix-post="/api/update-storage">
        <!-- Save bar, hidden until an amount is changed -->
        <div id="storage-bar" class="hidden sticky top-3 z-10">
            <div class="formparent">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium mb-0.5">Du har ændret lagerantal</p>
                        <p class="small text-(--pure-blackbean)">Gem for at opdatere lageret, eller annuller for at fortryde</p>
                    </div>
                    <div class="flex gap-4">
                        <button type="button" class="cta-secondary" onclick="cancel_storage_changes()">Annuller</button>
                        <button class="cta-primary" mix-await='<img class="h-6 mx-auto" src="/static/assets/icons/loading-light.gif" alt="Indlæser">' mix-done="Gem ændringer">Gem ændringer</button>
                    </div>
                </div>
            </div>
        </div>

        <section class="border border-(--darkened-eggshell) rounded-lg">
            <div class="grid grid-cols-[3fr_2fr_2fr_1fr_1fr_1fr_2.75rem] gap-6 bg-(--pure-eggshell) p-4 rounded-t-lg">
                <p class="text-(--darkened-blackbean) font-medium">Produkt</p>
                <p class="text-(--darkened-blackbean) font-medium">Sku</p>
                <p class="text-(--darkened-blackbean) font-medium">Type</p>
                <p class="text-right text-(--darkened-blackbean) font-medium">Pris</p>
                <p class="text-(--darkened-blackbean) font-medium">Status</p>
                <p class="text-(--darkened-blackbean) font-medium">Antal</p>
            </div>

            <section class="flex flex-col ">
                <?php if ($products) {
                    foreach ($products as $product) {
                        require ROOT . '/views/dashboard/dashboard_components/__product-card.php';
                    }
                } else {
                ?> <p>Ingen produkter i katalog</p>
                <?php
                } ?>
            </section>
        </section>
    </form>

</section>
<script>
    // Got help from Claude
    const storage_form = document.querySelector("#storage-form");
    const storage_bar = document.querySelector("#storage-bar");

    function update_storage_bar() {
        const changed_inputs = storage_form.querySelectorAll(".storage-input[name]");
        storage_bar.classList.toggle("hidden", changed_inputs.length === 0);
    }

    storage_form.addEventListener("input", (e) => {
        if (!e.target.classList.contains("storage-input")) return;

        // Only changed inputs get a name, so only they are sent
        if (e.target.value !== e.target.defaultValue) {
            e.target.name = e.target.dataset.name;
        } else {
            e.target.removeAttribute("name");
        }
        update_storage_bar();
    });

    function cancel_storage_changes() {
        storage_form.reset();
        storage_form.querySelectorAll(".storage-input").forEach((input) => input.removeAttribute("name"));
        update_storage_bar();
    }

    function storage_saved() {
        update_storage_bar();
    }
</script>