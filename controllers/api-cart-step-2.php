<?php
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/_.php";
require_once ROOT . "/config/mail.php";

// Places the order (step 2 -> step 3): saves it in orders and orders_products, and lowers the stock

try {
    // Only logged in users have a cart
    if (!isset($_SESSION["user"])) {
        throw new Exception("Du skal være logget ind for at bruge kurven", 401);
    }

    if (empty($_SESSION["user"]["cart"])) {
        throw new Exception("Din kurv er tom", 400);
    }

    if (!isset($_SESSION["user"]["cart_delivery_method"])) {
        throw new Exception("Vælg venligst en leveringsmetode", 400);
    }
    $delivery_method = $_SESSION["user"]["cart_delivery_method"];

    // Products, quantities and totals from the cart
    require ROOT . "/views/components/__cart-data.php";

    // If a product was deleted after it was put in the cart, it's not in $products
    if (count($products) !== count($_SESSION["user"]["cart"])) {
        throw new Exception("Et produkt i din kurv findes ikke længere. Gå tilbage til kurven og prøv igen", 400);
    }

    if ($delivery_method === "gls") {
        $delivery_price = delivery_gls_price;
    } else {
        $delivery_price = 0;
    }
    $order_total = $cart_total + $delivery_price;

    $order_pk = uuidv4_nodash();

    // Got help from Claude
    // Everything below is saved together, or nothing is saved if something fails
    $_db->beginTransaction();

    // Lower the stock. The WHERE makes sure the stock can't go below 0,
    // so if someone else just bought the last ones, no rows are changed
    foreach ($products as $product) {
        $sql = "UPDATE products
                SET product_storage_amount = product_storage_amount - :quantity
                WHERE product_pk = :product_pk AND product_storage_amount >= :min_quantity
                AND product_status = 1 AND product_deleted_at = 0";
        $stmt = $_db->prepare($sql);
        $stmt->execute([
            ":quantity"     => $product["cart_quantity"],
            ":min_quantity" => $product["cart_quantity"],
            ":product_pk"   => $product["product_pk"],
        ]);

        if ($stmt->rowCount() === 0) {
            throw new Exception("Der er ikke nok af " . $product["product_name"] . " på lager. Ret antallet i kurven", 400);
        }
    }

    $sql = "INSERT INTO orders (
        order_pk, user_fk, company_fk, order_status, order_shipping_method, order_shipping_price,
        order_payment_status, order_total, order_created_at, order_updated_at
    ) VALUES (
        :order_pk, :user_fk, :company_fk, 'pending', :order_shipping_method, :order_shipping_price,
        'unpaid', :order_total, :order_created_at, :order_updated_at
    )";

    $stmt = $_db->prepare($sql);
    $stmt->execute([
        ":order_pk"              => $order_pk,
        ":user_fk"               => $_SESSION["user"]["user_pk"],
        ":company_fk"            => $_SESSION["user"]["company_fk"],
        ":order_shipping_method" => $delivery_method,
        ":order_shipping_price"  => $delivery_price,
        ":order_total"           => $order_total,
        ":order_created_at"      => time(),
        ":order_updated_at"      => time(),
    ]);

    // Got help from Claude. One row per product. The name and price are saved, so the order stays the same if the product changes later
    foreach ($products as $product) {
        $sql = "INSERT INTO orders_products (
            order_products_pk, order_fk, product_fk, order_product_name, order_product_price, order_product_quantity
        ) VALUES (
            :order_products_pk, :order_fk, :product_fk, :order_product_name, :order_product_price, :order_product_quantity
        )";
        $stmt = $_db->prepare($sql);
        $stmt->execute([
            ":order_products_pk"      => uuidv4_nodash(),
            ":order_fk"               => $order_pk,
            ":product_fk"             => $product["product_pk"],
            ":order_product_name"     => $product["product_name"],
            ":order_product_price"    => $product["product_price"],
            ":order_product_quantity" => $product["cart_quantity"],
        ]);
    }

    $_db->commit();
} catch (PDOException $e) {
    if ($_db->inTransaction()) {
        $_db->rollBack();
    }
    error_log("api-cart-step-2: " . $e->getMessage());
    http_response_code(500);
    $message = "Ordren kunne ikke gennemføres, prøv igen";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
} catch (Exception $e) {
    if ($_db->inTransaction()) {
        $_db->rollBack();
    }
    http_response_code($e->getCode() ?: 400);
    $message = $e->getMessage();
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

// Send a confirmation email to the user
try {
    $order_number = strtoupper(substr($order_pk, 0, 6));
    $first_name = $_SESSION["user"]["user_first_name"];

    ob_start();
    require ROOT . "/views/emails/email-order-received.php";
    $html_body = ob_get_clean();
    _send_mail($_SESSION["user"]["user_email"], "Vi har modtaget din ordre #$order_number", $html_body);
} catch (Exception $e) {
    error_log("api-cart-step-2 (mail): " . $e->getMessage());
}

// The order is saved, so the cart is emptied
unset($_SESSION["user"]["cart"], $_SESSION["user"]["cart_delivery_method"]);

http_response_code(200);
?>
<browser mix-update="#cart">
    <?php require ROOT . "/views/components/_cart-step-3.php" ?>
</browser>

<browser mix-function="slide_in">#cart</browser>

<browser mix-update=".header-cart-count">
    <?php require ROOT . "/views/components/__cart-count.php" ?>
</browser>