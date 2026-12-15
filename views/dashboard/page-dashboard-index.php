<?php
require_once ROOT . "/config/_.php";
_require_employee();
$title = "Dashboard";
$active = "index";
require_once ROOT . "/views/dashboard/dashboard_components/_header.php";
require_once ROOT . "/config/db.php";

// count new orders, split into pickup and shipping, for the status line under the heading
$sql = "SELECT order_shipping_method FROM orders WHERE order_status = 'received'";
$stmt = $_db->prepare($sql);
$stmt->execute();
$new_orders = $stmt->fetchAll();

$pickup_count = 0;
$shipping_count = 0;
foreach ($new_orders as $order) {
    if ($order["order_shipping_method"] == "pickup") {
        $pickup_count++;
    } else {
        $shipping_count++;
    }
}
?>

<section class="flex flex-col gap-6">
    <div class="flex flex-col gap-2">
        <h1 class="font-sora text-(--darkened-blackbean) font-medium">Ordrer</h1>
        <?php if (count($new_orders) > 0) { ?>
            <p><?php _("$shipping_count til forsendelse · $pickup_count til afhentning"); ?></p>
        <?php } else { ?>
            <p>Ingen nye ordrer</p>
        <?php } ?>
    </div>

</section>