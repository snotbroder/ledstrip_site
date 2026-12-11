<?php
// Check if user is logged in
if (!isset($_SESSION["user"])) {
    header("Location: /log-ind");
    exit;
}

$title = "Kurv";
require_once ROOT . "/views/components/_header.php";
?>
<h1>Kurv</h1>

<?php require_once ROOT . "/views/components/_cart-step-1.php"; ?>
<button type="button" class="cta-danger" mix-delete="/api/cart-delete">Tøm kurv</button>
<?php
require_once ROOT . "/views/components/_footer.php";
