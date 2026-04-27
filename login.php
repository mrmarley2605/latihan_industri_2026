<?php
ob_start(); // 🔥 IMPORTANT

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include __DIR__ . "/config/database.php";

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $email = $_POST['email'];
    $password = $_POST['password'];

    /* ================= ADMIN LOGIN ================= */
    $stmt_admin = $conn->prepare("SELECT * FROM admin WHERE username=?");
    $stmt_admin->bind_param("s", $email);
    $stmt_admin->execute();
    $result_admin = $stmt_admin->get_result();

    if(!$result_admin){
        die("ERROR ADMIN: " . $conn->error);
    }

    if($result_admin->num_rows > 0){

        $row = $result_admin->fetch_assoc();

        if(password_verify($password, $row['password'])){

            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['role'] = "admin";

            header("Location: admin/dashboard.php");
            exit();
        }

        else if($password == $row['password']){

            $newHash = password_hash($password, PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE admin SET password='$newHash' WHERE id='".$row['id']."'");

            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['role'] = "admin";

            header("Location: admin/dashboard.php");
            exit();
        }

        else{
            $error = "Password admin salah!";
        }

    } else {

        /* ================= CUSTOMER LOGIN ================= */
        $stmt_cust = $conn->prepare("SELECT * FROM customer WHERE email=?");
        $stmt_cust->bind_param("s", $email);
        $stmt_cust->execute();
        $result = $stmt_cust->get_result();


        if(!$result){
            die("ERROR CUSTOMER: " . $conn->error);
        }

        if($result->num_rows > 0){

            $row = $result->fetch_assoc();

            if(password_verify($password, $row['password'])){

                $_SESSION['customer_id'] = $row['id'];
                $_SESSION['role'] = "customer";

                header("Location: index.php");
                exit();
            }

            else if($password == $row['password']){

                $newHash = password_hash($password, PASSWORD_DEFAULT);
                mysqli_query($conn, "UPDATE customer SET password='$newHash' WHERE id='".$row['id']."'");

                $_SESSION['customer_id'] = $row['id'];
                $_SESSION['role'] = "customer";

                header("Location: index.php");
                exit();
            }

            else{
                $error = "Password salah!";
            }

        } else {
            $error = "Email tidak dijumpai!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
	<head>
		<meta charset="UTF-8">
		<title>Login - Bento Catering</title>
		<link rel="stylesheet" href="css/style.css">
	</head>

	<body class="login-page">

		<div class="login-box">

			<h2>Selamat Datang 👋</h2>


			<p>Log Masuk untuk teruskan tempahan</p>

			<?php if($error != ""){ ?>
				<p style="color:red;"><?= $error; ?></p>
			<?php } ?>

			<form method="POST">

				<input type="text" name="email" placeholder="E-mel / Nama Pengguna" required>

				<div class="password-box">
					<input type="password" id="password" name="password" placeholder="Kata Laluan" required>
					<span class="toggle-eye" onclick="togglePassword()">👁</span>
				</div>

				<button type="submit">Log Masuk</button>

			</form>

			<div style="margin-top:15px;">
				<a href="signup.php">Daftar akaun</a> |
				<a href="forgot_password.php">Lupa Kata Laluan?</a><br><br>
				<a href="index.php">Kembali ke Laman Utama</a>
			</div>

		</div>


		<script>
			function togglePassword() {
				var input = document.getElementById("password");

				if (input.type === "password") {
					input.type = "text";
				} else {
					input.type = "password";
				}
			}
		</script>
		
		<?php include "footer.php"; ?>
	</body>
</html>