<?php
require_once ROOT . "/config/_.php";
_require_employee();
// Mark an order as processed and send an email to the buyer
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/mail.php";

/** @var string $order_pk (from the route) */

try {
    // only pending orders can be processed
    $sql = "UPDATE orders SET order_status = 'processed', order_updated_at = :now
            WHERE order_pk = :order_pk AND order_status = 'pending'";
    $stmt = $_db->prepare($sql);
    $stmt->execute([
        ":now"      => time(),
        ":order_pk" => $order_pk,
    ]);
} catch (PDOException $e) {
    error_log("api-approve-order: " . $e->getMessage());
    http_response_code(500);
    $message = "Ordren kunne ikke behandles, prøv igen";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

// no rows changed = order doesn't exist or is already processed
if ($stmt->rowCount() === 0) {
    http_response_code(404);
    $message = "Ordren findes ikke eller er allerede behandlet";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

$order_number = strtoupper(substr($order_pk, 0, 6));

// the order is still processed if the mail fails
$mail_sent = true;
try {
    $sql = "SELECT orders.order_total, orders.order_shipping_method, users.user_email, users.user_name
            FROM orders
            JOIN users ON users.user_pk = orders.user_fk
            WHERE orders.order_pk = :order_pk";
    $stmt = $_db->prepare($sql);
    $stmt->execute([":order_pk" => $order_pk]);
    $approved_order = $stmt->fetch();

    $first_name = _first_name($approved_order["user_name"] ?? "");
    $shipping_method = $approved_order["order_shipping_method"];
    $formatted_total = _format_number($approved_order["order_total"]);

    ob_start();
    require ROOT . "/views/emails/email-order-approved.php";
    $html_body = ob_get_clean();
    _send_mail($approved_order["user_email"], "Din ordre #$order_number er klar", $html_body);
} catch (Exception $e) {
    error_log("api-approve-order (mail): " . $e->getMessage());
    $mail_sent = false;
}

// set the message before the lists, because the cards overwrite $order_number
if ($mail_sent) {
    $message = "Ordre #$order_number er behandlet, og kunden har fået besked";
} else {
    $message = "Ordre #$order_number er behandlet, men e-mailen kunne ikke sendes";
}

// get the orders again to update the lists
require ROOT . "/controllers/dashboard/api-get-orders.php";

http_response_code(200);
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
    <?php if ($mail_sent) {
        require_once ROOT . "/views/components/__toast_success.php";
    } else {
        require_once ROOT . "/views/components/__toast_error.php";
    } ?>
</browser>
