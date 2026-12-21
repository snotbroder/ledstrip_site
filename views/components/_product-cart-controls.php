<?php

/** @var array $product */

// How many of this product the user has in the cart (0 if none)
$cart_quantity = $_SESSION["user"]["cart"][$product["product_pk"]] ?? 0;

// Got help from Claude
// Max for the quantity input: what is left of the stock or the cart limit, whichever is lowest
$available_amount = (int) $product["product_storage_amount"] - $cart_quantity;
$cart_quantity_max = max(1, min(cart_max_quantity - $cart_quantity, $available_amount));
$can_add = $available_amount > 0 && $cart_quantity < cart_max_quantity;
?>

<div class="flex flex-col gap-4">
    <form id="add-to-cart" class="flex gap-4" mix-post="/api/cart-add-item/<?php _($product["product_pk"]) ?>">
        <div class="btn-group-incremental">
            <button id="btn_decrease" class="btn-decrease" type="button" onclick="change_cart_quantity(-1)" aria-label="Færre">-</button>
            <label for="cart_quantity" class="hidden">Antal</label>
            <input type="number" name="cart_quantity" id="cart_quantity" value="1" min="1" max="<?php _($cart_quantity_max) ?>" onchange="change_cart_quantity(0)">
            <button id="btn_increase" class="btn-increase" type="button" onclick="change_cart_quantity(1)" aria-label="Flere">+</button>
        </div>
        <button <?php if (!$can_add) echo 'disabled'; ?> class="cta-primary w-full <?php if (!$can_add) echo 'opacity-30'; ?>" mix-await='<img class="h-6 mx-auto" src="/static/assets/icons/loading-light.gif" alt="Indlæser">' mix-done="Læg i kurv">Læg i kurv</button>
    </form>

    <?php if ($cart_quantity > 0): ?>
        <div class="flex flex-col gap-4">
            <a href="/kurv" class="cta-secondary w-full text-center">Se kurv</a>
            <p class="xsmall text-(--pure-blackbean)">Du har <?php _($cart_quantity) ?> stk. af dette produkt i kurven</p>
        </div>
    <?php endif; ?>
</div>