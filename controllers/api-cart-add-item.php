<?php
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/_.php";

/** @var string $product_pk (from the route) */


try {
    // Only logged in users have a cart
    if (!isset($_SESSION["user"])) {
        throw new Exception("Du skal være logget ind for at bruge kurven", 401);
    }

    $quantity = (int) _validate_digits("cart_quantity", "Antal", 1, 2);
    if ($quantity < 1) {
        throw new Exception("Antal skal være mindst 1", 400);
    }

    // Only active products that aren't deleted can be added
    $sql = "SELECT product_pk, product_name, product_storage_amount FROM products
            WHERE product_pk = :product_pk AND product_status = 1 AND product_deleted_at = 0";
    $stmt = $_db->prepare($sql);
    $stmt->execute([":product_pk" => $product_pk]);
    $product = $stmt->fetch();

    if (!$product) {
        throw new Exception("Produktet findes ikke eller kan ikke købes", 404);
    }

    // Create the cart if the user doesn't have one
    if (!isset($_SESSION["user"]["cart"])) {
        $_SESSION["user"]["cart"] = [];
    }

    // If the product is already in the cart, add to the quantity
    $current_quantity = $_SESSION["user"]["cart"][$product_pk] ?? 0;
    $new_quantity = $current_quantity + $quantity;

    if ($new_quantity > cart_max_quantity) {
        throw new Exception("Du kan højst have " . cart_max_quantity . " stk. af samme produkt i kurven. Kontakt os for specialbestillinger.", 400);
    }

    // Check if there is enough in storage
    $storage_amount = (int) $product["product_storage_amount"];
    if ($storage_amount === 0) {
        throw new Exception("Produktet er udsolgt", 400);
    }
    if ($new_quantity > $storage_amount) {
        if ($current_quantity > 0) {
            throw new Exception("Der er kun $storage_amount stk. på lager, og du har allerede $current_quantity stk. i kurven", 400);
        }
        throw new Exception("Der er kun $storage_amount stk. på lager", 400);
    }

    $_SESSION["user"]["cart"][$product_pk] = $new_quantity;
} catch (PDOException $e) {
    error_log("api-cart-add-item: " . $e->getMessage());
    http_response_code(500);
    $message = "Produktet kunne ikke lægges i kurven, prøv igen";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
} catch (Exception $e) {
    http_response_code($e->getCode() ?: 400);
    $message = $e->getMessage();
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

http_response_code(200);
$message = "$quantity stk. " . $product["product_name"] . " er lagt i kurven";
?>
<browser mix-update=".header-cart-count">
    <?php require ROOT . "/views/components/__cart-count.php" ?>
</browser>

<browser mix-function="animate_cart_count"></browser>

<!-- Resets the quantity to 1 and shows "Se kurv" -->
<browser mix-update="#product-cart-controls">
    <?php require ROOT . "/views/components/_product-cart-controls.php" ?>
</browser>

<browser mix-update="#product-stock">
    <?php require ROOT . "/views/components/__product-stock.php" ?>
</browser>

<browser mix-update="#toast">
    <?php require_once ROOT . "/views/components/__toast_success.php" ?>
</browser>