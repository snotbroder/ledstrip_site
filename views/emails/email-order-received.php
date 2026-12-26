<?php

/** @var string $first_name **/
/** @var string $order_number **/
/** @var array $products **/
/** @var string $delivery_method **/
/** @var float $delivery_price **/
/** @var float $order_total **/ ?>

<div style="font-family: sans-serif; max-width: 500px;">
    <h1 style="font-size: 22px;">Tak for din ordre #<?php _esc($order_number) ?></h1>
    <p style="font-size: 16px;">Hej <?php _esc($first_name) ?>,</p>
    <p style="font-size: 16px;">Vi har modtaget din ordre og går i gang med at gøre den klar. Du får en e-mail, når den er behandlet.</p>

    <?php foreach ($products as $product) { ?>
        <p style="font-size: 16px;"><?php _esc($product["cart_quantity"]) ?> &times; <?php _esc($product["product_name"]) ?>: <?php _esc(_format_number($product["cart_line_total"])) ?> kr.</p>
    <?php } ?>
    <p style="font-size: 16px;">Levering: <?php _esc(_format_number($delivery_price)) ?> kr.</p>
    <p style="font-size: 16px;">Total: <strong><?php _esc(_format_number($order_total)) ?> kr.</strong> ekskl. moms</p>

    <?php if ($delivery_method === "gls") { ?>
        <p style="font-size: 16px;">Din ordre bliver sendt med GLS til din virksomheds adresse.</p>
    <?php } else { ?>
        <p style="font-size: 16px;">Når ordren er klar, kan du hente den på <?php _esc(delivery_pickup_address) ?>.</p>
    <?php } ?>
    <p style="font-size: 14px; color: #777;">Har du spørgsmål til din ordre, er du velkommen til at skrive til invoice@ledstrip.dk</p>
</div>
