<?php

if (!isset($_SESSION["user"])) {
    header("Location: /log-ind");
    exit;
}

$title = "Konto";
$active = "konto";
require_once ROOT . "/views/components/_header.php";

$user_authority = "";

?>

<section class="full-bleed py-8 -mt-8">
    <h1 class="font-bungee text-(--light-eggshell)">Min konto</h1>
</section>
<section class="flex flex-col gap-6">
    <div class="bg-(--light-eggshell) rounded-lg">
        <div class="bg-(--darkened-blackbean) p-6 rounded-t-lg flex gap-4">
            <img class="w-16" src="<?php _($_SESSION["user"]["user_avatar_path"]) ?>" alt="User avatar">
            <div class="py-2 ">
                <p class="text-(--pure-eggshell) text-xl"><?php _($_SESSION["user"]["user_full_name"]) ?></p>
                <p class="text-(--pure-eggshell)"><?php _($_SESSION["user"]["company_name"]) ?></p>
            </div>
        </div>
        <div class="p-6">
            <p class="font-medium text-xl">Brugeroplysninger</p>
            <p>Kontotype: <?php _(_format_user_authority($_SESSION["user"]["user_authority"])) ?></p>
            <p>Bruger siden <?php _("") ?></p>
        </div>
    </div>

</section>
<?php
require_once ROOT . "/views/components/_footer.php";
