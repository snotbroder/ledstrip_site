<?php
require_once ROOT . "/config/_.php";

// Called when the user clicks the suggestion under the company name field
// Uses the company that api-cvr-lookup saved, so the CVR register is not asked again
if (!isset($_SESSION["cvr_suggestion"])) {
    http_response_code(400);
    $message = "Søg efter din virksomhed igen";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

$cvr_company = $_SESSION["cvr_suggestion"];
$_SESSION["cvr_company"] = $cvr_company;
unset($_SESSION["cvr_suggestion"]);

http_response_code(200);
?>
<browser mix-update="#toast"></browser>
<browser mix-update="#cvr-search-results"></browser>
<browser mix-update="#company_name"><?php _($cvr_company["company_name"]); ?></browser>
<browser mix-update="#company_cvr"><?php _($cvr_company["company_cvr"]); ?></browser>
<browser mix-update="#company_address"><?php _($cvr_company["company_address"]); ?></browser>
<browser mix-update="#company_city"><?php _($cvr_company["company_city"]); ?></browser>
<browser mix-update="#company_postal"><?php _($cvr_company["company_postal"]); ?></browser>
