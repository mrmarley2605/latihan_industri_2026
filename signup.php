<?php
include "config/database.php";

if(isset($_POST['signup']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
	$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // OPTIONAL: hash password (lebih selamat)
    // $password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO customer (name, email, phone, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $password);

    if($stmt->execute()){
        // redirect ke login bila berjaya
        header("Location: login.php");
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
	<head>
		<meta charset="UTF-8">
		<title>Signup - Bento Catering</title>
		<link rel="stylesheet" href="css/style.css">
	</head>

	<body class="signup-page">

	<div class="login-wrapper">

		<form class="login-box" method="POST">

			<h2>Daftar Akaun 📝</h2>
				<p class="subtitle">Isi maklumat untuk create akaun</p>

					<!-- ERROR MESSAGE -->
					<?php if(isset($error)){ ?>
						<p style="color:red;"><?php echo $error; ?></p>
					<?php } ?>

						<label>Nama</label>
						<input type="text" name="name" required>

						<label>Email</label>
						<input type="email" name="email" required>

						<label>Phone</label>
						<input type="text" name="phone" required>

						<label>Password</label>
						<input type="password" name="password" required>

				<button type="submit" name="signup">Signup</button>

			<div class="extra-links">
				<a href="login.php">Dah ada akaun? Login</a>
			</div>
		</form>
	</div>
	<?php include "footer.php"; ?>
</body>
</html>