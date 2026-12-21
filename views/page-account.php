<?php

require_once ROOT . "/config/db.php";
require_once ROOT . "/config/_.php";

if (!isset($_SESSION["user"])) {
    header("Location: /log-ind");
    exit;
}

// Get the user and their company
$sql = "SELECT users.user_name, users.user_email, users.user_phone_prefix, users.user_phone,
               users.user_avatar_path, users.user_authority, users.user_created_at,
               companies.company_name, companies.company_cvr, companies.company_address,
               companies.company_postal, companies.company_city
        FROM users
        JOIN companies ON companies.company_pk = users.company_fk
        WHERE users.user_pk = :user_pk AND users.user_deleted_at = 0";
$stmt = $_db->prepare($sql);
$stmt->execute([":user_pk" => $_SESSION["user"]["user_pk"]]);
$account = $stmt->fetch();

// Log out if the user is deleted
if (!$account) {
    unset($_SESSION["user"]);
    header("Location: /log-ind");
    exit;
}

// user's 5 latest orders, the ones waiting to be processed first
$sql = "SELECT order_pk, order_status, order_total, order_created_at, order_shipping_method, order_shipping_price
        FROM orders
        WHERE user_fk = :user_pk
        ORDER BY (order_status = 'pending') DESC, order_created_at DESC
        LIMIT 5";
$stmt = $_db->prepare($sql);
$stmt->execute([":user_pk" => $_SESSION["user"]["user_pk"]]);
$orders = $stmt->fetchAll();

// Get the products for each order
$sql = "SELECT orders_products.*, products.product_sku
        FROM orders_products
        LEFT JOIN products ON products.product_pk = orders_products.product_fk
        WHERE orders_products.order_fk = :order_pk";
$stmt = $_db->prepare($sql);
foreach ($orders as $i => $order) {
    $stmt->execute([":order_pk" => $order["order_pk"]]);
    $orders[$i]["order_products"] = $stmt->fetchAll();
}

$title = "Min konto";
$active = "konto";
require_once ROOT . "/views/components/_header.php";

$user_authority = "";

?>

<section class="full-bleed py-8 -mt-8">
    <?php $breadcrumb_light = true;
    require_once ROOT . "/views/components/__breadcrumb.php" ?>
    <h1 class="font-bungee text-(--light-eggshell)">Min konto</h1>
</section>
<div class="fade-up grid gap-6 my-6 lg:grid-cols-3 lg:items-start">
    <section class="bg-(--light-eggshell) rounded-md border border-(--darkened-eggshell)">
        <div class="flex gap-6 bg-(--darkened-blackbean) rounded-t-sm px-8 py-6 lg:gap-4 lg:px-6">
            <img class="w-16 h-16 my-auto shrink-0" src="<?php _($_SESSION["user"]["user_avatar_path"]) ?>" alt="User avatar">
            <div class="py-2 min-w-0">
                <h2 class="font-bungee text-(--light-eggshell) wrap-break-word lg:text-2xl"><?php _($_SESSION["user"]["user_full_name"]) ?></h2>
                <p class="text-(--pure-eggshell) text-xl"><?php _($_SESSION["user"]["company_name"]) ?></p>
                <button type="button" class="hyperlink cursor-pointer" onclick="document.querySelector('#avatar-modal').showModal()">Skift avatar</button>
            </div>
        </div>
        <form id="account-form" class="form-ledstrip p-6">
            <div class="flex items-center justify-between mb-4">
                <p class="text-xl font-medium">Brugeroplysninger</p>
                <button type="button" id="account-edit" class="cta-warning cta-icon" aria-label="Rediger oplysninger">
                    <img class="w-5 h-5" src="/static/assets/icons/pencil-darkened-blackbean.svg" alt="">
                </button>
            </div>

            <fieldset id="account-fields" class="formparent">
                <div class="formgroup">
                    <label for="user_name">Fulde navn</label>
                    <input disabled id="user_name" name="user_name" type="text" maxlength="100" value="<?php _($_SESSION["user"]["user_full_name"]) ?>">
                </div>
                <div class="formgroup">
                    <label for="user_email">E-mail</label>
                    <input disabled id="user_email" name="user_email" type="email" maxlength="100" value="<?php _($_SESSION["user"]["user_email"]) ?>">
                </div>
                <div class="formgroup">
                    <label for="user_phone">Telefonnummer</label>
                    <div class="flex gap-2 items-center">
                        <p class="font-medium">+</p>
                        <input disabled class="w-16" id="user_phone_prefix" name="user_phone_prefix" type="tel" inputmode="numeric" pattern="[0-9]{1,4}" maxlength="4" title="Landekode, fx. 45" aria-label="Landekode" value="<?php _($account["user_phone_prefix"]) ?>">
                        <input disabled class="w-full" id="user_phone" name="user_phone" type="tel" inputmode="numeric" pattern="[0-9]{4,15}" maxlength="15" title="Telefonnummer, kun cifre" value="<?php _($account["user_phone"]) ?>">
                    </div>
                </div>
            </fieldset>
        </form>
        <div class="pb-6 px-6 flex flex-col gap-1">
            <p class="font-medium text-xl">Andre oplysninger</p>
            <?php if (_is_employee()) : ?>
                <p>Kontotype: <?php _(_format_user_authority($_SESSION["user"]["user_authority"])) ?></p>
            <?php endif ?>
            <p>Bruger siden <?php _(date("d/m/Y", (int) $account["user_created_at"])) ?></p>
        </div>
    </section>
    <section class="flex flex-col gap-6 lg:col-span-2">
        <div class="bg-(--light-eggshell) rounded-md border border-(--darkened-eggshell)">
            <div class="p-6">
                <p class="font-medium text-xl">Virksomhed</p>
                <p>Navn: <?php _($account["company_name"]) ?></p>
                <p>CVR nr.: <?php _($account["company_cvr"]) ?></p>
                <p>Adresse: <?php _($account["company_address"]) ?>, <?php _($account["company_postal"]) ?> <?php _($account["company_city"]) ?></p>
            </div>
        </div>
        <div class="bg-(--light-eggshell) rounded-md border border-(--darkened-eggshell)">
            <div class="p-6">
                <p class="font-medium text-xl">Seneste ordrer</p>
                <?php if (!$orders) { ?>
                    <p>Du har ingen ordrer endnu</p>
                <?php } ?>
                <?php foreach ($orders as $order) { ?>
                    <div class="flex flex-wrap items-center justify-between gap-4 py-4 border-b border-(--darkened-eggshell) last:border-b-0">
                        <div>
                            <p class="font-medium">#<?php _(strtoupper(substr($order["order_pk"], 0, 6))) ?></p>
                            <p class="small"><?php _(date("d/m/Y", (int) $order["order_created_at"])) ?></p>
                        </div>
                        <div class="flex items-center gap-4">
                            <p><?php _(_format_number($order["order_total"])) ?> kr. <span class="xsmall">ekskl. moms</span></p>
                            <?php if ($order["order_status"] === "processed") { ?>
                                <p class="xsmall tag-active">Behandlet</p>
                            <?php } else { ?>
                                <p class="xsmall tag-warning">Afventer</p>
                            <?php } ?>
                            <button type="button" class="cta-secondary flex items-center gap-1" onclick="document.querySelector('#order-modal-<?php _($order["order_pk"]) ?>').showModal()">
                                Se ordre
                                <img class="w-4 h-4" src="/static/assets/icons/caret-right-darkened-blackbean.svg" alt="">
                            </button>
                            <?php require ROOT . "/views/components/__order-modal.php"; ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
        <?php if (!_is_admin()) : ?>
            <div class="bg-(--light-eggshell) rounded-md border border-(--system-failure) p-6 flex flex-col gap-4">
                <div>
                    <p class="font-medium text-xl">Deaktiver konto</p>
                    <p>Du bliver logget ud og kan ikke logge ind igen. Kontakt os, hvis du vil have kontoen genaktiveret.</p>
                </div>
                <button type="button" id="account-delete" class="cta-danger w-fit">Deaktiver konto</button>
            </div>
        <?php endif ?>
    </section>
</div>
<?php
require_once ROOT . "/views/components/__avatar-modal.php";
require_once ROOT . "/views/components/_footer.php";
