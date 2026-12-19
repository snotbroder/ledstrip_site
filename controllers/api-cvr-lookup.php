<?php
require_once ROOT . "/config/_.php";

// Got help from Claude

// A new CVR nr. means the old company is no longer chosen
unset($_SESSION["cvr_company"]);

try {
    $cvr = _validate_digits("company_cvr", "CVR nr.", 8, 8);
    $cvr_company = _cvr_lookup($cvr);
} catch (Exception $e) {
    http_response_code(400);
    $message = $e->getMessage();
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
    <browser mix-update="#cvr-company">
        <p class="small text-(--pure-blackbean)">Skriv dit CVR nr., så henter vi virksomhedens navn og adresse</p>
    </browser>
<?php
    exit;
}

// Saved in the session, because the card is not sent with the form
$_SESSION["cvr_company"] = $cvr_company;

http_response_code(200);
?>
<browser mix-update="#toast"></browser>
<browser mix-update="#cvr-company">
    <p class="font-medium"><?php _($cvr_company["company_name"]); ?></p>
    <p class="small"><?php _($cvr_company["company_address"]); ?></p>
    <p class="small"><?php _($cvr_company["company_postal"]); ?> <?php _($cvr_company["company_city"]); ?></p>
</browser>
