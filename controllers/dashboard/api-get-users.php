<?php
//Get all users and their respective companydata, no matter if they´re deleted, sort by newest
require_once ROOT . "/config/db.php";

$user_pk = $_SESSION["user"]["user_pk"];

// get users with their company info (LEFT JOIN so users without a company still show)
$sql = "SELECT users.*, companies.*
        FROM users
        LEFT JOIN companies ON companies.company_pk = users.company_fk
        WHERE users.user_pk != :user_pk
        ORDER BY (users.user_authority = 0 AND users.user_deleted_at = 0) DESC, users.user_deleted_at ASC, companies.company_name ASC"; // LIMIT 6
$stmt = $_db->prepare($sql);
// don't show the logged in user
$stmt->execute([
    ":user_pk" => $user_pk,
]);
$users = $stmt->fetchAll();

// count the users waiting to be approved
$pending_count = 0;
foreach ($users as $user) {
    if ($user["user_authority"] == 0 && $user["user_deleted_at"] == 0) {
        $pending_count++;
    }
}
