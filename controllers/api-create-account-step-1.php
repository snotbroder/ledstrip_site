<?php
require_once ROOT . "/config/_.php";

try {
    $signup = _validate_person_input();

    // The company comes from the CVR lookup, not from the form
    if (!isset($_SESSION["cvr_company"])) {
        throw new Exception("Find din virksomhed via CVR nr.", 400);
    }
    $cvr_company = $_SESSION["cvr_company"];
    $signup["company_cvr"] = $cvr_company["company_cvr"];
    $signup["company_name"] = $cvr_company["company_name"];
    $signup["company_address"] = $cvr_company["company_address"];
    $signup["company_city"] = $cvr_company["company_city"];
    $signup["company_postal"] = $cvr_company["company_postal"];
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
$_SESSION["signup"] = $signup;

http_response_code(200);
?>
<browser mix-update="#toast"></browser>

<browser mix-update="#create-account">
    <?php require_once ROOT . "/views/components/_create-account-step-2.php" ?>
</browser>

<browser mix-function="animate_step">#create-account</browser>
