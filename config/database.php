<?php

$conn = new mysqli("localhost","root","","intern_2026");

if($conn->connect_error){
die("Connection failed: " . $conn->connect_error);
}

?>