<?php
session_start();
include "../config/database.php";
include "navbar.php";

/* CHECK ID */
if(!isset($_GET['id'])){
    header("Location: menu.php");
    exit();
}

$payment_id = $_GET['id'];

/* ================= GET PAYMENT ================= */
$sql = "SELECT * FROM payment WHERE id='$payment_id'";
$result = mysqli_query($conn,$sql);
$data = mysqli_fetch_assoc($result);

if(!$data){
    echo "Resit tidak dijumpai";
    exit();
}

/* ================= GET ORDER (BETUL) ================= */
$customer_id = $_SESSION['customer_id'];

$sql_order = "SELECT orders.*, menu.package_name 
              FROM orders 
              JOIN menu ON orders.menu_id = menu.id
              WHERE orders.customer_id='$customer_id'
              ORDER BY orders.id DESC LIMIT 1";

$result_order = mysqli_query($conn,$sql_order);
$order = mysqli_fetch_assoc($result_order);

$sql_order = "SELECT orders.*, menu.package_name 
              FROM orders 
              JOIN menu ON orders.menu_id = menu.id
              WHERE orders.id='$order_id'";

$result_order = mysqli_query($conn,$sql_order);
$order = mysqli_fetch_assoc($result_order);

if(!$order){
    echo "Order tidak dijumpai";
    exit();
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Resit Pembayaran</title>

    <style>
        body{
            font-family: Arial;
            background: #f3f4f6;
        }

        .receipt-box{
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #ddd;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .receipt-header{
            text-align: center;
            margin-bottom: 20px;
        }

        .receipt-header h2{
            margin: 0;
        }

        .info{
            margin-bottom: 15px;
        }

        hr{
            margin: 15px 0;
        }

        .status-paid{
            text-align: center;
            color: green;
            font-weight: bold;
            font-size: 18px;
            margin-top: 20px;
        }

        .btn{
            display: inline-block;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            border: none;
            cursor: pointer;
        }

        .btn:hover{
            background: #1d4ed8;
        }

        .btn-back{
            background: #6b7280;
        }

        .btn-back:hover{
            background: #4b5563;
        }

        .center{
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="receipt-box">

    <!-- HEADER -->
    <div class="receipt-header">
        <h2>ALM CATERING</h2>
        <p>Resit Pembayaran</p>
    </div>

    <hr>

    <!-- RESIT INFO -->
    <div class="info">
        <p><b>No Resit:</b> RCPT-<?php echo $data['id']; ?></p>
        <p><b>Tarikh:</b> <?php echo date("d-m-Y"); ?></p>
    </div>

    <hr>

    <!-- CUSTOMER -->
    <div class="info">
        <p><b>Nama:</b> <?php echo $data['nama']; ?></p>
        <p><b>No Telefon:</b> <?php echo $data['telefon']; ?></p>
    </div>

    <hr>

    <!-- ORDER -->
    <div class="info">
        <p><b>Pakej:</b> <?php echo $order['package_name']; ?></p>
        <p><b>Jumlah Pax:</b> <?php echo $order['quantity']; ?></p>
    </div>

    <hr>

    <!-- PAYMENT -->
    <div class="info">
        <p><b>Jumlah Bayaran:</b> RM <?php echo number_format($data['jumlah'],2); ?></p>
        <p><b>Kaedah Bayaran:</b> <?php echo $data['method']; ?></p>
    </div>

    <!-- STATUS -->
    <div class="status-paid">
        ✔ PEMBAYARAN BERJAYA
    </div>

    <!-- BUTTON -->
    <div class="center">
        <button class="btn" onclick="window.print()">🖨 Print Resit</button>
        <br><br>
        <a href="menu.php" class="btn btn-back">⬅ Kembali</a>
    </div>

</div>

</body>
</html>