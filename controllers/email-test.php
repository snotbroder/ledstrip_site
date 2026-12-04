<?php
require_once ROOT . "/config/mail.php";

$email = "jorislolking@gmail.com";
$name = "Joris";

// Capture the template's output as a string instead of printing it
ob_start();
require ROOT . "/views/emails/email-test.php";
$html_body = ob_get_clean();

try {
    _send_mail($email, "Email test", $html_body);
} catch (Exception $e) {
    echo ($e);
}
