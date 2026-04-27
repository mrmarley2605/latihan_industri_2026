<?php
session_start();
include "../config/database.php";

// check login admin
if(!isset($_SESSION['admin_id'])){
    echo "<script>
    alert('Sila login sebagai admin!');
    window.location.href='../admin_login.php';
    </script>";
    exit();
}

	// ambil id
	$id = $_GET['id'];

	// ambil data asal
	$stmt_get = $conn->prepare("SELECT * FROM customer WHERE id=?");
	$stmt_get->bind_param("i", $id);
	$stmt_get->execute();
	$data = $stmt_get->get_result()->fetch_assoc();

	// update data
	if(isset($_POST['update'])){
		$name = $_POST['name'];
		$email = $_POST['email'];

		$stmt_up = $conn->prepare("UPDATE customer SET name=?, email=? WHERE id=?");
		$stmt_up->bind_param("ssi", $name, $email, $id);
		$stmt_up->execute();

		echo "<script>
		alert('Customer berjaya diupdate!');
		window.location='manage_customers.php';
		</script>";
	}
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Edit Customer</title>
		<link rel="stylesheet" href="../css/admin.css">
	</head>

	<body>

		<?php include 'sidebar.php'; ?>
			<div class="main-content">
				<h2 class="title">Edit Customer</h2>
				
				<div class="table-container">
					<form method="POST">

							<input type="text" name="name" 
							value="<?= $data['name']; ?>" 
							class="search-box" 
							placeholder="Enter name" required>

							<input type="email" name="email" 
							value="<?= $data['email']; ?>" 
							class="search-box" 
							placeholder="Enter email" required>

						<button type="submit" name="update" class="btn green">
							Update Customer
						</button>
					</form>
				</div>
			</div>
	</body>
</html>