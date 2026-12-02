<?php

require_once ROOT . "/libs/PHPMailer/Exception.php";
require_once ROOT . "/libs/PHPMailer/PHPMailer.php";
require_once ROOT . "/libs/PHPMailer/SMTP.php";

use PHPMailer\PHPMailer\PHPMailer;

// ##############################
// Sends an HTML mail through the SMTP account set in .env
// Throws PHPMailer\PHPMailer\Exception if sending fails, so wrap calls in try/catch
function _send_mail($to, $subject, $html_body)
{
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->CharSet = PHPMailer::CHARSET_UTF8;

    $mail->Host = getenv("SMTP_HOST");
    $mail->Port = (int) getenv("SMTP_PORT");
    $mail->SMTPAuth = true;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Username = getenv("SMTP_USERNAME");
    $mail->Password = getenv("SMTP_PASSWORD");

    // Gmail only allows sending from the account you log in with
    $mail->setFrom(getenv("SMTP_USERNAME"), getenv("MAIL_FROM_NAME") ?: "Ledstrip");
    $mail->addAddress($to);

    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $html_body;
    $mail->AltBody = trim(strip_tags($html_body)); // plain-text fallback for mail clients without HTML

    $mail->send();
}
