<?php
include "../config/database.php";

$id = $_GET['id'];

// delete dari database
mysqli_query($conn, "DELETE FROM customer WHERE id='$id'");

// alert + redirect balik
echo "<script>
alert('Customer berjaya dipadam!');
window.location='manage_customers.php';
</script>";