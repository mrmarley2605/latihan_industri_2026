<?php
session_start();
include "../config/database.php";

/* CHECK ADMIN */
if(!isset($_SESSION['admin_id'])){
	echo "<script>
	alert('Sila login sebagai admin!');
	window.location.href='../admin_login.php';
	</script>";
	exit();
}

/* FILTER TARIKH */
$condition = "";

	if(!empty($_GET['start_date']) && !empty($_GET['end_date'])){
		$start = $_GET['start_date'];
		$end = $_GET['end_date'];
		$condition = "AND event_date BETWEEN '$start' AND '$end'";
	}
	elseif(!empty($_GET['start_date'])){
		$start = $_GET['start_date'];
		$condition = "AND event_date = '$start'";
	}
	elseif(!empty($_GET['end_date'])){
		$end = $_GET['end_date'];
		$condition = "AND event_date = '$end'";
	}

/* DATA BAR CHART */
$chart_data = [];

$result = mysqli_query($conn, "
	SELECT event_date, COUNT(*) as total 
	FROM orders 
	WHERE 1=1 $condition
	GROUP BY event_date 
	ORDER BY event_date ASC
");

while($row = mysqli_fetch_assoc($result)){
	$chart_data[] = $row;
}

	/* DATA PIE CHART */
	$pending = mysqli_num_rows(mysqli_query($conn, 
	"SELECT * FROM orders WHERE LOWER(status_payment)='pending' $condition"));

	$approved = mysqli_num_rows(mysqli_query($conn, 
	"SELECT * FROM orders WHERE LOWER(status_payment)='paid' $condition"));

	$rejected = mysqli_num_rows(mysqli_query($conn, 
	"SELECT * FROM orders WHERE LOWER(status_payment)='rejected' $condition"));
?>

<!DOCTYPE html>
<html>
	<head>
		<title>Carta Tempahan</title>
		<link rel="stylesheet" href="../css/admin.css">

		<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
	</head>

	<body>

		<?php include "sidebar.php"; ?>

			<div class="main-content">

				<h2>Statistik Tempahan</h2>

					<form method="GET">
						<input type="date" name="start_date">
						<input type="date" name="end_date">
						<button type="submit">Filter</button>
					</form>

				<div style="display:flex; gap:40px; justify-content:center; align-items:flex-start; flex-wrap:wrap;">

					<div style="width:400px;">
						<canvas id="orderChart"></canvas>
					</div>
					<div style="width:500px;">
						<canvas id="barChart"></canvas>
					</div>
				</div>
				<a href="manage_orders.php" class="back">⬅ Back</a>
			</div>

		<script>
			/* ===== DATA DARI PHP (SAFE JSON) ===== */
			const labels = <?= json_encode(array_column($chart_data, 'event_date')) ?>;
			const values = <?= json_encode(array_column($chart_data, 'total')) ?>;

			/* ===== DONUT CHART ===== */
			const data = {
				labels: ['Dalam Proses', 'Sudah Dibayar', 'Ditolak'],
				datasets: [{
					data: [
						<?= ($pending == 0 && $approved == 0 && $rejected == 0) ? 1 : $pending ?>,
						<?= ($pending == 0 && $approved == 0 && $rejected == 0) ? 0 : $approved ?>,
						<?= ($pending == 0 && $approved == 0 && $rejected == 0) ? 0 : $rejected ?>
					],
					backgroundColor: ['#facc15', '#22c55e', '#ef4444'],
					cutout: '50%'
				}]
			};

			const config = {
				type: 'doughnut',
				data: data,
				options: {
					plugins: {
						legend: {
							labels: {
								color: 'white'
							}
						},
						tooltip: {
							callbacks: {
								label: function(context) {
									let label = context.label || '';
									let value = context.raw || 0;
									return label + ': ' + value + ' order';
								}
							}
						}
					}
				}
			};

			new Chart(
				document.getElementById('orderChart'),
				config
			);

			/* ===== BAR CHART ===== */
			const barData = {
				labels: labels,
				datasets: [{
					label: 'Tempahan Per Hari',
					data: values,
					backgroundColor: '#38bdf8'
				}]
			};

			const barConfig = {
				type: 'bar',
				data: barData,
				options: {
					plugins: {
						legend: {
							labels: {
								color: 'white'
							}
						}
					},
					scales: {
						x: {
							ticks: { color: 'white' }
						},
						y: {
							ticks: { color: 'white' }
						}
					}
				}
			};

			new Chart(
				document.getElementById('barChart'),
				barConfig
			);

		</script>
	
		<?php include "../footer.php"; ?>
	</body>
</html>