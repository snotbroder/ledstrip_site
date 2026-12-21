<?php
$title = "Log ind";
require_once ROOT . "/views/components/_header.php";

?>

<?php require_once ROOT . "/views/components/__breadcrumb.php" ?>
<section class="fade-up overflow-hidden bg-(--light-eggshell) rounded-md border border-(--darkened-eggshell)">
    <div class="bg-(--darkened-sea) rounded-t-sm px-8 py-6">
        <p class="text-(--light-eggshell)">Log ind for at se priser og ordrer</p>
        <h1 class="font-bungee text-(--light-eggshell)">Log ind</h1>
    </div>
    <div id="login-account">
        <?php require_once ROOT . "/views/components/_login-account-step-1.php" ?>
    </div>
</section>

<?php
require_once ROOT . "/views/components/_footer.php";
