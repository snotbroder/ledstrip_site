<?php
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/_.php";

/** @var string $product_pk (from the route /produkt/$type/$product_pk) */

// LEFT JOIN, so products without specs are included
$sql = "SELECT products.*, product_specs.* FROM products
        LEFT JOIN product_specs ON product_specs.product_fk = products.product_pk
        WHERE product_pk = :product_pk AND product_deleted_at = 0";
$stmt = $_db->prepare($sql);
$stmt->execute([":product_pk" => $product_pk]);
$product = $stmt->fetch();

// display error page incase there isnt a product or the product is inactive
if (!$product || $product["product_status"] == 0) {
    http_response_code(404);
    $title = "Siden blev ikke fundet";
    require_once ROOT . "/views/page-error.php";
    exit;
}

$title = $product["product_name"];

// Format the numbers once (16.00 -> 16, 6.70 -> 6,70). Returns "" when the product doesn't have the value
$length  = _format_number($product["product_length"] ?? null);
$voltage = _format_number($product["product_voltage"] ?? null);
$effect = _format_number($product["product_effect"] ?? null);
$kelvin = _format_number($product["product_kelvin"] ?? null);
$ip = _format_number($product["product_ip_class"] ?? null);
$bit = _format_number($product["product_bit"] ?? null);
$price = _format_number($product["product_price"] ?? null);

// Text values: null when the product doesn't have them
$color = $product["product_color"] ?? null;
$sku = $product["product_sku"] ?? null;
$diode_mount = $product["product_diode_mount"] ?? null;
$environment = $product["product_environment"] ?? null;

// The unit is only added when the product has the value
$specs = [
    "Varenummer" => $sku,
    "Længde" => $length ? "$length m" : "",
    "Spænding" => $voltage ? "$voltage V" : "",
    "Effekt" => $effect ? "$effect W" : "",
    "Anvendelsesmiljø" => $environment,
    "Diodetype" => $diode_mount,
    "Farvedybde" => $bit ? "$bit bit" : "",
    "Farvetemperatur" => $kelvin ? "$kelvin K" : "",
    "Farve" => $color,
    "IP-klasse" => $ip ? "IP$ip" : "",
];

// Remove the specs the product doesn't have (empty or null), so they aren't shown
$specs = array_filter($specs);

require_once ROOT . "/views/components/_header.php";
?>
<div id="toast" class="absolute right-10 top-10"></div>
<section class="grid grid-cols-1 gap-6 md:grid-cols-2">
    <section>
        <div class="grid grid-cols-2 grid-rows-3 gap-4 border border-(--darkened-eggshell) rounded-md">
            <img class="col-span-2 row-span-2 w-full h-76 object-cover rounded-sm" src="<?php _($product["product_img_path_1"]) ?>" alt="<?php _($product["product_name"]) ?>">
            <img class="w-full h-36 object-cover rounded-sm" src="<?php _($product["product_img_path_1"]) ?>" alt="<?php _($product["product_name"]) ?>">
            <img class="w-full h-36 object-cover rounded-sm" src="<?php _($product["product_img_path_1"]) ?>" alt="<?php _($product["product_name"]) ?>">
        </div>
        <p class="small mt-2"><?php _($product["product_img_desc"] . " (\u{00A9}Ledstrip.dk)" ?? "(\u{00A9}Ledstrip.dk)") ?></p>
    </section>
    <section class="self-start flex flex-col gap-2 bg-(--light-eggshell) border border-(--darkened-eggshell) rounded-md">
        <div class="bg-(--darkened-sea) rounded-t-md p-5">
            <p class="text-(--light-eggshell) uppercase small mb-2"><?php _(_format_product_type($product["product_type"])) ?> / VARENR. <?php _($product["product_sku"]) ?></p>
            <h1 class="font-bungee text-(--light-eggshell) "><?php _($product["product_name"]) ?></h1>
        </div>
        <div class="flex flex-col gap-2 md:gap-4 lg:gap-6 px-5 pb-5 pt-5">
            <?php if (_is_employee()): ?>
                <a class="cta-secondary flex items-center gap-2 w-full" href="/dashboard/katalog/rediger-produkt/<?php _($product['product_pk']) ?>">
                    <img class="w-5 h-5" src="/static/assets/icons/pencil-darkened-blackbean.svg" alt="">
                    Rediger produkt i dashboardet
                </a>
            <?php endif ?>
            <p class="text-(--pure-blackbean)"><?php _($product["product_description"]) ?></p>

            <!-- Only LED-strips have specs like voltage and kelvin -->
            <?php if ($product["product_type"] === "ledstrip"): ?>
                <div class="flex gap-2">
                    <div class="bg-(--pure-eggshell) rounded-md p-3">
                        <p class="font-semibold text-lg"><?php _($voltage) ?> V</p>
                        <p class="small text-(--pure-blackbean)">Spænding</p>
                    </div>
                    <div class="bg-(--pure-eggshell) rounded-md p-3">
                        <p class="font-semibold text-lg"><?php _($kelvin) ?> K</p>
                        <p class="small text-(--pure-blackbean)">Farve</p>
                    </div>
                    <div class="bg-(--pure-eggshell) rounded-md p-3">
                        <p class="font-semibold text-lg">IP<?php _($ip) ?></p>
                        <p class="small text-(--pure-blackbean)">IP-klasse</p>
                    </div>
                </div>
            <?php endif ?>

            <?php if (isset($_SESSION["user"])): ?>
                <div class="flex flex-col gap-6">
                    <div class="flex justify-between gap-2">
                        <div>
                            <p class="text-3xl font-medium"><?php _($price) ?> kr.</p>
                            <p class="xsmall text-(--pure-blackbean)">Pris pr. artikel &middot; eksl. moms</p>
                        </div>
                        <div class="place-content-end">
                            <?php
                            if ($product["product_storage_amount"] == 0) {
                                $stock_tag = "tag-danger";
                            } elseif ($product["product_storage_amount"] <= 7) {
                                $stock_tag = "tag-warning";
                            } else {
                                $stock_tag = "tag-success";
                            }
                            ?>
                            <p class="small self-end <?php _($stock_tag) ?>">
                                <?php _($product["product_storage_amount"]) ?> på lager
                            </p>
                        </div>
                    </div>

                    <div id="product-cart-controls">
                        <?php require ROOT . "/views/components/_product-cart-controls.php" ?>
                    </div>


                </div>

            <?php else: ?>
                <a href="/log-ind" class="hyperlink text-2xl! my-4">Log ind for at se pris og kurv &rarr;</a>
            <?php endif ?>
        </div>
    </section>
    <section class="bg-(--light-eggshell) border border-(--darkened-eggshell) rounded-md md:col-span-2">
        <div class="bg-(--darkened-blackbean) rounded-t-md p-5">
            <h4 class="font-bungee text-(--light-eggshell)">Tekniske specifikationer</h4>
        </div>
        <ul class="p-5 md:grid md:grid-cols-2 md:gap-x-4">
            <?php foreach ($specs as $label => $value): ?>
                <li class="flex justify-between gap-4 px-4 py-3 rounded-md max-md:odd:bg-(--darkened-eggshell) md:nth-[4n+1]:bg-(--darkened-eggshell) md:nth-[4n+2]:bg-(--darkened-eggshell)">
                    <span class="text-(--pure-blackbean) font-sora"><?php _($label) ?></span>
                    <span class="font-medium text-right font-sora"><?php _($value) ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
    <section class="md:col-span-2">

        <?php require_once ROOT . "/views/components/__contact_cta.php" ?>
    </section>
</section>

<script>
    // Got help from Claude
    // + and - buttons for the quantity
    function change_cart_quantity(step) {
        const input = document.querySelector("#cart_quantity");
        const min = Number(input.min);
        const max = Number(input.max);
        const value = (parseInt(input.value) || min) + step;

        input.value = Math.min(max, Math.max(min, value));
    }
</script>
<?php
require_once ROOT . "/views/components/_footer.php";
