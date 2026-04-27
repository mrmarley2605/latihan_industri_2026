<?php
session_start();
include "config/database.php";
include "navbar.php";

/* CHECK LOGIN */
if(!isset($_SESSION['customer_id'])){
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];

/* AMBIL DATA ORDER */
$query = mysqli_query($conn, "
SELECT orders.*, menu.package_name 
FROM orders 
JOIN menu ON orders.menu_id = menu.id
WHERE orders.customer_id = '$customer_id'
AND orders.status_payment = 'Paid'
ORDER BY orders.id DESC
");
?>

<!DOCTYPE html>
<html lang="ms">
	<head>
		<meta charset="UTF-8">
		<title>ALM Catering</title>
		<link rel="stylesheet" href="css/style.css">
	</head>

<body class="history-page">

	<h2 class="history-title">Sejarah Tempahan</h2>

		<table class="history-table">
			<tr>
				<th>Menu</th>
				<th>Kuantiti</th>
				<th>Tarikh</th>
				<th>Masa</th> <!-- tambah sini -->
				<th>Harga (RM)</th>
				<th>Total (RM)</th>
				<th>Status</th>
			</tr>

			<?php while($row = mysqli_fetch_assoc($query)){ ?>

			<tr>
				<td><?php echo $row['package_name']; ?></td>
				<td><?php echo $row['quantity']; ?></td>
				<td><?php echo $row['event_date']; ?></td>

				<!-- MASA SAHAJA -->
				<td><?php echo date("h:i A", strtotime($row['event_time'])); ?></td>

				<td>
					<?php 
					if($row['price'] != NULL){
						echo "RM " . number_format($row['price'],2);
					} else {
						echo "RM";
					}
					?>
				</td>

				<td>
					<?php 
						if($row['total'] != NULL){
							echo "RM " . number_format($row['total'],2);
						} else {
							echo "RM";
						}
					?>
				</td>

				<td>
					<?php 
						if($row['status_payment'] == "Paid"){
							echo "<span class='status paid'>Sudah Dibayar</span>";
						} 
						else {
							echo "<span class='status pending'>Dalam Proses</span>";
						}
					?>
				</td>
			</tr>

			<?php } ?>
		</table>
	</div>

		<?php include "footer.php"; ?>
</body>
</html>