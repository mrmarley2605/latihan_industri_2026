<?php
session_start();
include "config/database.php";

/* ================= CHECK LOGIN ================= */
if(!isset($_SESSION['role'])){
    header("Location: login.php");
    exit();
}

/* ================= CHECK CART ================= */
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    header("Location: menu.php?error=1");
    exit();
}

$cart = $_SESSION['cart'];

/* ================= GET MENU ================= */
$ids = implode(",", array_keys($cart));
$menu_query = mysqli_query($conn, "SELECT * FROM menu WHERE id IN ($ids)");

/* ================= SIMPAN DALAM SESSION SAHAJA ================= */
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['quantity'])){

    $event_date = $_POST['event_date'];
    $address    = $_POST['address'];
    $city       = $_POST['city'];
    $postcode   = $_POST['postcode'];
    $state      = $_POST['state'];

    $order_items = [];

    foreach($_POST['quantity'] as $menu_id => $qty){

        if($qty <= 0) continue;

        $order_items[] = [
            'menu_id' => $menu_id,
            'quantity' => $qty
        ];
    }

    /* SIMPAN SEMUA DALAM SESSION */
    $_SESSION['order_details'] = [
        'items' => $order_items,
        'event_date' => $event_date,
        'address' => $address,
        'city' => $city,
        'postcode' => $postcode,
        'state' => $state
    ];

    /* CLEAR CART */
    unset($_SESSION['cart']);

    /* PERGI PAYMENT */
    header("Location: payment/payment.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Order - Bento Catering</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/popup.css">
</head>

<body class="menu-page">

<?php include "navbar.php"; ?>

<div class="order-container">

<form method="POST" class="order-form" id="orderForm">
    <h2 class="full" style="text-align: center; margin-bottom: 25px;">Buat Tempahan</h2>

    <div class="full">
        <label>Menu Dipilih</label>

        <?php while($m = mysqli_fetch_assoc($menu_query)): ?>
            
            <div style="margin-bottom:15px;">
                <input type="text" value="<?= $m['package_name']; ?>" readonly>

                <div style="display:flex; gap:10px; margin-top:10px;">
                    <input type="text" value="RM <?= $m['price']; ?>" readonly>

                    <input type="number" 
                    name="quantity[<?= $m['id']; ?>]" 
                    placeholder="Kuantiti"
                    min="0">
                </div>
            </div>

        <?php endwhile; ?>

    </div>

    <div>
        <label>Tarikh Majlis</label>
        <input type="date" name="event_date" id="event_date">
    </div>

    <div class="full">
        <label>Alamat</label>
        <textarea name="address" id="address"></textarea>
    </div>

    <div>
        <label>Bandar</label>
        <input type="text" name="city" id="city">
    </div>

    <div>
        <label>Poskod</label>
        <input type="text" name="postcode" id="postcode">
    </div>

    <div class="full">
        <label>Negeri</label>
        <input type="text" name="state" id="state">
    </div>

    <button type="button" class="submit-btn" onclick="checkTempahan()">Hantar Tempahan</button>

</form>

</div>

<?php include "popup.php"; ?>

<script>
document.getElementById("tempahanPopup").style.display = "none";

function checkTempahan() {

    let quantities = document.querySelectorAll("input[type='number']");
    let d = document.getElementById("event_date").value;
    let a = document.getElementById("address").value;
    let c = document.getElementById("city").value;
    let p = document.getElementById("postcode").value;
    let s = document.getElementById("state").value;

    let validQty = false;

    quantities.forEach(q => {
        if(q.value > 0){
            validQty = true;
        }
    });

    if(!validQty || d===""||a===""||c===""||p===""||s===""){
        document.getElementById("tempahanPopup").style.display = "flex";
    } else {
        document.getElementById("orderForm").submit();
    }
}

function tutupPopup(){
    document.getElementById("tempahanPopup").style.display = "none";
}
</script>

<?php include "footer.php"; ?>
</body>
</html>