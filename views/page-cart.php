<?php
// Check if user is logged in
if (!isset($_SESSION["user"])) {
    header("Location: /log-ind");
    exit;
}

$title = "Kurv";
require_once ROOT . "/views/components/_header.php";
?>
<section class="full-bleed py-8 -mt-8">
    <?php $breadcrumb_light = true;
    require_once ROOT . "/views/components/__breadcrumb.php" ?>
    <h1 class="font-bungee text-(--light-eggshell)">Kurv</h1>
</section>

<div id="toast"></div>

<div class="overflow-hidden">
    <div id="cart" class="fade-up">
        <?php require_once ROOT . "/views/components/_cart-step-1.php"; ?>
    </div>
</div>
<!-- <button type="button" class="cta-danger" mix-delete="/api/cart-delete">Tøm kurv</button> -->
<?php require_once ROOT . "/views/components/__faq.php" ?>
<?php
require_once ROOT . "/views/components/_footer.php";
