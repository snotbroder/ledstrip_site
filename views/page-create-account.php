<?php
$title = "Opret bruger";
require_once ROOT . "/views/components/_header.php";


?>
<?php require_once ROOT . "/views/components/__breadcrumb.php" ?>
<section class="fade-up overflow-hidden bg-(--light-eggshell) rounded-md border border-(--darkened-eggshell)">
    <div class="bg-(--darkened-sea) rounded-t-sm px-8 py-6">
        <p class="text-(--light-eggshell)">Ansøg om at blive bruger</p>
        <h1 class="font-bungee text-(--light-eggshell)">Opret bruger</h1>
    </div>
    <div id="create-account">
        <?php require_once ROOT . "/views/components/_create-account-step-1.php" ?>
    </div>
</section>

<?php
require_once ROOT . "/views/components/_footer.php";
