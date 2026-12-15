<?php
require_once ROOT . "/config/_.php";
_require_employee();
// Move a processed order back to pending (no email)
require_once ROOT . "/config/db.php";

/** @var string $order_pk (from the route) */

try {
    // can only be reverted within 2 hours
    $sql = "UPDATE orders SET order_status = 'pending', order_updated_at = :now
            WHERE order_pk = :order_pk AND order_status = 'processed'
            AND order_updated_at > :revert_limit";
    $stmt = $_db->prepare($sql);
    $stmt->execute([
        ":now"          => time(),
        ":order_pk"     => $order_pk,
        ":revert_limit" => time() - order_revert_seconds,
    ]);
} catch (PDOException $e) {
    error_log("api-revert-order: " . $e->getMessage());
    http_response_code(500);
    $message = "Ordren kunne ikke fortrydes, prøv igen";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

// no rows changed = order doesn't exist, isn't processed or is too old
if ($stmt->rowCount() === 0) {
    http_response_code(404);
    $message = "Ordren kan ikke fortrydes. Den kan kun fortrydes de første 2 timer efter behandling";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

$order_number = strtoupper(substr($order_pk, 0, 6));

// get the orders again to update the lists
require ROOT . "/controllers/dashboard/api-get-orders.php";

http_response_code(200);
$message = "Ordre #$order_number er flyttet tilbage til afventer behandling";
?>
<browser mix-update="#order-lists">
    <?php require ROOT . "/views/dashboard/dashboard_components/__order-lists.php" ?>
</browser>
<browser mix-update="#order-counts">
    <?php require ROOT . "/views/dashboard/dashboard_components/__order-counts.php" ?>
</browser>
<!-- empty the search field -->
<browser mix-update="#order_search"></browser>
<browser mix-update="#toast">
    <?php require_once ROOT . "/views/components/__toast_success.php" ?>
</browser>
