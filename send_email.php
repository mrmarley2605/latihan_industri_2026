<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/PHPMailer.php';
require 'src/SMTP.php';
require 'src/Exception.php';

$mail = new PHPMailer(true);

try {
    // SMTP
    $mail->isSMTP();
	
	$mail->SMTPOptions = array(
		'ssl' => array(
			'verify_peer' => false,
			'verify_peer_name' => false,
			'allow_self_signed' => true
		)
	);

    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    $mail->Username = 'almcatering.system@gmail.com'; // email awak
    $mail->Password = 'ggag ntip pqzn yqhe'; // app password

    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Sender
    $mail->setFrom('almcatering.system@gmail.com', 'ALM Catering');

    // Receiver (test dulu)
    $mail->addAddress('faizjaidi@gmail.com');

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Test Email System';
    $mail->Body = 'Email berjaya dihantar 🎉';

    $mail->send();
    echo "Email berjaya hantar!";
} catch (Exception $e) {
    echo "Error: " . $mail->ErrorInfo;
}
?>