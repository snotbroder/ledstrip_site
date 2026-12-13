<?php
require_once ROOT . "/config/_.php";

// Goes from delivery (step 2) to step 3. The delivery method is already saved by api-cart-delivery-method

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
<browser mix-update="#cart">
    <?php require ROOT . "/views/components/_cart-step-3.php" ?>
</browser>
