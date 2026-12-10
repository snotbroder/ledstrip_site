<?php
//Get all users and their respective companydata, no matter if they´re deleted, sort by newest
require_once ROOT . "/config/db.php";

$user_pk = $_SESSION["user"]["user_pk"];

// Each user row also gets the columns of the company it belongs to
// LEFT JOIN so users without a company are still included
$sql = "SELECT users.*, companies.*
        FROM users
        LEFT JOIN companies ON companies.company_pk = users.company_fk
        WHERE users.user_pk != :user_pk
        ORDER BY (users.user_authority = 0 AND users.user_deleted_at = 0) DESC, users.user_deleted_at ASC, companies.company_name ASC"; // LIMIT 6
$stmt = $_db->prepare($sql);
// Leave out the logged in user, so you can't edit yourself from the list
$stmt->execute([
    ":user_pk" => $user_pk,
]);
$users = $stmt->fetchAll();

// Count users waiting for manual approval, shown above the list
$pending_count = 0;
foreach ($users as $user) {
    if ($user["user_authority"] == 0 && $user["user_deleted_at"] == 0) {
        $pending_count++;
    }
}
