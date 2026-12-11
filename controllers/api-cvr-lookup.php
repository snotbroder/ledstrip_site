<?php
require_once ROOT . "/config/_.php";

// Called from step 1 when the user leaves the company name or CVR field
// Name: shows the company as a suggestion under the name field
// CVR: fills in the company fields right away, because a CVR nr. is exact

// Searching by CVR nr.
if (isset($_POST["company_cvr"])) {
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
    <?php
        exit;
    }

    // Saved in the session, because the disabled fields are not sent with the form
    $_SESSION["cvr_company"] = $cvr_company;

    http_response_code(200);
    ?>
    <browser mix-update="#toast"></browser>
    <browser mix-update="#cvr-search-results"></browser>
    <browser mix-update="#company_name"><?php _($cvr_company["company_name"]); ?></browser>
    <browser mix-update="#company_address"><?php _($cvr_company["company_address"]); ?></browser>
    <browser mix-update="#company_city"><?php _($cvr_company["company_city"]); ?></browser>
    <browser mix-update="#company_postal"><?php _($cvr_company["company_postal"]); ?></browser>
<?php
    exit;
}

// Searching by company name
// A new name means the old company is no longer chosen, so the fields are emptied (in both responses below)
unset($_SESSION["cvr_company"]);

try {
    $company_name = _validate_required_text("company_name", "Virksomhedsnavn");
    $cvr_suggestion = _cvr_lookup($company_name);
} catch (Exception $e) {
    http_response_code(400);
?>
    <browser mix-update="#company_cvr"></browser>
    <browser mix-update="#company_address"></browser>
    <browser mix-update="#company_city"></browser>
    <browser mix-update="#company_postal"></browser>
    <browser mix-update="#cvr-search-results">
        <p class="small p-3"><?php _($e->getMessage()); ?></p>
    </browser>
<?php
    exit;
}

// Saved so api-cvr-select can use it when the user clicks the suggestion
$_SESSION["cvr_suggestion"] = $cvr_suggestion;

http_response_code(200);
?>
<browser mix-update="#company_cvr"></browser>
<browser mix-update="#company_address"></browser>
<browser mix-update="#company_city"></browser>
<browser mix-update="#company_postal"></browser>
<browser mix-update="#cvr-search-results">
    <button type="button" mix-post="/api/cvr-select" class="flex flex-col items-start text-left p-3 hover:bg-(--pure-eggshell)">
        <span class="small font-sora font-semibold"><?php _($cvr_suggestion["company_name"]); ?></span>
        <span class="xsmall text-(--pure-blackbean)">CVR <?php _($cvr_suggestion["company_cvr"]); ?> &middot; <?php _($cvr_suggestion["company_address"]); ?>, <?php _($cvr_suggestion["company_postal"]); ?> <?php _($cvr_suggestion["company_city"]); ?></span>
    </button>
    <p class="xsmall p-3 border-t border-(--darkened-eggshell)">Ikke den rigtige? Skriv jeres CVR nr. i stedet</p>
</browser>
