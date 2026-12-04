<?php
require_once ROOT . "/config/_.php";

try {
    $company = _validate_company_input();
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

// Kept until step 2 is submitted and the account is created
$_SESSION["signup"] = $company;

http_response_code(200);
?>
<browser mix-update="#toast"></browser>

<browser mix-update="#create-account">
    <?php require_once ROOT . "/views/components/_create-account-step-2.php" ?>
</browser>
