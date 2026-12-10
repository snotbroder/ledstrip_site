<?php
require_once ROOT . "/config/_.php";
_require_admin();
$title = "Dashboard";
$active = "brugere";
require_once ROOT . "/views/dashboard/dashboard_components/_header.php";

require_once ROOT . "/controllers/dashboard/api-get-users.php";
?>

<section>
    <div>
        <h1 class="font-sora text-(--darkened-blackbean) font-medium">Brugere</h1>
        <p>Administrer brugere eller godkend nye</p>
    </div>
    <section class="border border-(--darkened-eggshell) rounded-lg">
        <div class="grid grid-cols-6 gap-8 bg-(--pure-eggshell) p-4 rounded-t-lg">
            <p class="text-(--darkened-blackbean) font-medium">Fuldt navn</p>
            <p class="text-(--darkened-blackbean) font-medium">Sku</p>
            <p class="text-(--darkened-blackbean) font-medium">Type</p>
            <p class="text-right text-(--darkened-blackbean) font-medium">Pris</p>
            <p class="text-(--darkened-blackbean) font-medium">Status</p>
            <p class="text-(--darkened-blackbean) font-medium">Antal</p>
        </div>

        <section class="flex flex-col ">
            <?php if ($users) {
                foreach ($users as $user) {
                    _("Hello");
                    // require ROOT . '/views/dashboard/dashboard_components/__product-card.php';
                }
            } else {
            ?> <p>Ingen brugere i systemet</p>
            <?php
            } ?>
        </section>
    </section>

</section>