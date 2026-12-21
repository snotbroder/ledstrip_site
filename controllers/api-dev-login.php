<?php
// Developer quick login: logs in as a fixed test user without password or code.
// Only works when APP_ENV=development is set in .env, so it can never be used on the live site
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/_.php";

define("dev_login_user_pk", "40837621ddc94b1ab982fcaba6bdd04f");

if (getenv("APP_ENV") !== "development") {
    http_response_code(404);
    exit;
}

try {
    // Same query as api-login-account-step-2.php, so the session gets the latest data from the database
    $sql = "SELECT users.user_pk, users.user_email, users.user_avatar_path, users.company_fk, users.user_authority,
                   companies.company_name, users.user_name
            FROM users
            JOIN companies ON companies.company_pk = users.company_fk
            WHERE users.user_pk = :user_pk AND users.user_deleted_at = 0";
    $stmt = $_db->prepare($sql);
    $stmt->execute([":user_pk" => dev_login_user_pk]);
    $user = $stmt->fetch();

    if (!$user) {
        throw new Exception("Dev-brugeren findes ikke i databasen", 400);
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

// Start from a clean session with a new id, like a real login
$_SESSION = [];
session_regenerate_id(true);

// Same keys as api-login-account-step-2.php
$_SESSION["user"] = [
    "user_pk"          => $user["user_pk"],
    "user_email"       => $user["user_email"],
    "user_avatar_path" => $user["user_avatar_path"],
    "company_fk"       => $user["company_fk"],
    "user_authority"   => (int) $user["user_authority"],
    "user_first_name"  => _first_name($user["user_name"]),
    "user_full_name"  => $user["user_name"],
    "company_name"     => $user["company_name"],
];

http_response_code(200);
?>
<browser mix-redirect="/"></browser>