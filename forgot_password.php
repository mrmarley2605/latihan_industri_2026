<?php
include "config/database.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/PHPMailer.php';
require 'src/SMTP.php';
require 'src/Exception.php';

if(isset($_POST['reset'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // check email wujud
    $check = mysqli_query($conn, "SELECT * FROM customer WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        // link reset
        $reset_link = "http://localhost/latihan_industri_2026_/reset_password.php?email=$email";

        $mail = new PHPMailer(true);

        try{
            $mail->isSMTP();

            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'almcatering.system@gmail.com';
            $mail->Password   = 'ggag ntip pqzn yqhe'; // ← tukar sini
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('almcatering.system@gmail.com', 'ALM Catering');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Reset Password';

            $mail->Body = "
                <h2>Reset Password</h2>
                <p>Klik button di bawah:</p>
                <a href='$reset_link' style='padding:10px 20px;background:#16a34a;color:white;text-decoration:none;border-radius:5px;'>Reset Password</a>
            ";

            $mail->send();

            echo "<script>alert('Link reset dihantar ke email!');</script>";

        } catch (Exception $e){
            echo "Error: {$mail->ErrorInfo}";
        }

    } else {
        echo "<script>alert('Email tidak dijumpai');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Forgot Password</title>
		<link rel="stylesheet" href="css/style.css">
	</head>
	<body>
		<div class="form-container">

			<h2>Lupa Password</h2>
					<form method="POST">
						<label>Email</label>
						<input type="email" name="email" required>
						<button type="submit" name="reset">Hantar Link Reset</button>
					</form><br>
					
				<p style="text-align:center;">
					<a href="login.php">Kembali ke Login</a>
				</p>
		</div>
	<?php include "footer.php"; ?>
</body>
</html>