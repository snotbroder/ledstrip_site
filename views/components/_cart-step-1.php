<?php
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/_.php";

// Got help from Claude
// Get the products in the cart from the database

$cart = $_SESSION["user"]["cart"] ?? [];
$products = [];
$cart_total = 0;
$cart_quantity = 0;

if (!empty($cart)) {
    // One ? for each product in the cart
    $placeholders = implode(", ", array_fill(0, count($cart), "?"));

    $sql = "SELECT * FROM products
            WHERE product_pk IN ($placeholders) AND product_deleted_at = 0
            ORDER BY product_name";
    $stmt = $_db->prepare($sql);
    $stmt->execute(array_keys($cart));
    $products = $stmt->fetchAll();

    // Add quantity and line total to each product
    foreach ($products as &$product) {
        $product["cart_quantity"] = $cart[$product["product_pk"]];
        $product["cart_line_total"] = $product["product_price"] * $product["cart_quantity"];
        $cart_total += $product["cart_line_total"];
        $cart_quantity += $product["cart_quantity"];
    }
    unset($product);
}
?>
<?php if (empty($products)): ?>
    <section class="flex flex-col items-center mt-8 mb-[50%] gap-4 ">

        <p>Din kurv er tom.</p>
        <a href="/" class="cta-primary">Find produkter &rarr;</a>
    </section>
<?php else: ?>
    <section class="grid lg:grid-cols-2 my-10 gap-10">

        <section class="flex flex-col gap-4">

            <?php foreach ($products as $product) {
                require ROOT . "/views/components/__cart_item.php";
            } ?>


        </section>
        <section>
            <h4 class="font-sora text-(--darkened-blackbean) mb-4">Pris i alt</h4>
            <div class="flex justify-between items-center p-4 border-t-2 border-(--darkened-eggshell)">
                <p>Tilføj rabatkode</p>
                <form action="">
                    <label for="discount" class="hidden">Rabatkode</label>
                    <input name="discount" id="discount" type="text">

                </form>
            </div>
            <div class="flex justify-between items-center p-4">
                <p><?php _(_format_number($cart_quantity)) ?> <?php _($cart_quantity === 1 ? "vare" : "varer") ?></p>
                <p class=""><?php _(_format_number($cart_total)) ?> kr.</p>
            </div>
            <div class="flex justify-between items-center p-4 border-t-2 border-(--darkened-eggshell)">

                <p class="font-sora font-semibold">Total</p>
                <div class="text-right">
                    <p class="text-2xl font-medium"><?php _(_format_number($cart_total)) ?> kr.</p>
                    <p class="xsmall text-(--pure-blackbean)">eksl. moms</p>
                </div>
            </div>
            <button mix-post="/" class="cta-primary w-full mt-8">Gå til kassen</button>
        </section>
    </section>
<?php endif; ?>