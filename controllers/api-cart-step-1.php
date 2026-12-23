<?php
require_once ROOT . "/config/_.php";

// Goes from the cart (step 1) to delivery (step 2)

try {
    // Only logged in users have a cart
    if (!isset($_SESSION["user"])) {
        throw new Exception("Du skal være logget ind for at bruge kurven", 401);
    }

    if (empty($_SESSION["user"]["cart"])) {
        throw new Exception("Din kurv er tom", 400);
    }

    // Pickup is selected until the user picks something else
    if (!isset($_SESSION["user"]["cart_delivery_method"])) {
        $_SESSION["user"]["cart_delivery_method"] = "pickup";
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
    <?php require ROOT . "/views/components/_cart-step-2.php" ?>
</browser>

<browser mix-function="animate_step">#cart</browser>
