<?php
session_start();

/* ===== TEST MODE (BUANG NANTI) ===== */
if(!isset($_SESSION['order_details'])){
    $_SESSION['order_details'] = [
        'items' => [
            ['menu_id' => 1, 'quantity' => 2]
        ],
        'event_date' => '2026-01-01',
        'address' => 'Test Address',
        'city' => 'KL',
        'postcode' => '50000',
        'state' => 'Selangor'
    ];
}
?>

<?php
session_start();
include "../config/database.php";

/* ================= CHECK LOGIN ================= */
if(!isset($_SESSION['customer_id'])) {
    echo "<!DOCTYPE html>
    <html lang='ms'>
    <head>
        <meta charset='UTF-8'>
        <title>Login Required - Bento Catering</title>
    </head>
    <body>
        <div>
            <h3>Sila login dahulu!</h3>
            <button onclick=\"window.location.href='/latihan_industri_2026/login.php'\">OK</button>
        </div>
    </body>
    </html>";
    exit();
}

/* ================= CHECK ORDER ================= */
if(!isset($_GET['order_id'])){
    echo "<script>
    alert('Sila buat tempahan dahulu!');
    window.location.href='/latihan_industri_2026/menu.php';
    </script>";
    exit();
}

$order_id = intval($_GET['order_id']);
$customer_id = $_SESSION['customer_id'];

/* ================= AMBIL ORDER ================= */
$main = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT * FROM orders WHERE id='$order_id'
"));

if(!$main){
    echo "<script>
    alert('Sila buat tempahan dahulu!');
    window.location.href='/latihan_industri_2026/menu.php';
    </script>";
    exit();
}

$query = mysqli_query($conn, "
SELECT orders.*, menu.package_name, customer.name, customer.phone
FROM orders
LEFT JOIN menu ON orders.menu_id = menu.id
LEFT JOIN customer ON orders.customer_id = customer.id
WHERE 
orders.customer_id = '{$main['customer_id']}'
AND orders.event_date = '{$main['event_date']}'
AND orders.address = '{$main['address']}'
AND orders.city = '{$main['city']}'
AND orders.state = '{$main['state']}'
ORDER BY orders.id ASC
");

$orders = [];
$total_all = 0;

while($row = mysqli_fetch_assoc($query)){
    $orders[] = $row;
    $total_all += $row['total'];
}

include "../navbar.php";

/* ================= PAYMENT ================= */
if(isset($_POST['pay_btn'])){

    $payment_method = $_POST['payment_method'];

    foreach($orders as $o){
        $id = $o['id'];
        mysqli_query($conn, "UPDATE orders SET payment_method='$payment_method' WHERE id='$id'");
    }

    if($payment_method == "toyyibpay"){
        header("Location: create_bill.php?order_id=$order_id");
        exit();
    }

    if($payment_method == "qr" || $payment_method == "bank"){

        if(isset($_FILES['receipt']) && $_FILES['receipt']['name'] != ""){

            $file = $_FILES['receipt']['name'];
            $tmp  = $_FILES['receipt']['tmp_name'];

            $new_name = time() . "_" . $file;
            $folder = __DIR__ . "/uploads/" . $new_name;

            if(!is_dir(__DIR__ . "/uploads")){
                mkdir(__DIR__ . "/uploads");
            }

            if(move_uploaded_file($tmp, $folder)){

                foreach($orders as $o){
                    $id = $o['id'];
                    mysqli_query($conn, "
                    UPDATE orders 
                    SET receipt='$new_name', status_payment='Pending' 
                    WHERE id='$id'
                    ");
                }

                echo "<script>
                alert('Resit berjaya dihantar!');
                window.location.href='/latihan_industri_2026/order_history.php';
                </script>";

            }else{
                echo "UPLOAD GAGAL";
            }

        }else{
            echo "<script>alert('Sila upload resit!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
	<head>
		<meta charset="UTF-8">
		<title>Pembayaran - Bento Catering</title>
	<link rel="stylesheet" href="../css/style.css">

		<style>
			body{
				background: #fff1f2;
				color: #881337;
				font-family: Arial;
				padding-bottom: 50px;
			}

			h2{
				text-align:center;
				margin-top:20px;
				color: #e11d48;
			}

			.payment-container{
				max-width:900px;
				margin:30px auto;
				background: #ffffff;
				padding:25px;
				border-radius:15px;
				border: 1px solid #fecdd3;
				box-shadow: 0 10px 15px -3px rgba(225, 29, 72, 0.1);
			}

			/* GRID */
			.payment-form-group{
				display:flex;
				gap:20px;
				margin-bottom:15px;
			}

			.payment-form-group div{
				flex:1;
			}

			/* INPUT */
			input{
				width:100%;
				padding:10px;
				border-radius:8px;
				border: 1px solid #fecdd3;
				background: #fff1f2;
				color: #881337;
			}

			/* SUMMARY */
			.order-summary{
				background: #fff1f2;
				border-radius:10px;
				padding:15px;
				margin-top:10px;
			}

			.order-row{
				display:flex;
				justify-content:space-between;
				padding:10px 0;
				border-bottom: 1px solid #fecdd3;
			}

			.order-row:last-child{
				border-bottom:none;
			}

			.qty{
				color: #e11d48;
				font-weight:bold;
			}

			.total-box{
				margin-top:15px;
				text-align:right;
			}

			/* BUTTON */
			.edit-btn{
				display:inline-block;
				margin-top:8px;
				padding:8px 15px;
				background: #fb7185;
				color:white;
				border-radius:8px;
				text-decoration:none;
			}

			.payment-btn{
				margin-top:20px;
				width:100%;
				padding:12px;
				background: #e11d48;
				border:none;
				color:white;
				border-radius:10px;
				cursor:pointer;
			}

			.payment-btn:hover{
				background: #fb7185;
			}
		</style>
	</head>
	<body>
		<h2>Pembayaran</h2>
		<div class="payment-container">

			<div class="payment-form-group">
				<div>
					<label>Nama Pelanggan</label>
					<input type="text" value="<?= $orders[0]['name']; ?>" readonly>
				</div>

				<div>
					<label>No Telefon</label>
					<input type="text" value="<?= $orders[0]['phone']; ?>" readonly>
				</div>
			</div>

			<div>
				<label>Ringkasan Tempahan</label>
					<div class="order-summary">
						<?php foreach($orders as $o): ?>
							<div class="order-row">
								<span><?= $o['package_name']; ?></span>
								<span class="qty"><?= $o['quantity']; ?> set</span>
							</div>
						<?php endforeach; ?>
					</div>

				<div class="total-box">
					<h3>Jumlah : RM <?= number_format($total_all,2); ?></h3>
					<a href="../order.php?edit=1" class="edit-btn">Edit Tempahan</a>
				</div>
			</div>

			<div class="payment-form-group">
				<div>
					<label>Tarikh Event</label>
					<input type="text" value="<?= $orders[0]['event_date']; ?>" readonly>
				</div>

				<div>
					<label>Alamat</label>
					<input type="text" value="<?= $orders[0]['address']; ?>" readonly>
				</div>
			</div>

			<div class="payment-form-group">
				<div>
					<label>Bandar</label>
					<input type="text" value="<?= $orders[0]['city']; ?>" readonly>
				</div>

				<div>
					<label>Negeri</label>
					<input type="text" value="<?= $orders[0]['state']; ?>" readonly>
				</div>
			</div>

			<form method="POST" enctype="multipart/form-data"><br>

				<h3>Pilih Kaedah Pembayaran :</h3>

				<label><input type="radio" name="payment_method" value="toyyibpay" onclick="showPayment()" required> ToyyibPay</label><br>
				<label><input type="radio" name="payment_method" value="qr" onclick="showPayment()"> Kode QR</label><br>
				<label><input type="radio" name="payment_method" value="bank" onclick="showPayment()"> Pindahan Bank</label>

				<div id="fpxBox" style="display:none;color:lightgreen;">✔ Redirect online</div>
				<div id="qrBox" style="display:none;">
					<p>Scan QR di bawah:</p>
					<img src="QR/cimb.jpg" width="200" style="margin-top:10px; border-radius:10px;">
					<img src="QR/tng.jpg" width="200" style="margin-top:10px; border-radius:10px;">

				</div>

				<div id="bankBox" style="display:none;"><br>Bank : CIMB<br>Nama : Muhammad Faiz bin Jaidi<br>Nombor Akaun : 7636740398</div>

				<div id="uploadBox" style="display:none;">
					<input type="file" name="receipt">
				</div>

				<button type="submit" name="pay_btn" class="payment-btn" onclick="return validatePayment()">
					Teruskan
				</button>

			</form>

		</div>

			<script>
			function showPayment(){
				let method = document.querySelector('input[name="payment_method"]:checked').value;

				document.getElementById("fpxBox").style.display = "none";
				document.getElementById("qrBox").style.display = "none";
				document.getElementById("bankBox").style.display = "none";
				document.getElementById("uploadBox").style.display = "none";

				if(method === "toyyibpay"){
					document.getElementById("fpxBox").style.display = "block";
				}
				else if(method === "qr"){
					document.getElementById("qrBox").style.display = "block";
					document.getElementById("uploadBox").style.display = "block";
				}
				else if(method === "bank"){
					document.getElementById("bankBox").style.display = "block";
					document.getElementById("uploadBox").style.display = "block";
				}
			}


			function validatePayment(){
				let method = document.querySelector('input[name="payment_method"]:checked');

				if(!method){
					alert("Sila pilih kaedah pembayaran!");
					return false;
				}

				// ✅ ToyyibPay → terus jalan
				if(method.value === "toyyibpay"){
					return true;
				}

				// ✅ QR & Bank → wajib ada resit
				let receipt = document.querySelector('input[name="receipt"]').value;

				if(receipt === ""){
					alert("Sila upload resit dahulu!");
					return false;
				}

				return true;
			}

			</script>
			
		<?php include "../footer.php"; ?>
	</body>
</html>