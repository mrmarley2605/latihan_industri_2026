<?php
include "../config/database.php";

$id = $_GET['id'];

$sql = "SELECT * FROM menu WHERE id='$id'";
$result = $conn->query($sql);
$data = $result->fetch_assoc();

if(isset($_POST['update']))
{

$name = $_POST['name'];
$price = $_POST['price'];
$description = $_POST['description'];

$sql = "UPDATE menu SET
package_name='$name',
price='$price',
description='$description'
WHERE id='$id'";

$conn->query($sql);

echo "Menu berjaya diupdate!";

}
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Edit Menu</title>
	</head>
	<body>
		<h2>Edit Menu</h2>

			<form method="POST">
					Nama Pakej<br>
					<input type="text" name="name" value="<?php echo $data['package_name']; ?>"><br><br>

					Harga<br>
					<input type="text" name="price" value="<?php echo $data['price']; ?>"><br><br>

					Description<br>
					<textarea name="description"><?php echo $data['description']; ?></textarea><br><br>

				<button type="submit" name="update">Update</button>
			</form>
	</body>
</html>