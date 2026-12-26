<?php
require_once ROOT . "/config/_.php";
_require_employee();
// Saves the changed storage amounts from the catalogue
require_once ROOT . "/config/db.php";

try {
    $storage = $_POST["storage"] ?? [];
    if (!is_array($storage) || count($storage) === 0) {
        throw new Exception("Der er ingen ændringer at gemme", 400);
    }

    foreach ($storage as $product_pk => $amount) {
        if (!is_string($amount) || !ctype_digit(trim($amount))) {
            throw new Exception("Lagerantal skal være et helt tal (0 eller mere)", 400);
        }
    }

    // Got help from Claude
    $_db->beginTransaction();
    $sql = "UPDATE products SET product_storage_amount = :amount WHERE product_pk = :product_pk AND product_deleted_at = 0";
    $stmt = $_db->prepare($sql);
    foreach ($storage as $product_pk => $amount) {
        $stmt->execute([
            ":amount"     => (int) $amount,
            ":product_pk" => $product_pk,
        ]);
    }
    $_db->commit();

    // Get the updated products
    $placeholders = implode(",", array_fill(0, count($storage), "?"));
    // LEFT JOIN, so products without specs are included
    $sql = "SELECT products.*, product_specs.* FROM products
            LEFT JOIN product_specs ON product_specs.product_fk = products.product_pk
            WHERE product_pk IN ($placeholders) AND product_deleted_at = 0";
    $stmt = $_db->prepare($sql);
    $stmt->execute(array_keys($storage));
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    if ($_db->inTransaction()) $_db->rollBack();
    error_log("api-update-storage: " . $e->getMessage());
    http_response_code(500);
    $message = "Lagerantal kunne ikke gemmes, prøv igen";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
} catch (Exception $e) {
    http_response_code($e->getCode() ?: 400);
    $message = $e->getMessage();
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

http_response_code(200);
$message = "Lagerantal blev opdateret";

foreach ($products as $product) {
?>
    <browser mix-replace="#product-<?php _esc($product["product_pk"]) ?>">
        <?php require ROOT . "/views/dashboard/dashboard_components/__product-card.php" ?>
    </browser>
<?php
}
?>
<browser mix-function="storage_saved"></browser>
<browser mix-update="#toast">
    <?php require_once ROOT . "/views/components/__toast_success.php" ?>
</browser>