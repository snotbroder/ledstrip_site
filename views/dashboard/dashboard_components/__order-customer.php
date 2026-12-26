<?php

/** @var array $order (from api-get-orders.php) */
?>

<!-- rows are auto height, so the label row is only as tall as its text -->
<div class="grid grid-cols-2 gap-x-6 gap-y-1">
    <p class="small text-(--pure-blackbean)">Kunde</p>
    <p class="small text-(--pure-blackbean)">Ansvarlig</p>

    <p class="text-lg font-medium row-start-2"><?php _esc($order["company_name"]) ?></p>
    <!-- who placed the order and how to reach them -->
    <div class="flex flex-col gap-1 row-start-2 col-start-2">
        <!-- user is removed from the database -->
        <?php if ($order["user_name"] === null) { ?>
            <p class="text-(--light-blackbean)">Brugeren findes ikke længere</p>
        <?php } else { ?>
            <p class="font-medium"><?php _esc($order["user_name"]) ?></p>
            <p>+<?php _esc($order["user_phone_prefix"]) ?> <?php _esc($order["user_phone"]) ?></p>
            <a class="hyperlink w-fit" href="mailto:<?php _esc($order["user_email"]) ?>"><?php _esc($order["user_email"]) ?></a>
        <?php } ?>
    </div>
</div>
