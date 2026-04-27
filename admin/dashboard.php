<?php
session_start();
include "../config/database.php";

/* CHECK LOGIN */
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: ../login.php");
    exit();
}

	/* TOTAL ORDERS */
	$total = $conn->query("SELECT COUNT(*) as total FROM orders");
	$total_data = $total->fetch_assoc();
	$total_orders = $total_data['total'];

	/* PENDING */
	$pending = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status_payment='Pending'");
	$pending_data = $pending->fetch_assoc();
	$pending_orders = $pending_data['total'];

	/* NAK TAMBAH TOTAL REVENUE KAT SINI / TOTAL REVENUE (yang dah bayar sahaja) */
	$revenue = $conn->query("
	SELECT SUM(total) as total 
	FROM orders 
	WHERE status_payment='Paid'
	");

	$revenue_data = $revenue->fetch_assoc();
	$total_revenue = $revenue_data['total'] ?? 0;




	/* PAID */
	$paid = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status_payment='Paid'");
	$paid_data = $paid->fetch_assoc();
	$paid_orders = $paid_data['total'];

	/* REJECTED */
	$rejected = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status_payment='Rejected'");
	$rejected_data = $rejected->fetch_assoc();
	$rejected_orders = $rejected_data['total'];

	/* RECENT ORDERS */
	$recent = $conn->query("
	SELECT orders.*, customer.name, menu.package_name
	FROM orders
	JOIN customer ON orders.customer_id = customer.id
	JOIN menu ON orders.menu_id = menu.id
	ORDER BY orders.id DESC
	LIMIT 5
	");
?>

<!DOCTYPE html>
<html lang="ms">
	<head>
		<meta charset="UTF-8">
			<title>Admin Dashboard</title>
			<link rel="stylesheet" href="../css/admin.css">
	</head>

	<body>
		<?php include "sidebar.php"; ?>
			<div class="main-content">

			<h2 class="title">Dashboard</h2>

				<!------------------------------ CARDS ------------------------------>
				<div class="dashboard-cards">

					<div class="card">
						<h3>Jumlah Tempahan</h3>
						<p><?php echo $total_orders; ?></p>
					</div>

					<div class="card">
						<h3>Dalam Proses</h3>
						<p><?php echo $pending_orders; ?></p>
					</div>

					<div class="card">
						<h3>Sudah Dibayar</h3>
						<p><?php echo $paid_orders; ?></p>
					</div>

					<div class="card">
						<h3>Ditolak</h3>
						<p style="color:#ef4444;">
							<?php echo $rejected_orders; ?>
						</p>
					</div>

					<div class="card">
						<h3>Jumlah Keseluruhan</h3>
						<p style="color:#22c55e;">
							RM <?php echo number_format($total_revenue, 2); ?>
						</p>
					</div>
				</div>

			<!-- RECENT -->
			<h2 class="title">Tempahan Terkini</h2>

				<table>
						<tr>
							<th>Name</th>
							<th>Package</th>
							<th>Quantity</th>
							<th>Date</th>
							<th>Status</th>
							<th>Action</th>
						</tr>

					<?php while($row = $recent->fetch_assoc()){ ?>

						<tr>
							<td><?php echo $row['name']; ?></td>
							<td><?php echo $row['package_name']; ?></td>
							<td><?php echo $row['quantity']; ?></td>
							<td><?php echo $row['event_date']; ?></td>

							<td>
								<?php 
									$status = isset($row['status_payment']) ? $row['status_payment'] : 'Pending';

										if($status == "Paid"){
											echo "<span class='status-badge confirmed'>Paid</span>";
										} elseif($status == "Rejected"){
											echo "<span class='status-badge rejected'>Rejected</span>";
										} else {
											echo "<span class='status-badge pending'>Pending</span>";
										}
								?>
							</td>

						<!-- TEST JE DULU -->
								<td>
									<a href="manage_orders.php?highlight=<?php echo $row['id']; ?>">
										View Details
									</a>		
								</td>
						</tr>
					<?php } ?>
				</table>
			</div>
	</body>
</html>