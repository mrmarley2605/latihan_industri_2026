<?php
include "../config/database.php";

if(!isset($_GET['order_id'])){
    die("Order ID tak wujud");
}

$order_id = $_GET['order_id'];

/* ================= AMBIL DATA ORDER ================= */
$query = mysqli_query($conn, "
SELECT orders.*, customer.name, customer.email, customer.phone
FROM orders
LEFT JOIN customer ON orders.customer_id = customer.id
WHERE orders.id='$order_id'
");

$order = mysqli_fetch_assoc($query);

if(!$order){
    die("Order tak jumpa");
}

/* ================= TOYYIBPAY ================= */
$userSecretKey = "h85vwo7o-y78l-u6nq-bbu7-p6scq2kdkf6h";
$categoryCode  = "azj9jzkg"; // pastikan betul

/* ================= DATA BILL ================= */
$billName = "Order #" . $order_id;
$billDescription = "Bento Catering";
$billPriceSetting = 1;
$billPayorInfo = 1;
$billAmount = $order['total'] * 100; // RM → sen

// 🔥 GUNA NGROK (WAJIB)
$billReturnUrl = "https://granite-harmful-possum.ngrok-free.dev/latihan_industri_2026/payment/verify_payment.php?order_id=".$order_id;

$billCallbackUrl = "https://granite-harmful-possum.ngrok-free.dev/latihan_industri_2026/payment/callback.php";

$billExternalReferenceNo = $order_id;
$billTo    = $order['name'] ?? "Customer";
$billEmail = $order['email'] ?? "test@email.com";
$phone = $order['phone'] ?? "";

// buang semua selain nombor
$phone = preg_replace('/[^0-9]/', '', $phone);

// kalau kosong → letak default (untuk test)
if(empty($phone)){
    $phone = "60111111111";
}

// kalau start dengan 0 → tukar ke 60
if(substr($phone, 0, 1) == '0'){
    $phone = '6' . $phone;
}

// kalau start dengan 60 → ok
elseif(substr($phone, 0, 2) != '60'){
    $phone = '60' . $phone;
}

// limit panjang (max 12 digit)
$phone = substr($phone, 0, 12);

$billPhone = $phone;

/* ================= HANTAR KE TOYYIBPAY ================= */
$data = [
    'userSecretKey' => $userSecretKey,
    'categoryCode' => $categoryCode,
    'billName' => $billName,
    'billDescription' => $billDescription,
    'billPriceSetting' => $billPriceSetting,
    'billPayorInfo' => $billPayorInfo,
    'billAmount' => $billAmount,
    'billReturnUrl' => $billReturnUrl,
    'billCallbackUrl' => $billCallbackUrl,
    'billExternalReferenceNo' => $billExternalReferenceNo,
    'billTo' => $billTo,
    'billEmail' => $billEmail,
    'billPhone' => $billPhone
];

$curl = curl_init();
curl_setopt($curl, CURLOPT_POST, 1);
curl_setopt($curl, CURLOPT_URL, 'https://toyyibpay.com/index.php/api/createBill');
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

$result = curl_exec($curl);

if(curl_errno($curl)){
    echo "CURL Error: " . curl_error($curl);
    exit();
}

curl_close($curl);

/* ================= RESPONSE ================= */
$obj = json_decode($result, true);

/* ================= CHECK RESULT ================= */
if(isset($obj[0]['BillCode'])){

    $billcode = $obj[0]['BillCode'];

    /* SIMPAN DALAM DATABASE */
    mysqli_query($conn, "
    UPDATE orders 
    SET billcode='$billcode' 
    WHERE id='$order_id'
    ");

    /* REDIRECT KE PAYMENT */
    header("Location: https://toyyibpay.com/" . $billcode);
    exit();

}else{
    // 🔥 DEBUG ERROR (PALING PENTING)
    echo "<h3>ERROR CREATE BILL</h3>";
    echo "<pre>";
    print_r($result);
    echo "</pre>";
    exit();
}
?>