<?php
include "connect.php";

$name = $_POST['name'];
$phone = $_POST['phone'];
$city = $_POST['city'];
$service = $_POST['service'];
$experience = $_POST['experience'];
$availability = $_POST['availability'];

$sql = "INSERT INTO maids (name, phone, city, service, experience, availability)
VALUES ('$name', '$phone', '$city', '$service', '$experience', '$availability')";

mysqli_query($conn, $sql);

echo "Maid Registered Successfully";
?>
