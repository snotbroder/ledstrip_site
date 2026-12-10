<?php
//Get all users, no matter if they´re deleted, sort by newest
require_once ROOT . "/config/db.php";

$sql = "SELECT * FROM users ORDER BY user_created_at"; //ASC LIMIT 6
$stmt = $_db->prepare($sql);
$stmt->execute();
$users = $stmt->fetchAll();
