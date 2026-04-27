<?php
session_start();
include "../config/database.php";

if(!isset($_SESSION['admin_id'])){
    echo "<script>
    alert('Sila login sebagai admin!');
    window.location.href='../admin_login.php';
    </script>";
    exit();
}

$query = mysqli_query($conn, "SELECT * FROM contact ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Maklum Balas Pelanggan</title>
		<!-- ✅ GUNA CSS ADMIN -->
		<link rel="stylesheet" href="../css/admin.css">
	</head>

	<body>

		<?php include "sidebar.php"; ?>

			<!-- ✅ GUNA CLASS SAMA -->
			<div class="main-content">

				<h2>Maklum Balas Pelanggan</h2>

					<table border="1" cellpadding="10">
						<tr>
							<th>No</th>
							<th>Nama</th>
							<th>Email</th>
							<th>Telefon</th>
							<th>Jenis</th>
							<th>Mesej</th>
							<th>Tarikh</th>
						</tr>

					<?php $no=1; while($row = mysqli_fetch_assoc($query)) { ?>
						<tr>
							<td><?php echo $no++; ?></td>
							<td><?php echo $row['nama']; ?></td>
							<td><?php echo $row['email']; ?></td>
							<td><?php echo $row['telefon']; ?></td>
							<td><?php echo $row['jenis']; ?></td>
							<td><?php echo $row['mesej']; ?></td>
							<td><?php echo $row['tarikh']; ?></td>
						</tr>
					<?php } ?>
					</table>
			</div>
		<?php include "../footer.php"; ?>
	</body>
</html>