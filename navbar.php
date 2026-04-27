<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<div class="navbar">

    <!-- NAMA COMPANY (KIRI SEKALI) -->
    <!--<span class="logo-text">ALM CATERING</span>-->

    <a href="/latihan_industri_2026_/index.php" class="<?= basename($_SERVER['PHP_SELF'])=='index.php' ? 'active' : '' ?>">Laman Utama</a>

    <a href="/latihan_industri_2026_/menu.php" class="<?= basename($_SERVER['PHP_SELF'])=='menu.php' ? 'active' : '' ?>">Menu</a>

    <!-- ORDER -->
    <a href="javascript:void(0)" onclick="checkOrder()">Tempahan</a>

    <!-- PAYMENT -->
    <a href="javascript:void(0)" onclick="checkPayment()">Pembayaran</a>
    
    <a href="/latihan_industri_2026_/contact.php" class="<?= basename($_SERVER['PHP_SELF'])=='contact.php' ? 'active' : '' ?>">Hubungi Kami</a>

    <a href="/latihan_industri_2026_/order_history.php" class="<?= basename($_SERVER['PHP_SELF'])=='order_history.php' ? 'active' : '' ?>">Sejarah</a>

    <?php if(isset($_SESSION['customer_id'])){ ?>
        <a href="/latihan_industri_2026_/logout.php">Log Keluar</a>
    <?php } else { ?>
        <a href="/latihan_industri_2026_/login.php">Log Masuk</a>
    <?php } ?>

</div>

<!-- POPUP -->
<?php include __DIR__ . "/popup.php"; ?>

<!-- SCRIPT (WAJIB ADA) -->
<script>
function checkOrder(){
    <?php if(isset($_SESSION['customer_id'])){ ?>
        document.getElementById("popupText").innerText = "Tekan OK untuk pergi ke page Order";
        document.getElementById("tempahanPopup").style.display = "flex";
    <?php } else { ?>
        window.location.href = "/latihan_industri_2026_/login.php";
    <?php } ?>
}

function checkPayment(){
    <?php if(isset($_SESSION['customer_id'])){ ?>
        document.getElementById("popupText").innerText = "Sila buat tempahan dahulu";
        document.getElementById("tempahanPopup").style.display = "flex";
    <?php } else { ?>
        window.location.href = "/latihan_industri_2026_/login.php";
    <?php } ?>
}
</script>