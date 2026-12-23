<?php
require_once ROOT . "/config/db.php";
require_once ROOT . "/config/_.php";
require_once ROOT . "/config/mail.php";

define("verify_max_attempts", 5);

try {
    if (!isset($_SESSION["verify_user_pk"])) {
        throw new Exception("Din session er udløbet, start venligst forfra", 400);
    }
    if ($_SESSION["verify_attempts"] >= verify_max_attempts) {
        throw new Exception("For mange forkerte forsøg. Bed om en ny kode", 400);
    }

    $user_verify_code = _validate_digits("user_verify_code", "Bekræftelseskoden", 6, 6);

    $sql = "SELECT user_verify_code FROM users WHERE user_pk = :user_pk AND user_verified_at = 0 AND user_deleted_at = 0";
    $stmt = $_db->prepare($sql);
    $stmt->execute([":user_pk" => $_SESSION["verify_user_pk"]]);
    $user = $stmt->fetch();

    if (!$user) {
        throw new Exception("Brugeren findes ikke eller er allerede bekræftet", 400);
    }

    // hash_equals compares in constant time, so the response time doesn't reveal how many digits were right
    if (!hash_equals($user["user_verify_code"], $user_verify_code)) {
        $_SESSION["verify_attempts"]++;
        $attempts_left = verify_max_attempts - $_SESSION["verify_attempts"];
        throw new Exception("Forkert kode, du har $attempts_left forsøg tilbage", 400);
    }

    $sql = "UPDATE users SET user_verified_at = :user_verified_at WHERE user_pk = :user_pk";
    $stmt = $_db->prepare($sql);
    $stmt->execute([
        ":user_verified_at" => time(),
        ":user_pk" => $_SESSION["verify_user_pk"],
    ]);
} catch (PDOException $e) {
    error_log("api-create-account-step-3: " . $e->getMessage());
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
// Saving this for the "approve user" email to admin/employee
$new_user_pk = $_SESSION["verify_user_pk"];

unset(
    $_SESSION["verify_user_pk"],
    $_SESSION["verify_user_email"],
    $_SESSION["verify_attempts"],
    $_SESSION["verify_resends"],
    $_SESSION["verify_last_sent_at"]
);

http_response_code(200);
$message = "Ansøgning sendt";

// Got help from Claude
// Send email to all employees/admins that a new account awaits approval
// If the mail fails the account is still created, so we only log the error
try {
    // The new user with their company
    $sql = "SELECT users.user_name, users.user_email, companies.company_name, companies.company_cvr
            FROM users
            JOIN companies ON companies.company_pk = users.company_fk
            WHERE users.user_pk = :user_pk";
    $stmt = $_db->prepare($sql);
    $stmt->execute([":user_pk" => $new_user_pk]);
    $new_user = $stmt->fetch();

    // Everyone who can approve users
    $sql = "SELECT user_email FROM users
            WHERE user_authority >= :authority AND user_deleted_at = 0";
    $stmt = $_db->prepare($sql);
    $stmt->execute([":authority" => user_authority_employee]);
    $employees = $stmt->fetchAll();

    ob_start();
    require ROOT . "/views/emails/email-approve-new-user.php";
    $html_body = ob_get_clean();

    foreach ($employees as $employee) {
        _send_mail($employee["user_email"], "Ny bruger afventer godkendelse", $html_body);
    }
} catch (Exception $e) {
    error_log("api-create-account-step-3 (mail): " . $e->getMessage());
}

// Send email to the new user that their application is received
try {
    $first_name = _first_name($new_user["user_name"] ?? "");

    ob_start();
    require ROOT . "/views/emails/email-account-application-recieved.php";
    $html_body = ob_get_clean();
    _send_mail($new_user["user_email"], "Vi har modtaget din ansøgning", $html_body);
} catch (Exception $e) {
    error_log("api-create-account-step-3 (mail to user): " . $e->getMessage());
}
?>
<browser mix-update="#create-account">
    <?php require_once ROOT . "/views/components/_create-account-step-4.php" ?>
</browser>

<browser mix-function="animate_step">#create-account</browser>

<browser mix-update="#toast">
    <?php require_once ROOT . "/views/components/__toast_success.php" ?>
</browser>