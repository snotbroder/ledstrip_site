<?php
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/_.php";

define("login_max_attempts", 5);
define("login_code_lifetime_seconds", 10 * 60); // the code works for 10 minutes

try {
    if (!isset($_SESSION["login_user_pk"])) {
        throw new Exception("Din session er udløbet, log venligst ind igen", 400);
    }
    if ($_SESSION["login_attempts"] >= login_max_attempts) {
        throw new Exception("For mange forkerte forsøg. Bed om en ny kode", 400);
    }
    if (time() - $_SESSION["login_last_sent_at"] > login_code_lifetime_seconds) {
        throw new Exception("Koden er udløbet. Bed om en ny kode", 400);
    }

    $user_verify_code = _validate_digits("user_verify_code", "Koden", 6, 6);

    // The contact person's name and the company name are shown in the header
    $sql = "SELECT users.user_pk, users.user_email, users.user_avatar_path, users.company_fk, users.user_authority, users.user_verify_code,
                   companies.company_name, users.user_name
            FROM users
            JOIN companies ON companies.company_pk = users.company_fk
            WHERE users.user_pk = :user_pk AND users.user_deleted_at = 0";
    $stmt = $_db->prepare($sql);
    $stmt->execute([":user_pk" => $_SESSION["login_user_pk"]]);
    $user = $stmt->fetch();

    if (!$user) {
        throw new Exception("Brugeren findes ikke, log venligst ind igen", 400);
    }

    // hash_equals compares in constant time, so the response time doesn't reveal how many digits were right
    if (!hash_equals($user["user_verify_code"], $user_verify_code)) {
        $_SESSION["login_attempts"]++;
        $attempts_left = login_max_attempts - $_SESSION["login_attempts"];
        throw new Exception("Forkert kode, du har $attempts_left forsøg tilbage", 400);
    }
} catch (PDOException $e) {
    error_log("api-login-account-step-2: " . $e->getMessage());
    http_response_code(500);
    $message = "Koden kunne ikke bekræftes, prøv igen";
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

unset(
    $_SESSION["login_user_pk"],
    $_SESSION["login_user_email"],
    $_SESSION["login_attempts"],
    $_SESSION["login_resends"],
    $_SESSION["login_last_sent_at"]
);

// New session id on login, so an old (possibly stolen) session id can't be used to act as this user
session_regenerate_id(true);

// The user is now logged in. Check isset($_SESSION["user"]) on pages that need a login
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