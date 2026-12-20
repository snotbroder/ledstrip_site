<?php
require_once ROOT . "/config/_.php";

// Empties the users cart. The stock is not changed, it is only lowered at checkout

try {
    // Only logged in users have a cart
    if (!isset($_SESSION["user"])) {
        throw new Exception("Du skal være logget ind for at bruge kurven", 401);
    }

    if (empty($_SESSION["user"]["cart"])) {
        throw new Exception("Din kurv er allerede tom", 400);
    }

    unset($_SESSION["user"]["cart"]);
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
$message = "Din kurv er tømt";
?>
<browser mix-update=".header-cart-count">
    <?php require ROOT . "/views/components/__cart-count.php" ?>
</browser>

<browser mix-update="#toast">
    <?php require_once ROOT . "/views/components/__toast_success.php" ?>
</browser>