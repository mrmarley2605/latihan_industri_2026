<?php
include "../config/database.php";

$sql = "SELECT * FROM menu";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Manage Menu</title>
	</head>
	<body>
		<h2>Manage Menu</h2>

			<table border="1" cellpadding="10">
				<tr>
					<th>ID</th>
					<th>Nama Pakej</th>
					<th>Harga</th>
					<th>Action</th>
				</tr>
					<?php
						while($row = $result->fetch_assoc())
						{
					?>
				<tr>
					<td><?php echo $row['id']; ?></td>
					<td><?php echo $row['package_name']; ?></td>
					<td>RM <?php echo $row['price']; ?></td>
					<td>
						<a href="edit_menu.php?id=<?php echo $row['id']; ?>">Edit</a>
						|
						<a href="delete_menu.php?id=<?php echo $row['id']; ?>" 
						onclick="return confirm('Padam menu ini?')">Delete</a>
					</td>
				</tr>

				<?php
				}
				?>

			</table>

	</body>
</html>