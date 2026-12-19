<?php
require_once ROOT . "/config/_.php";
_require_employee();
// Change a user's authority level (0 = ikke godkendt, 1 = kunde, 2 = medarbejder, 3 = admin)
require_once ROOT . "/config/db.php";

/** @var string $user_pk (from the route) */

if (!_is_admin()) {
    http_response_code(403);
    $message = "Du har ikke adgang til at ændre brugerniveauer";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

// you can't change your own level
if ($user_pk === $_SESSION["user"]["user_pk"]) {
    http_response_code(400);
    $message = "Du kan ikke ændre dit eget niveau";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

$user_authority = $_POST["user_authority"] ?? "";
if (!in_array($user_authority, user_authorities, true)) {
    http_response_code(400);
    $message = "Vælg venligst et gyldigt niveau";
?>
    <browser mix-update="#toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

try {
    // only approved users that aren't deleted and have confirmed their e-mail
    $sql = "UPDATE users SET user_authority = :user_authority
            WHERE user_pk = :user_pk AND user_deleted_at = 0 AND user_verified_at != 0 AND user_authority != 0";
    $stmt = $_db->prepare($sql);
    $stmt->execute([
        ":user_authority" => (int) $user_authority,
        ":user_pk"        => $user_pk,
    ]);
} catch (PDOException $e) {
    error_log("api-update-user-authority: " . $e->getMessage());
    http_response_code(500);
    $message = "Niveauet kunne ikke ændres, prøv igen";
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
