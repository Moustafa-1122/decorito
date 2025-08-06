

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100vh;
}

h2 {
    color: #333;
}

table {
    width: 80%;
    margin: 20px 0;
    border-collapse: collapse;
    background: #fff;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

table, th, td {
    border: 1px solid #ddd;
}

th, td {
    padding: 10px;
    text-align: left;
}

th {
    background-color: #f2f2f2;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

tr:hover {
    background-color: #f1f1f1;
}

a {
    text-decoration: none;
    color: #007BFF;
    transition: color 0.3s ease;
}

a:hover {
    color: #0056b3;
}

input[type="button"] {
    background-color: #007BFF;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 10px 20px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

input[type="button"]:hover {
    background-color: #0056b3;
}

.container {
    text-align: center;
}

p {
    font-size: 18px;
    color: #666;
}

    </style>
</head>
<body>
<a href="appointt.php"><input type="button" value="Back" name="btnHome"></a>

</body>
</html>

<?php
session_start();

if (isset($_SESSION['user'])) {
    $userID = $_SESSION['user']['userID'];

    $con = mysqli_connect("localhost", "root", "", "decorito");

    if (mysqli_connect_errno()) {
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
    }

  
    $sql = "SELECT * FROM appointment WHERE userID = '$userID' ORDER BY id DESC LIMIT 1";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<h2>Your Last Reservation:</h2>";
        echo "<table border='1'>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Barber</th>
                    <th>Service</th>
                    <th>Phone Number</th>
                    <th>Actions</th>
                </tr>";
        while ($row = mysqli_fetch_assoc($result)) {
           
            $barberID = $row['barberID'];
            $serviceID = $row['serviceID'];
            $barberSql = "SELECT Name FROM barber WHERE barberID = '$barberID'";
            $serviceSql = "SELECT Name FROM service WHERE serviceID = '$serviceID'";
            $barberResult = mysqli_query($con, $barberSql);
            $serviceResult = mysqli_query($con, $serviceSql);
            $barberName = mysqli_fetch_assoc($barberResult)['Name'];
            $serviceName = mysqli_fetch_assoc($serviceResult)['Name'];

            echo "<tr>
                      <td>" . $row['Date'] . "</td>
                      <td>" . $row['Time'] . "</td>
                      <td>" . $barberName . "</td>
                      <td>" . $serviceName . "</td>
                      <td>" . $row['Phone'] . "</td>
                      <td>
                          <a href='edit.php?id=" . $row['id'] . "'>Edit</a>
                          
                          <a href='deleteapp.php?id=" . $row['id'] . "'>Delete</a>
                      </td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No appointments found.</p>";
    }

    mysqli_close($con);
} else {
    header("location: login.php");
    exit(); 
}
?>
