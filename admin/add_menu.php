<?php
include "../config/database.php";

if(isset($_POST['add']))
{

$name = $_POST['name'];
$price = $_POST['price'];
$description = $_POST['description'];

$image = $_FILES['image']['name'];
$temp = $_FILES['image']['tmp_name'];

move_uploaded_file($temp,"../images/".$image);

$sql = "INSERT INTO menu (package_name,price,description,image)
VALUES ('$name','$price','$description','$image')";

$conn->query($sql);

echo "Menu berjaya ditambah!";

}
?>

<!DOCTYPE html>
<html>

	<head>
		<title>Tambah Menu</title>
		<link rel="stylesheet" href="../css/admin.css">
	</head>
	<body>
		<?php include "sidebar.php"; ?>

		<div class="main-content">
			<h2 class="title">Tambah Menu</h2>

			<div class="add-menu-container">
				<form method="POST" enctype="multipart/form-data">
					<label>Nama Pakej</label>
					<input type="text" name="name" required>

					<label>Harga (RM)</label>
					<input type="number" name="price" step="0.01" required>

					<label>Deskripsi</label>
					<textarea name="description" required></textarea>

					<label>Upload Gambar</label>
					<input type="file" name="image" required>
					
					<button type="submit" name="add">Tambah Menu</button>
				</form>
			</div>
		</div>

		<?php include "../footer.php"; ?>
	</body>
</html>