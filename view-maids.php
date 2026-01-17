<?php
include "connect.php"; // database connect
$sql = "SELECT * FROM maids";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Maids</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

<h2>All Registered Maids</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Phone</th>
    <th>City</th>
    <th>Service</th>
    <th>Experience</th>
    <th>Availability</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
    <td>".$row['id']."</td>
    <td>".$row['name']."</td>
    <td>".$row['phone']."</td>
    <td>".$row['city']."</td>
    <td>".$row['service']."</td>
    <td>".$row['experience']."</td>
    <td>".$row['availability']."</td>
    </tr>";
}
?>
</table>

</body>
</html>
