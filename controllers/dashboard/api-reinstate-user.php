<?php
require_once ROOT . "/config/_.php";
_require_employee();
// Reinstate a deleted user (user_deleted_at -> 0, user_authority -> 1 = kunde)
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/mail.php";

/** @var string $user_pk (from the route) */

if (!_is_admin()) {
    http_response_code(403);
    $message = "Du har ikke adgang til at genaktivere brugere";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

try {
    // only reinstate users that are deleted
    $sql = "UPDATE users SET user_deleted_at = 0, user_authority = 1
            WHERE user_pk = :user_pk AND user_deleted_at != 0";
    $stmt = $_db->prepare($sql);
    $stmt->execute([":user_pk" => $user_pk]);
} catch (PDOException $e) {
    error_log("api-reinstate-user: " . $e->getMessage());
    http_response_code(500);
    $message = "Brugeren kunne ikke genaktiveres, prøv igen";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

// if no rows changed the user doesn't exist or isn't deleted
if ($stmt->rowCount() === 0) {
    http_response_code(404);
    $message = "Brugeren findes ikke eller er ikke slettet";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

// send email to the user that their account is active again
// if the mail fails the user is still reinstated
try {
    $sql = "SELECT users.user_email, users.user_name
            FROM users
            WHERE users.user_pk = :user_pk";
    $stmt = $_db->prepare($sql);
    $stmt->execute([":user_pk" => $user_pk]);
    $reinstated_user = $stmt->fetch();

    $first_name = _first_name($reinstated_user["user_name"] ?? "");

    ob_start();
    require ROOT . "/views/emails/email-account-reactivated.php";
    $html_body = ob_get_clean();
    _send_mail($reinstated_user["user_email"], "Din konto er genaktiveret", $html_body);
} catch (Exception $e) {
    error_log("api-reinstate-user (mail): " . $e->getMessage());
    http_response_code(500);
    $message = "Brugeren er genaktiveret, men e-mailen kunne ikke sendes";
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