<?php

/** @var string $order_pk */
/** @var array $products */
/** @var string $delivery_method */
/** @var float $delivery_price */
/** @var float $order_total */

// Only show the first 6 characters of the order_pk, so it's easier to read
$order_number = strtoupper(substr($order_pk, 0, 6));

$cart_step = 3;
require ROOT . "/views/components/__cart-progress.php";
?>

<section class="grid lg:grid-cols-2 my-10 gap-10">

    <section class="flex flex-col gap-4">
        <h2 class="font-sora text-(--darkened-blackbean)">Tak for din ordre!</h2>
        <p>Vi har modtaget din ordre og går i gang med at gøre den klar.</p>
        <p>Ordrenummer: <span class="font-semibold">#<?php _esc($order_number) ?></span></p>

        <?php if ($delivery_method === "gls"): ?>
            <p>Din ordre bliver sendt med GLS til din virksomheds adresse.</p>
        <?php else: ?>
            <p>Du kan hente din ordre på <?php _esc(delivery_pickup_address) ?>.</p>
        <?php endif; ?>

        <p>Du modtager en faktura, når ordren er klar.</p>

        <a href="/" class="cta-primary w-fit mt-4">Tilbage til kataloget</a>
    </section>

    <section>
        <h4 class="font-sora text-(--darkened-blackbean) mb-4">Din ordre</h4>
        <div class="flex flex-col gap-3 p-4 border-t-2 border-(--darkened-eggshell)">
            <?php foreach ($products as $product): ?>
                <div class="flex justify-between items-center gap-4">
                    <p><?php _esc($product["cart_quantity"]) ?> &times; <?php _esc($product["product_name"]) ?></p>
                    <p><?php _esc(_format_number($product["cart_line_total"])) ?> kr.</p>
                </div>
            <?php endforeach; ?>
            <div class="flex justify-between items-center">
                <p>Levering</p>
                <p><?php _esc(_format_number($delivery_price)) ?> kr.</p>
            </div>
        </div>
        <div class="flex justify-between items-center p-4 border-t-2 border-(--darkened-eggshell)">
            <p class="font-sora font-semibold">Total</p>
            <div class="text-right">
                <p class="text-2xl font-medium"><?php _esc(_format_number($order_total)) ?> kr.</p>
                <p class="xsmall text-(--pure-blackbean)">eksl. moms</p>
            </div>
        </div>
    </section>
</section>