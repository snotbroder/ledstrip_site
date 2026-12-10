<?php
require_once ROOT . "/config/_.php";
_require_employee();
// Soft delete a user (sets user_deleted_at to the time it was deleted)
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/mail.php";

/** @var string $user_pk (from the route) */

// only admins (level 3) can delete users
if (!_is_admin()) {
    http_response_code(403);
    $message = "Du har ikke adgang til at slette brugere";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

// you can't delete yourself
if ($user_pk === $_SESSION["user"]["user_pk"]) {
    http_response_code(400);
    $message = "Du kan ikke slette din egen bruger";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

try {
    // only delete if the user isn't already deleted
    $sql = "UPDATE users SET user_deleted_at = :user_deleted_at
            WHERE user_pk = :user_pk AND user_deleted_at = 0";
    $stmt = $_db->prepare($sql);
    $stmt->execute([
        ":user_deleted_at" => time(),
        ":user_pk"         => $user_pk,
    ]);
} catch (PDOException $e) {
    error_log("api-delete-user: " . $e->getMessage()); // details in `docker logs ledstrip_site_web`
    http_response_code(500);
    $message = "Brugeren kunne ikke slettes, prøv igen";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

// if no rows changed the user doesn't exist or is already deleted
if ($stmt->rowCount() === 0) {
    http_response_code(404);
    $message = "Brugeren findes ikke eller er allerede slettet";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

// send email to the user that their account is deactivated
// if the mail fails the user is still deleted
try {
    $sql = "SELECT users.user_email, companies.company_person_name
            FROM users
            LEFT JOIN companies ON companies.company_pk = users.company_fk
            WHERE users.user_pk = :user_pk";
    $stmt = $_db->prepare($sql);
    $stmt->execute([":user_pk" => $user_pk]);
    $deleted_user = $stmt->fetch();

    $first_name = _first_name($deleted_user["company_person_name"] ?? "");

    ob_start();
    require ROOT . "/views/emails/email-account-deactivated.php";
    $html_body = ob_get_clean();
    _send_mail($deleted_user["user_email"], "Din konto er deaktiveret", $html_body);
} catch (Exception $e) {
    error_log("api-delete-user (mail): " . $e->getMessage());
    http_response_code(500);
    $message = "Brugeren er slettet, men e-mailen kunne ikke sendes";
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
