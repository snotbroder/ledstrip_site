<?php
require_once ROOT . "/config/_.php";
_require_employee();
// Search orders by order number or company name
require_once ROOT . "/config/db.php";

try {
    // remove # so "#0F7D99" also works
    $search = $_POST["order_search"] ?? "";
    if (is_string($search)) {
        $search = ltrim(trim($search), "#");
    }
    $order_search_text = _validate_search($search);
} catch (Exception $e) {
    http_response_code(400);
    $message = $e->getMessage();
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

require ROOT . "/controllers/dashboard/api-get-orders.php";

http_response_code(200);
?>
<browser mix-update="#order-lists">
    <?php require ROOT . "/views/dashboard/dashboard_components/__order-lists.php" ?>
</browser>
