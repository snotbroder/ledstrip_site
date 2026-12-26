<?php
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/_.php";
require_once ROOT . "/config/mail.php";

try {
    // The company data from step 1 is gone if the session expired or step 1 was skipped
    if (!isset($_SESSION["signup"])) {
        throw new Exception("Virksomhedsoplysningerne mangler, start venligst forfra", 400);
    }
    $signup = $_SESSION["signup"];

    $user_email = _validate_email();
    $user_password = _validate_password();

    $stmt = $_db->prepare("SELECT user_pk FROM users WHERE user_email = :user_email");
    $stmt->execute([":user_email" => $user_email]);
    if ($stmt->fetch()) {
        throw new Exception("Der findes allerede en bruger med denne e-mail", 400);
    }
} catch (PDOException $e) {
    // Show error message
    error_log("api-create-account-step-2: " . $e->getMessage());
    http_response_code(500);
    $message = "Brugeren kunne ikke oprettes, prøv igen";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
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

$user_pk = uuidv4_nodash();
$created_at = time();

// Create a 6 digit verify code, leading zeros kept
$user_verify_code = str_pad((string) random_int(0, 999999), 6, "0", STR_PAD_LEFT);

// The company and the user are only saved if the verification mail could be sent
try {
    $_db->beginTransaction();

    // If the company already exists (same CVR nr.), the new user is added to it
    $sql = "SELECT company_pk FROM companies WHERE company_cvr = :company_cvr AND company_deleted_at = 0";
    $stmt = $_db->prepare($sql);
    $stmt->execute([":company_cvr" => $signup["company_cvr"]]);
    $existing_company = $stmt->fetch();

    if ($existing_company) {
        $company_pk = $existing_company["company_pk"];
    } else {
        $company_pk = uuidv4_nodash();

        $sql = "INSERT INTO companies (
            company_pk, company_name, company_cvr, company_address, company_city, company_postal,
            company_created_at, company_deleted_at
        ) VALUES (
            :company_pk, :company_name, :company_cvr, :company_address, :company_city, :company_postal,
            :company_created_at, 0
        )";
        $stmt = $_db->prepare($sql);
        $stmt->execute([
            ":company_pk"         => $company_pk,
            ":company_name"       => $signup["company_name"],
            ":company_cvr"        => $signup["company_cvr"],
            ":company_address"    => $signup["company_address"],
            ":company_city"       => $signup["company_city"],
            ":company_postal"     => $signup["company_postal"],
            ":company_created_at" => $created_at,
        ]);
    }

    // user_verified_at stays 0 until the user enters the code from the verification mail in step 3
    $sql = "INSERT INTO users (
        user_pk, user_email, user_name, user_phone_prefix, user_phone, user_password, user_avatar_path,
        company_fk, user_authority, user_verify_code, user_verified_at, user_created_at, user_deleted_at
    ) VALUES (
        :user_pk, :user_email, :user_name, :user_phone_prefix, :user_phone, :user_password, :user_avatar_path,
        :company_fk, 0, :user_verify_code, 0, :user_created_at, 0
    )";
    $stmt = $_db->prepare($sql);
    $stmt->execute([
        ":user_pk"          => $user_pk,
        ":user_email"       => $user_email,
        ":user_name"        => $signup["user_name"],
        ":user_phone_prefix" => $signup["user_phone_prefix"],
        ":user_phone"       => $signup["user_phone"],
        ":user_password"    => password_hash($user_password, PASSWORD_DEFAULT),
        ":user_avatar_path" => user_avatar_default,
        ":company_fk"       => $company_pk,
        ":user_verify_code" => $user_verify_code,
        ":user_created_at"  => $created_at,
    ]);

    ob_start();
    require ROOT . "/views/emails/email-verify-code.php";
    $html_body = ob_get_clean();
    _send_mail($user_email, "Din bekræftelseskode", $html_body);

    $_db->commit();
} catch (Exception $e) {
    if ($_db->inTransaction()) {
        $_db->rollBack();
    }
    error_log("api-create-account-step-2: " . $e->getMessage());
    http_response_code(500);
    $message = "Brugeren kunne ikke oprettes, prøv igen";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

unset($_SESSION["signup"]);

// Step 3 needs to know which user is entering the code
$_SESSION["verify_user_pk"] = $user_pk;
$_SESSION["verify_user_email"] = $user_email;
$_SESSION["verify_attempts"] = 0;
$_SESSION["verify_resends"] = 0;
$_SESSION["verify_last_sent_at"] = time();

http_response_code(200);
?>
<browser mix-update="#create-account">
    <?php require_once ROOT . "/views/components/_create-account-step-3.php" ?>
</browser>

<browser mix-function="animate_step">#create-account</browser>