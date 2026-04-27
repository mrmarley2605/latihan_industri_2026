<?php
session_start();
include "../config/database.php";

// check admin login
if(!isset($_SESSION['admin_id'])){
    echo "Sila login admin";
    exit();
}

// ambil data customer
$query = mysqli_query($conn, "SELECT * FROM customer");
?>

<!DOCTYPE html>
<html lang="ms">
	<head>
		<meta charset="UTF-8">
			<title>Urus Pelanggan</title>
			<link rel="stylesheet" href="../css/admin.css">
	</head>
	<body>
		<?php include "sidebar.php"; ?>
			<div class="main-content">
				<h2 class="title">Urus Pelanggan</h2>
			
				<div class="table-container">
					<!-- SEARCH -->
					<input type="text" id="search" placeholder="Search customer..." class="search-box">

						<!-- TABLE -->
						<table id="customerTable">
							<tr>
								<th>Nama</th>
								<th>Email</th>
								<th>Tindakan</th>
							</tr>

							<?php while($row = mysqli_fetch_assoc($query)) { ?>
							<tr>
								<td><?= $row['name']; ?></td>
								<td><?= $row['email']; ?></td>
								<td>
									<a class="btn-edit" href="edit_customer.php?id=<?= $row['id']; ?>">Sunting</a>
									<a class="btn-delete" href="delete_customer.php?id=<?= $row['id']; ?>" 
									onclick="return confirm('Betul nak delete customer ni?')">Padam</a>
								</td>
							</tr>
							<?php } ?>
						</table>
				</div>
			</div>

			<!-- SEARCH FUNCTION -->
			<script>
				document.getElementById("search").addEventListener("keyup", function() {
					let filter = this.value.toLowerCase();
					let rows = document.querySelectorAll("#customerTable tr");

					rows.forEach((row, index) => {
						if(index === 0) return;

						let text = row.innerText.toLowerCase();
						row.style.display = text.includes(filter) ? "" : "none";
					});
				});
			</script>
		<?php include "../footer.php"; ?>
	</body>
</html>