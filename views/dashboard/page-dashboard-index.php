<?php
require_once ROOT . "/config/_.php";
_require_employee();
$title = "Dashboard";
$active = "index";
require_once ROOT . "/views/dashboard/dashboard_components/_header.php";

require_once ROOT . "/controllers/dashboard/api-get-orders.php";
?>

<section class="flex flex-col gap-6">
    <div class="flex flex-col md:flex-row gap-4 justify-between md:items-center">
        <div class="flex flex-col gap-2">
            <h1 class="font-sora text-(--darkened-blackbean) font-medium">Ordrer</h1>
            <!-- id: updated by api-approve-order and api-revert-order -->
            <div id="order-counts">
                <?php require ROOT . "/views/dashboard/dashboard_components/__order-counts.php" ?>
            </div>
        </div>
        <form id="order-search" class="md:w-md" mix-post="/api/search-orders" mix-delay="300">
            <label for="order_search" class="hidden">Søg på en ordre</label>
            <input class="w-full" id="order_search" name="order_search" type="text" autocomplete="off" maxlength="<?php _(search_max) ?>" oninput="this.form.requestSubmit()" placeholder="Søg på ordrenummer eller virksomhed">
        </form>
    </div>

    <!-- id: both lists are re-rendered by api-approve-order and api-revert-order -->
    <div id="order-lists">
        <?php require ROOT . "/views/dashboard/dashboard_components/__order-lists.php" ?>
    </div>

</section>