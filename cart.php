<?php
session_start();
include "config/database.php";

$total = 0;
?>

<h2>Cart</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Menu</th>
    <th>Qty</th>
    <th>Price</th>
    <th>Subtotal</th>
</tr>

<?php
if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){

    foreach($_SESSION['cart'] as $menu_id => $qty){

        $query = mysqli_query($conn, "SELECT * FROM menu WHERE id='$menu_id'");
        $row = mysqli_fetch_assoc($query);

        $subtotal = $row['price'] * $qty;
        $total += $subtotal;
?>

<tr>
    <td><?php echo $row['package_name']; ?></td>
    <td><?php echo $qty; ?></td>
    <td>RM <?php echo $row['price']; ?></td>
    <td>RM <?php echo $subtotal; ?></td>
</tr>

<?php 
    }
} else {
    echo "<tr><td colspan='4'>Cart kosong</td></tr>";
}
?>

</table>

<h3>Total: RM <?php echo $total; ?></h3>

<br><br>
<form action="checkout.php" method="POST">
    <button type="submit">Checkout</button>
</form>