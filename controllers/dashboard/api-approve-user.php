<?php
require_once ROOT . "/config/_.php";
_require_employee();
// Approve a new user so they can log in (user_authority 0 -> 1)
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/mail.php";

/** @var string $user_pk (from the route) */

try {
    // only approve users that are pending, not deleted and have confirmed their e-mail
    $sql = "UPDATE users SET user_authority = 1
            WHERE user_pk = :user_pk AND user_authority = 0 AND user_deleted_at = 0 AND user_verified_at != 0";
    $stmt = $_db->prepare($sql);
    $stmt->execute([":user_pk" => $user_pk]);
} catch (PDOException $e) {
    error_log("api-approve-user: " . $e->getMessage());
    http_response_code(500);
    $message = "Brugeren kunne ikke godkendes, prøv igen";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

// if no rows changed the user doesn't exist, is already approved or hasn't confirmed their e-mail
if ($stmt->rowCount() === 0) {
    http_response_code(404);
    $message = "Brugeren findes ikke, er allerede godkendt eller har ikke bekræftet sin e-mail";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

// send email to the user that their account is activated
// if the mail fails the user is still approved
try {
    $sql = "SELECT users.user_email, users.user_name
            FROM users
            WHERE users.user_pk = :user_pk";
    $stmt = $_db->prepare($sql);
    $stmt->execute([":user_pk" => $user_pk]);
    $approved_user = $stmt->fetch();

    $first_name = _first_name($approved_user["user_name"] ?? "");
    $scheme = !empty($_SERVER["HTTPS"]) ? "https" : "http";
    $login_url = $scheme . "://" . $_SERVER["HTTP_HOST"] . "/log-ind";

    ob_start();
    require ROOT . "/views/emails/email-account-approved.php";
    $html_body = ob_get_clean();
    _send_mail($approved_user["user_email"], "Din konto er aktiveret", $html_body);
} catch (Exception $e) {
    error_log("api-approve-user (mail): " . $e->getMessage());
    http_response_code(500);
    $message = "Brugeren er godkendt, men e-mailen kunne ikke sendes";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

// reload the page so the list is updated
http_response_code(200);
?>
<browser mix-redirect="/dashboard/brugere"></browser>