<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

/* SET ADMIN MODE */
$_SESSION['admin'] = true;
?>

	<div class="sidebar">
		<h2>Halaman Utama Admin</h2>

			<a href="dashboard.php">Dashboard</a>
				<hr>
			<a href="add_menu.php">Tambah Menu</a>
				<hr>
			<a href="manage_orders.php">Urus Tempahan</a>
				<hr>
			<a href="pie_chart.php">Carta</a>
				<hr>
			<a href="manage_customers.php">Urus Pelanggan</a>
				<hr>
			<a href="customer_feedback.php">Maklum Balas Pelanggan</a>
				<hr>
			<a href="../logout.php">Log Keluar</a>
	</div>