<?php

/** @var array $pending_orders (from api-get-orders.php) */
/** @var array $processed_orders (from api-get-orders.php) */
/** @var int $pending_count (from api-get-orders.php) */
/** @var string $order_search_text (from api-get-orders.php, "" when not searching) */
?>

<section class="flex flex-col gap-4 md:grid md:grid-cols-[1fr_1fr_1fr_2fr] md:gap-8">

    <section class="col-start-1 col-end-4">
        <div class="flex gap-4 justify-between">
            <p class="font-sora text-2xl font-medium mb-4">Afventer behandling</p>
            <?php require ROOT . "/views/dashboard/dashboard_components/__order-pending-tag.php" ?>
        </div>
        <div class="flex flex-col gap-2">
            <?php foreach ($pending_orders as $order):
                require ROOT . "/views/dashboard/dashboard_components/__order-card-pending.php";
            endforeach ?>
            <?php if (!$pending_orders) { ?>
                <p class="text-(--pure-blackbean)"><?php _esc($order_search_text !== "" ? "Ingen ubehandlede ordrer matcher søgningen" : "Ingen ordrer afventer behandling") ?></p>
            <?php } ?>
        </div>
    </section>
    <section class="col-start-4 col-end-5 ">
        <p class="font-sora text-2xl font-medium mb-4">Senest behandlet</p>
        <div class="flex flex-col gap-2">
            <?php foreach ($processed_orders as $order):
                require ROOT . "/views/dashboard/dashboard_components/__order-card-processed.php";
            endforeach ?>
            <?php if (!$processed_orders) { ?>
                <p class="text-(--pure-blackbean)"><?php _esc($order_search_text !== "" ? "Ingen behandlede ordrer matcher søgningen" : "Ingen behandlede ordrer endnu") ?></p>
            <?php } ?>
        </div>
    </section>

</section>