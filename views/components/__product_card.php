<?php
require_once ROOT . "/config/_.php";
/** @var array $product */

// Format the numbers once (16.00 -> 16, 6.70 -> 6,7). Returns "" when the product doesn't have the value
$length  = _format_number($product["product_length"] ?? null);
$voltage = _format_number($product["product_voltage"] ?? null);
$effect = _format_number($product["product_effect"] ?? null);
$kelvin = _format_number($product["product_kelvin"] ?? null);
$ip = _format_number($product["product_ip_class"] ?? null);
$bit = _format_number($product["product_bit"] ?? null);

// Text values: null when the product doesn't have them
$color = $product["product_color"] ?? null;
$sku = $product["product_sku"] ?? null;
$diode_mount = $product["product_diode_mount"] ?? null;

// Adding the · 
$subtitle = implode(" \u{00B7} ",array_filter([$sku, $diode_mount, $bit ? "$bit bit" : null]));
?>

<a href="/produkt/<?php _esc($product["product_type"]) ?>/<?php _esc($product["product_pk"]) ?>" class="group block md:border-b md:border-(--darkened-eggshell) md:last:border-b-0">
    <article class="flex flex-col gap-6 p-4 bg-(--light-eggshell) transition-colors group-hover:bg-(--pure-eggshell) border-[1.5px] border-(--darkened-eggshell) rounded-md md:grid md:grid-cols-[4fr_1fr_1fr_2fr_1fr_1fr_2fr] md:items-center md:gap-x-4 md:border-0 md:rounded-none">

        <div class="flex items-center gap-4 md:col-start-1 md:row-start-1">
            <img class="w-24 h-18 shrink-0 rounded-sm object-cover" src="<?php _esc($product["product_img_path_1"]) ?>" alt="<?php _esc($product["product_name"]) ?>">
            <div class="flex flex-col gap-1">
                <p class="xsmall text-(--darkened-sea)"><?php _esc(_format_product_type($product["product_type"])) ?></p>
                <p class="font-sora font-semibold"><?php _esc($product["product_name"]) ?></p>
                <p class="small text-(--pure-blackbean)"><?php _esc($subtitle) ?></p>
            </div>
        </div>
        <div class="grid grid-cols-3 gap-4 md:contents">
            <?php if ($length): ?>
                <div class="md:col-start-2 md:row-start-1">
                    <p class="small text-(--pure-blackbean) md:hidden">Længde</p>
                    <p><?php _esc($length) ?> m</p>
                </div>
            <?php endif; ?>
            <?php if ($voltage): ?>
                <div class="md:col-start-3 md:row-start-1">
                    <p class="small text-(--pure-blackbean) md:hidden">Spænding</p>
                    <p><?php _esc($voltage) ?> V</p>
                </div>
            <?php endif; ?>
            <?php if ($effect): ?>
                <div class="md:col-start-6 md:row-start-1">
                    <p class="small text-(--pure-blackbean) md:hidden">Effekt</p>
                    <p><?php _esc($effect) ?> W</p>
                </div>
            <?php endif; ?>
            <?php if ($kelvin || $color): ?>
                <div class="md:col-start-4 md:row-start-1">
                    <p class="small text-(--pure-blackbean) md:hidden">Farve</p>
                    <?php if ($kelvin): ?>
                        <p class="font-semibold"><?php _esc($kelvin) ?> K</p>
                    <?php endif; ?>
                    <?php if ($color): ?>
                        <p class="mt-1"><?php _esc($color) ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <?php if ($ip): ?>
                <div class="md:col-start-5 md:row-start-1">
                    <p class="small text-(--pure-blackbean) md:hidden">IP-klasse</p>
                    <p>IP<?php _esc($ip) ?></p>
                </div>
            <?php endif; ?>
        </div>


        <span class="hyperlink self-start md:self-center md:col-start-7 md:row-start-1">Se produkt <span class="inline-block transition-transform group-hover:translate-x-1">&rarr;</span></span>
    </article>
</a>