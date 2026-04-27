<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menu - Bento Catering</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="menu-page">

<!-- POPUP ERROR -->
<?php if(isset($_GET['error'])): ?>
<div class="popup-overlay" id="popup">
    <div class="popup-box">
        <p>Sila pilih menu dahulu!</p>
        <button onclick="tutupPopup()">OK</button>
    </div>
</div>

<script>
window.onload = function(){
    document.getElementById("popup").style.display = "flex";
}

function tutupPopup(){
    document.getElementById("popup").style.display = "none";
}
</script>
<?php endif; ?>

<!-- NAVBAR -->
<?php include "navbar.php"; ?>

<h2 class="menu-title">Menu Kami</h2>

	<!-- 🔥 FORM BESAR (PENTING) -->
	<form method="POST" action="add_to_cart.php">

		<div class="menu-container">

			<!-- PAKEJ A -->
			<div class="menu-card">
				<img src="images/pakejA.jpg" class="menu-img">
				<div class="menu-info">
					<h3>Pakej A</h3>
					<p>Nasi Minyak + Nasi Putih + Gulai Daging + Ayam Masak Merah + Acar + Sayur Labu + Sambal + Air Kordial</p>
					<div class="price">RM 10</div>

					<label class="select-btn">
						<input type="checkbox" name="menu[]" value="1">
						<span>Pilih</span>
					</label>
				</div>
			</div>

			<!-- PAKEJ B -->
			<div class="menu-card">
				<img src="images/pakejB.jpg" class="menu-img">
				<div class="menu-info">
					<h3>Pakej B</h3>
					<p>Nasi Beriyani + Nasi Putih + Daging Masak Hitam + Ayam Masak Merah + Acar + Dalca</p>
					<div class="price">RM 10</div>

					<label class="select-btn">
						<input type="checkbox" name="menu[]" value="2">
						<span>Pilih</span>
					</label>
				</div>
			</div>

			<!-- PAKEJ C -->
			<div class="menu-card">
				<img src="images/pakejC.jpeg" class="menu-img">
				<div class="menu-info">
					<h3>Pakej C</h3>
					<p>Nasi Minyak + Nasi Putih + Gulai Daging + Ayam Masak Merah + Sambal Belacan + Ikan Kering</p>
					<div class="price">RM 12</div>

					<label class="select-btn">
						<input type="checkbox" name="menu[]" value="3">
						<span>Pilih</span>
					</label>
				</div>
			</div>

		</div>

	<!-- BUTTON TERUSKAN -->
		<div class="order-btn-container">
			<button type="submit" class="order-btn">Teruskan</button>
		</div>

	</form>
		<?php include "footer.php"; ?>
</body>
</html>