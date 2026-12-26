<?php
require ROOT . "/views/components/__cart-data.php";

// The method is saved when step 2 opens (pickup) and every time the user picks another one
$delivery_method = $_SESSION["user"]["cart_delivery_method"] ?? "pickup";

if ($delivery_method === "gls") {
    $delivery_price = delivery_gls_price;
} else {
    $delivery_price = 0;
}

$cart_step = 2;
require ROOT . "/views/components/__cart-progress.php";
?>

<section class="grid lg:grid-cols-2 my-10 gap-10">

    <section class="flex flex-col gap-4">
        <h4 class="font-sora text-(--darkened-blackbean)">Vælg levering</h4>

        <!-- Got help from Claude: has-checked: gives the card a border when the radio inside it is selected.
             mix-change saves the method right away, so the total on the right is updated -->
        <label class="flex items-center gap-4 p-4 bg-(--light-eggshell) border-2 border-(--darkened-eggshell) rounded-md cursor-pointer has-checked:border-(--pure-sea)">
            <input type="radio" name="delivery_method" value="pickup" mix-post="/api/cart-delivery-method" mix-change <?php if ($delivery_method === "pickup") echo "checked"; ?>>
            <div class="flex-1">
                <p class="font-sora font-semibold">Afhent selv på produktionen</p>
                <p class="small text-(--pure-blackbean)"><?php _esc(delivery_pickup_address) ?></p>
            </div>
            <p class="font-semibold">0 kr.</p>
        </label>

        <label class="flex items-center gap-4 p-4 bg-(--light-eggshell) border-2 border-(--darkened-eggshell) rounded-md cursor-pointer has-checked:border-(--pure-sea)">
            <input type="radio" name="delivery_method" value="gls" mix-post="/api/cart-delivery-method" mix-change <?php if ($delivery_method === "gls") echo "checked"; ?>>
            <div class="flex-1">
                <p class="font-sora font-semibold">Levering med GLS</p>
                <p class="small text-(--pure-blackbean)">Leveres til din virksomheds adresse</p>
            </div>
            <p class="font-semibold"><?php _esc(_format_number(delivery_gls_price)) ?> kr.</p>
        </label>

        <!-- Reloading the page shows step 1 again -->
        <a href="/kurv" class="hyperlink mt-4">&larr; Tilbage til kurven</a>


    </section>

    <section>
        <?php require ROOT . "/views/components/__cart-summary.php"; ?>
        <button type="button" mix-post="/api/cart-step-2" class="cta-primary w-full mt-8" mix-await='<img class="h-6 mx-auto" src="/static/assets/icons/loading-light.gif" alt="Indlæser">' mix-done="Bekræft ordre">Bekræft ordre</button>
    </section>
</section>