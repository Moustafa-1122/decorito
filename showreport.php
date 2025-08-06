
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    table {
    width: 100%;
    border-collapse: collapse;
}

table, th, td {
    border: 1px solid #ddd;
}

th, td {
    padding: 8px;
    text-align: left;
}

th {
    background-color: #f2f2f2;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #f5f5f5;
}
.btn {
    background-color: #4CAF50;
    border: none;
    color: white;
    padding: 10px 20px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 10px;
    cursor: pointer;
    border-radius: 5px;
}

.btn:hover {
    background-color: #45a049;
}

</style>
</head>
<body>
<button class="btn" ><a href="admin.php">Back</a></button>
</body>
</html>



<?php
$con = mysqli_connect("localhost", "root", "", "decorito");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT report.*,  barber.Name AS BarberName, service.Name AS ServiceName FROM report
LEFT JOIN barber ON report.barberID = barber.barberID 
LEFT JOIN service ON report.serviceID = service.serviceID";
$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<table border='1'>
            <tr>
                <th>Barber</th>
                <th>Service</th>
                <th>Feedback</th>
            </tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        $barberName = $row['BarberName'] ?? 'Unknown Barber';
        $serviceName = $row['ServiceName'] ?? 'Unknown Service';
        $userName = $row['FirstName'] ?? 'Unknown User';
        echo "<tr>
                  <td>" . $barberName . "</td>
                  <td>" . $serviceName . "</td>
                  <td>" . $row["Feedback"] . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}

mysqli_close($con);
?>

