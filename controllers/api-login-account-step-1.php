<?php
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/_.php";
require_once ROOT . "/config/mail.php";

try {
    $user_email = _validate_email();

    // Only check that a password was typed, the strength rules are checked when the account is created
    $user_password = $_POST["user_password"] ?? "";
    if ($user_password === "") {
        throw new Exception("Udfyld venligst feltet: Kodeord", 400);
    }

    $sql = "SELECT user_pk, user_password, user_verified_at, user_authority, user_deleted_at FROM users WHERE user_email = :user_email";
    $stmt = $_db->prepare($sql);
    $stmt->execute([":user_email" => $user_email]);
    $user = $stmt->fetch();

    // Same message for a wrong email and a wrong password, so nobody can find out which emails have an account
    if (!$user || !password_verify($user_password, $user["user_password"])) {
        throw new Exception("Forkert e-mail eller kodeord", 400);
    }
    // After the password check, so only the owner of the account sees it
    if ((int) $user["user_deleted_at"] !== 0) {
        throw new Exception("Din konto er deaktiveret. Kontakt os, hvis du mener, det er en fejl", 400);
    }
    if ((int) $user["user_verified_at"] === 0) {
        throw new Exception("Din e-mail er ikke bekræftet endnu", 400);
    }
    // user_authority is 0 until the account is accepted, only accepted users can log in
    if ((int) $user["user_authority"] < 1) {
        throw new Exception("Din ansøgning er ikke godkendt endnu. Du får besked, når den er godkendt", 400);
    }
} catch (PDOException $e) {
    error_log("api-login-account-step-1: " . $e->getMessage());
    http_response_code(500);
    $message = "Du kunne ikke logges ind, prøv igen";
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

// Create a 6 digit login code, leading zeros kept
$user_verify_code = str_pad((string) random_int(0, 999999), 6, "0", STR_PAD_LEFT);

// The code is only saved if the mail could be sent
try {
    $_db->beginTransaction();

    $sql = "UPDATE users SET user_verify_code = :user_verify_code WHERE user_pk = :user_pk";
    $stmt = $_db->prepare($sql);
    $stmt->execute([
        ":user_verify_code" => $user_verify_code,
        ":user_pk" => $user["user_pk"],
    ]);

    ob_start();
    require ROOT . "/views/emails/email-login-code.php";
    $html_body = ob_get_clean();
    _send_mail($user_email, "Din login-kode", $html_body);

    $_db->commit();
} catch (Exception $e) {
    if ($_db->inTransaction()) {
        $_db->rollBack();
    }
    error_log("api-login-account-step-1: " . $e->getMessage());
    http_response_code(500);
    $message = "Koden kunne ikke sendes, prøv igen";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

// Step 2 needs to know which user is entering the code.
// The user is NOT logged in yet, that only happens when the code is correct
$_SESSION["login_user_pk"] = $user["user_pk"];
$_SESSION["login_user_email"] = $user_email;
$_SESSION["login_attempts"] = 0;
$_SESSION["login_resends"] = 0;
$_SESSION["login_last_sent_at"] = time();

http_response_code(200);
?>
<browser mix-update="#toast"></browser>

<browser mix-update="#login-account">
    <?php require_once ROOT . "/views/components/_login-account-step-2.php" ?>
</browser>

<browser mix-function="animate_step">#login-account</browser>
