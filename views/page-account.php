<?php

// The page always shows the logged in user's own account (from the session),
// so there is no user_pk in the url that could be changed to someone else's
if (!isset($_SESSION["user"])) {
    header("Location: /log-ind");
    exit;
}

$title = "Konto";
require_once ROOT . "/views/components/_header.php";

?>

<h1>Konto</h1>
<?php
require_once ROOT . "/views/components/_footer.php";
