<?php
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/_.php";

/** @var string $product_pk (from the route) */
/** @var string $direction (from the route, "increase" or "decrease") */

try {
    // Only logged in users have a cart
    if (!isset($_SESSION["user"])) {
        throw new Exception("Du skal være logget ind for at bruge kurven", 401);
    }

    if (!isset($_SESSION["user"]["cart"][$product_pk])) {
        throw new Exception("Produktet er ikke i din kurv", 404);
    }

    $current_quantity = $_SESSION["user"]["cart"][$product_pk];

    if ($direction === "increase") {
        $new_quantity = $current_quantity + 1;
    } elseif ($direction === "decrease") {
        $new_quantity = $current_quantity - 1;
    } else {
        throw new Exception("Ugyldig handling", 400);
    }

    // The quantity can't go below 1, the product is removed in the cart instead
    if ($new_quantity < 1) {
        throw new Exception("Antallet skal være mindst 1. Fjern produktet i kurven i stedet", 400);
    }

    if ($new_quantity > cart_max_quantity) {
        throw new Exception("Du kan højst have " . cart_max_quantity . " stk. af samme produkt i kurven. Kontakt os for specialbestillinger.", 400);
    }

    // Check if there is enough in storage
    $sql = "SELECT product_pk, product_storage_amount FROM products
            WHERE product_pk = :product_pk AND product_status = 1 AND product_deleted_at = 0";
    $stmt = $_db->prepare($sql);
    $stmt->execute([":product_pk" => $product_pk]);
    $product = $stmt->fetch();

    if (!$product) {
        throw new Exception("Produktet findes ikke eller kan ikke købes", 404);
    }

    $storage_amount = (int) $product["product_storage_amount"];
    if ($new_quantity > $storage_amount) {
        throw new Exception("Der er kun $storage_amount stk. på lager", 400);
    }

    $_SESSION["user"]["cart"][$product_pk] = $new_quantity;
} catch (PDOException $e) {
    error_log("api-cart-update-item: " . $e->getMessage());
    http_response_code(500);
    $message = "Antallet kunne ikke ændres, prøv igen";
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
?>
<browser mix-update=".header-cart-count">
    <?php require ROOT . "/views/components/__cart-count.php" ?>
</browser>

<!-- Update the quantity buttons on the product page -->
<!-- This must come before the cart, because _cart-step-1.php overwrites $product -->
<browser mix-update="#product-cart-controls">
    <?php require ROOT . "/views/components/_product-cart-controls.php" ?>
</browser>

<browser mix-update="#product-stock">
    <?php require ROOT . "/views/components/__product-stock.php" ?>
</browser>

<!-- Show the cart again, so the quantity and the totals are updated -->
<browser mix-update="#cart">
    <?php require ROOT . "/views/components/_cart-step-1.php" ?>
</browser>
