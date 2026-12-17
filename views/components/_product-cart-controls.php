<?php

/** @var array $product */

// How many of this product the user has in the cart (0 if none)
$cart_quantity = $_SESSION["user"]["cart"][$product["product_pk"]] ?? 0;

// Got help from Claude
// Max for the quantity input: the stock or the cart limit, whichever is lowest
$cart_quantity_max = max(1, min(cart_max_quantity, (int) $product["product_storage_amount"]));
?>

<?php if ($cart_quantity > 0): ?>
    <!-- The product is in the cart: the buttons change the quantity in the cart right away -->
    <div class="flex flex-col gap-2">
        <div class="flex gap-4 items-center">
            <?php
            $item_pk = $product["product_pk"];
            $item_quantity = $cart_quantity;
            require ROOT . "/views/components/__cart-quantity-buttons.php";
            ?>
            <a href="/kurv" class="cta-primary w-full text-center">Gå til kurv</a>
        </div>
        <p class="xsmall text-(--pure-blackbean)">Du har <?php _($cart_quantity) ?> stk. i kurven</p>
    </div>
<?php else: ?>
    <!-- The product is not in the cart yet -->
    <form id="add-to-cart" class="flex gap-4" mix-post="/api/cart-add-item/<?php _($product["product_pk"]) ?>">
        <div class="btn-group-incremental">
            <button id="btn_decrease" class="btn-decrease" type="button" onclick="change_cart_quantity(-1)" aria-label="Færre">-</button>
            <label for="cart_quantity" class="hidden">Antal</label>
            <input type="number" name="cart_quantity" id="cart_quantity" value="1" min="1" max="<?php _($cart_quantity_max) ?>" onchange="change_cart_quantity(0)">
            <button id="btn_increase" class="btn-increase" type="button" onclick="change_cart_quantity(1)" aria-label="Flere">+</button>
        </div>
        <button <?php if ($product["product_storage_amount"] == 0) echo 'disabled'; ?> class="cta-primary w-full <?php if ($product["product_storage_amount"] == 0) echo 'opacity-30'; ?>">Læg i kurv</button>
    </form>
<?php endif; ?>