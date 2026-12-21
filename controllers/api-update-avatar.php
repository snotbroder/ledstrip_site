<?php
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/_.php";

try {
    if (!isset($_SESSION["user"])) {
        throw new Exception("Du skal være logget ind", 401);
    }

    // Only allow avatars from the folder
    $user_avatar_path = $_POST["user_avatar_path"] ?? "";
    if (!in_array($user_avatar_path, _get_avatars(), true)) {
        throw new Exception("Vælg venligst en gyldig avatar", 400);
    }

    $sql = "UPDATE users SET user_avatar_path = :user_avatar_path
            WHERE user_pk = :user_pk AND user_deleted_at = 0";
    $stmt = $_db->prepare($sql);
    $stmt->execute([
        ":user_avatar_path" => $user_avatar_path,
        ":user_pk"          => $_SESSION["user"]["user_pk"],
    ]);
} catch (PDOException $e) {
    error_log("api-update-avatar: " . $e->getMessage());
    http_response_code(500);
    $message = "Avataren kunne ikke gemmes, prøv igen";
?>
    <browser mix-update="#avatar-toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
} catch (Exception $e) {
    http_response_code(400);
    $message = $e->getMessage();
?>
    <browser mix-update="#avatar-toast">
        <?php require_once ROOT . "/views/components/__toast_error.php" ?>
    </browser>
<?php
    exit;
}

// Update the avatar in the session too
$_SESSION["user"]["user_avatar_path"] = $user_avatar_path;

http_response_code(200);
?>
<browser mix-redirect="/konto"></browser>
