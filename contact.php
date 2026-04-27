<?php
session_start();
include "config/database.php";

/* ================= AMBIL DATA CUSTOMER ================= */
$user = null;

if(isset($_SESSION['customer_id'])){
    $customer_id = $_SESSION['customer_id'];

    $result = mysqli_query($conn, "SELECT * FROM customer WHERE id='$customer_id'");
    $user = mysqli_fetch_assoc($result);
}

/* ================= INSERT DATA ================= */
if(isset($_POST['hantar'])){

    if(!isset($_SESSION['customer_id'])){
        echo "<script>
        alert('Sila login dahulu!');
        window.location='login.php';
        </script>";
        exit();
    }

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telefon = $_POST['telefon'];
    $jenis = $_POST['jenis'];
    $mesej = $_POST['mesej'];

    $customer_id = $_SESSION['customer_id'];

    mysqli_query($conn, "INSERT INTO contact 
    (customer_id, nama, email, telefon, jenis, mesej) 
    VALUES 
    ('$customer_id','$nama','$email','$telefon','$jenis','$mesej')");

    echo "<script>
    alert('Berjaya dihantar!');
    window.location='contact.php';
    </script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Hubungi Kami</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body class="contact-page">
<?php include "navbar.php"; ?>

<div class="contact-wrapper">

    <div class="contact-hero">
        <h1>Hubungi Kami</h1>
        <p>
            Kami sedia membantu untuk sebarang pertanyaan tentang perkhidmatan katering kami.  
            Hubungi kami sekarang untuk mendapatkan quotation percuma!
        </p>
    </div>

    <div class="contact-container">

        <div class="contact-card">
            <h3>📞 Telefon</h3>
            <p>+019-440 5142</p>
            <span>9:00 pagi - 6:00 petang</span>
        </div>

        <div class="contact-card">
            <h3>💬 WhatsApp</h3>
            <p>Respon cepat melalui WhatsApp</p>
            <a href="https://wa.me/60194405142" class="btn" target="_blank">Chat WhatsApp</a>
        </div>

        <div class="contact-card">
            <h3>📧 E-mel</h3>
            <p>afiqlokman42@gmail.com</p>
        </div>

        <div class="contact-card">
            <h3>📍 Alamat</h3>
            <p>Lot 2931, Sebelah Taman Sura Indah</p>
        </div>

        <div class="contact-card">
            <h3>⏰ Waktu Operasi</h3>
            <p>Ahad - Jumaat: 9 pagi - 6 petang</p>
        </div>

    </div>

    <div class="contact-form">

        <form method="POST">

        <h2>Cadangan & Aduan</h2><br>

        <?php if(!$user){ ?>
            <p style="color:red;">Sila login untuk hantar mesej.</p>
        <?php } ?>

        <div>
            <label>Nama Penuh</label>
            <input type="text" name="nama" 
                   value="<?php echo $user ? $user['name'] : ''; ?>" 
                   <?php if($user) echo "readonly"; ?> required>
        </div>

        <div>
            <label>E-mel</label>
            <input type="email" name="email" 
                   value="<?php echo $user ? $user['email'] : ''; ?>" 
                   <?php if($user) echo "readonly"; ?> required>
        </div>

        <div>
            <label>No Telefon</label>
            <input type="text" name="telefon" 
                   value="<?php echo $user ? $user['phone'] : ''; ?>" 
                   <?php if($user) echo "readonly"; ?> required>
        </div>

        <div>
            <label>Jenis Mesej</label>
            <select name="jenis" required>
                <option value="">Pilih</option>
                <option value="Cadangan">Cadangan</option>
                <option value="Aduan">Aduan</option>
            </select>
        </div>

        <div class="full">
            <label>Mesej</label>
            <textarea name="mesej" required></textarea>
        </div>

        <!-- BUTTON FIX -->
        <button type="submit" name="hantar">
            Hantar
        </button>

        </form>

    </div>

</div>
	<?php include "footer.php"; ?>
</body>
</html>