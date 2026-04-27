<?php
session_start();
include "../config/database.php";

/* CHECK LOGIN */
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: ../login.php");
    exit();
}

/* CHECK ID */
if(!isset($_GET['id'])){
    echo "Order tidak dijumpai";
    exit();
}

$id = $_GET['id'];

/* GET ORDER */
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if(!$order){
    echo "Order tidak wujud";
    exit();
}
?>

<!DOCTYPE html>
<html>
	<head>
		<title>View Order</title>
		<link rel="stylesheet" href="../css/admin.css">
	</head>

	<body>
		<div class="admin-container">

			<?php include "sidebar.php"; ?>

				<div class="main-content">
					<div class="container">
						<div class="order-card">
							<div class="order-header">
								<div>
									<div class="order-title">📄 Detail Order</div>
									<div class="order-sub">Order ID: #<?php echo $order['id']; ?></div>
								</div>
								<span class="status">Paid</span>
							</div>
							
				<div class="order-section">
					<div class="section-title">Maklumat Customer</div>

						<div class="order-grid">
							<div class="label">Nama</div>
								<div class="value"><?php echo $order['name'] ?? '-'; ?></div>
									<div class="label">Alamat</div>
									<div class="value"><?php echo $order['address']; ?></div>

									<div class="label">Bandar</div>
									<div class="value"><?php echo $order['city']; ?></div>

									<div class="label">Poskod</div>
									<div class="value"><?php echo $order['postcode']; ?></div>

									<div class="label">Negeri</div>
									<div class="value"><?php echo $order['state']; ?></div>
						</div>

				</div>

				<div class="order-section">

					<div class="section-title">Maklumat Tempahan</div>

						<div class="order-grid">
							<div class="label">Kuantiti</div>
							<div class="value"><?php echo $order['quantity']; ?></div>

							<div class="label">Tarikh</div>
							<div class="value"><?php echo $order['event_date']; ?></div>

							<div class="label">Harga</div>
							<div class="value">RM <?php echo $order['price']; ?></div>

							<div class="label">Jumlah</div>
							<div class="value highlight">RM <?php echo $order['total']; ?></div>
						</div>
				</div>

				<div class="order-section">

					<div class="section-title">Pembayaran</div>

						<div class="order-grid">
							<div class="label">Kaedah</div>
							<div class="value">-</div>

							<div class="label">Resit</div>
								<div class="value receipt">
									<?php if(!empty($order['receipt'])){ ?>
										<img src="../uploads/<?php echo $order['receipt']; ?>" onclick="window.open(this.src)">
									<?php } else { ?>
										Tiada resit
									<?php } ?>
								</div>
						</div>

				</div>
				</div>
					</div>
				</div>
		</div>

	</body>
</html>