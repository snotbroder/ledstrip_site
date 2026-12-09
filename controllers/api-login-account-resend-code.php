<?php
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/_.php";
require_once ROOT . "/config/mail.php";

define("resend_cooldown_seconds", 60);
define("resend_max", 3);

try {
    if (!isset($_SESSION["login_user_pk"])) {
        throw new Exception("Din session er udløbet, log venligst ind igen", 400);
    }
    if ($_SESSION["login_resends"] >= resend_max) {
        throw new Exception("Du kan ikke få flere nye koder. Log venligst ind igen", 400);
    }
    $seconds_left = resend_cooldown_seconds - (time() - $_SESSION["login_last_sent_at"]);
    if ($seconds_left > 0) {
        throw new Exception("Vent $seconds_left sekunder, før du beder om en ny kode", 400);
    }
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

$user_verify_code = str_pad((string) random_int(0, 999999), 6, "0", STR_PAD_LEFT);

// The new code is only saved if the mail could be sent, otherwise the old code keeps working
try {
    $_db->beginTransaction();

    $sql = "UPDATE users SET user_verify_code = :user_verify_code WHERE user_pk = :user_pk";
    $stmt = $_db->prepare($sql);
    $stmt->execute([
        ":user_verify_code" => $user_verify_code,
        ":user_pk" => $_SESSION["login_user_pk"],
    ]);

    ob_start();
    require ROOT . "/views/emails/email-login-code.php";
    $html_body = ob_get_clean();
    _send_mail($_SESSION["login_user_email"], "Din nye login-kode", $html_body);

    $_db->commit();
} catch (Exception $e) {
    if ($_db->inTransaction()) {
        $_db->rollBack();
    }
    error_log("api-login-account-resend-code: " . $e->getMessage());
    http_response_code(500);
    $message = "Koden kunne ikke sendes, prøv igen";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

$_SESSION["login_resends"]++;
$_SESSION["login_last_sent_at"] = time();
$_SESSION["login_attempts"] = 0;

http_response_code(200);
$message = "Vi har sendt en ny kode til " . $_SESSION["login_user_email"];
?>
<browser mix-update="#toast">
    <?php require_once ROOT . "/views/components/__toast_success.php" ?>
</browser>
