<?php
session_start();
include "../config/database.php";

/* CHECK LOGIN */
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: ../login.php");
    exit();
}

	/* GET FILTER DATA */
	$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
	$from   = isset($_GET['from']) ? mysqli_real_escape_string($conn, $_GET['from']) : '';
	$to     = isset($_GET['to']) ? mysqli_real_escape_string($conn, $_GET['to']) : '';
	$sort   = isset($_GET['sort']) && $_GET['sort'] == 'ASC' ? 'ASC' : 'DESC';

	/* SQL BASE */
	$sql = "SELECT orders.*, menu.package_name, customer.name, customer.phone
			FROM orders
			LEFT JOIN menu ON orders.menu_id = menu.id
			LEFT JOIN customer ON orders.customer_id = customer.id
			WHERE 1=1";

	/* SEARCH */
	if(!empty($search)){
		$sql .= " AND (
			customer.name LIKE '%$search%' OR
			menu.package_name LIKE '%$search%' OR
			orders.city LIKE '%$search%'
		)";
	}

	/* DATE FILTER */
	if(!empty($from)){
		$sql .= " AND orders.event_date >= '$from'";
	}

	if(!empty($to)){
		$sql .= " AND orders.event_date <= '$to'";
	}

	/* SORT */
	$sql .= " ORDER BY orders.id DESC";

	$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Manage Orders</title>
		<link rel="stylesheet" href="../css/admin.css">
	</head>

	<body>

		<?php include "sidebar.php"; ?>

				<div class="main-content">

					<h2>Manage Orders</h2>

					<!-- 🔍 FILTER BOX -->
					<form method="GET" class="filter-box">

					<input type="text" name="search" placeholder="Search nama / pakej / bandar">

					<input type="date" name="from">
					<input type="date" name="to">

					<select name="sort">
						<option value="DESC">Newest</option>
						<option value="ASC">Oldest</option>
					</select>

					<button type="submit">Filter</button>
					<a href="manage_orders.php" class="reset-btn">Reset</a>

					</form>

					<div class="orders-container">
						<table>

							<tr id="order-<?php echo $row['id']; ?>">
								<th>ID</th>
								<th>Nama</th>
								<th>Nombor Telefon</th>
								<th>Pakej</th>
								<th>Pax</th>
								<th>Tarikh</th>
								<th>Bandar</th>
								<th>Status</th>
								<th>Resit</th>
							</tr>

						<?php while($row = $result->fetch_assoc()) { ?>

							<tr id="order-<?php echo $row['id']; ?>">
								<td><?php echo $row['id']; ?></td>
								<td><?php echo $row['name']; ?></td>
								<td><?php echo $row['phone']; ?></td>
								<td><?php echo $row['package_name']; ?></td>
								<td><?php echo $row['quantity']; ?></td>
								<td><?php echo $row['event_date']; ?></td>
								<td><?php echo $row['city']; ?></td>

								<td>
									<?php $status = isset($row['status_payment']) ? $row['status_payment'] : 'Pending';?>

									<?php if($status == "Paid"){ ?>
										<span class="status-badge confirmed">Sudah Dibayar</span>
									<?php } elseif($status == "Rejected"){ ?>
										<span class="status-badge rejected">Ditolak</span>
									<?php } else { ?>
										<span class="status-badge pending">Dalam Proses</span>
									<?php } ?>

								<br><br>
									<a href="view_order.php?id=<?php echo $row['id']; ?>" class="btn dark">👁</a>
									<a href="../payment/confirm_payment.php?id=<?php echo $row['id']; ?>" class="btn green">✔</a>
									<a href="../payment/reject_payment.php?id=<?php echo $row['id']; ?>" class="btn red">✖</a>
									<a href="delete_order.php?id=<?php echo $row['id']; ?>" class="btn outline">🗑</a>
								</td>

								<td>
									<?php if($row['receipt'] != ""){ ?>
										<a href="../payment/uploads/<?= $row['receipt']; ?>" target="_blank">
											Lihat
										</a>
									<?php } else { ?>
										Tiada
									<?php } ?>
								</td>
							</tr>

						<?php } ?>

						</table>
					</div>
				</div>
				
				<script>
					window.onload = function(){
						const urlParams = new URLSearchParams(window.location.search);
						const highlightId = urlParams.get('highlight');

						if(highlightId){
							const el = document.getElementById("order-" + highlightId);

							if(el){
								el.scrollIntoView({ behavior: "smooth", block: "center" });

								// 👉 tambah class animation
								el.classList.add("blink-smooth");
							}
						}
					}
				</script>
		<?php include "../footer.php"; ?>
	</body>
</html>