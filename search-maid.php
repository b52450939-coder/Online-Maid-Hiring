<?php
include "connect.php";

$city = isset($_POST['city']) ? $_POST['city'] : '';
$service = isset($_POST['service']) ? $_POST['service'] : '';

$sql = "SELECT * FROM maids WHERE city LIKE '%$city%' AND service LIKE '%$service%'";
$result = mysqli_query($conn, $sql);
?>

<h2>Search Maids</h2>

<form method="post">
City: <input type="text" name="city">
Service: 
<select name="service">
    <option>Cleaning</option>
    <option>Cooking</option>
    <option>Babysitting</option>
</select>
<input type="submit" value="Search">
</form>

<table border="1" cellpadding="10">
<tr>
<th>Name</th><th>Phone</th><th>City</th><th>Service</th><th>Experience</th><th>Availability</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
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
