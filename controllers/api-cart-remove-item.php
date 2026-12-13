<?php
require_once ROOT . "/config/_.php";

/** @var string $product_pk (from the route) */

// Removes one product from the users cart. The stock is not changed, it is only lowered at checkout

try {
    // Only logged in users have a cart
    if (!isset($_SESSION["user"])) {
        throw new Exception("Du skal være logget ind for at bruge kurven", 401);
    }

    if (!isset($_SESSION["user"]["cart"][$product_pk])) {
        throw new Exception("Produktet er ikke i din kurv", 404);
    }

    unset($_SESSION["user"]["cart"][$product_pk]);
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
$message = "Produktet er fjernet fra kurven";
?>
<browser mix-update="#header-cart-count">
    <?php require ROOT . "/views/components/__cart-count.php" ?>
</browser>

<!-- Show the cart again, so the list and the total are updated -->
<browser mix-update="#cart">
    <?php require ROOT . "/views/components/_cart-step-1.php" ?>
</browser>

<browser mix-update="#toast">
    <?php require_once ROOT . "/views/components/__toast_success.php" ?>
</browser>