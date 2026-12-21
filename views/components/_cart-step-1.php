<?php
require ROOT . "/views/components/__cart-data.php";
?>
<?php if (empty($products)): ?>
    <section class="flex flex-col items-center mt-8 mb-[50%] gap-4 ">

        <p>Din kurv er tom.</p>
        <a href="/" class="cta-primary">Find produkter &rarr;</a>
    </section>
<?php else: ?>
    <?php
    $cart_step = 1;
    require ROOT . "/views/components/__cart-progress.php";
    ?>
    <section class="grid lg:grid-cols-2 my-10 gap-10">

        <section class="flex flex-col gap-4">

            <?php foreach ($products as $product) {
                require ROOT . "/views/components/__cart_item.php";
            } ?>


        </section>
        <section>
            <?php
            // Delivery is picked on the next step
            $delivery_price = null;
            require ROOT . "/views/components/__cart-summary.php";
            ?>
            <button type="button" mix-post="/api/cart-step-1" class="cta-primary w-full mt-8" mix-await='<img class="h-6 mx-auto" src="/static/assets/icons/loading-light.gif" alt="Indlæser">' mix-done="Gå til levering">Gå til levering</button>
        </section>
    </section>
<?php endif; ?>
