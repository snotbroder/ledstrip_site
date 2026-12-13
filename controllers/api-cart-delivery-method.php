<?php
require_once ROOT . "/config/_.php";

// Saves the delivery method when the user picks one on step 2, and shows step 2 again with the new total

try {
    // Only logged in users have a cart
    if (!isset($_SESSION["user"])) {
        throw new Exception("Du skal være logget ind for at bruge kurven", 401);
    }

    $delivery_method = $_POST["delivery_method"] ?? "";
    if ($delivery_method !== "pickup" && $delivery_method !== "gls") {
        throw new Exception("Vælg venligst en leveringsmetode", 400);
    }

    $_SESSION["user"]["cart_delivery_method"] = $delivery_method;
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
