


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
            background-image: linear-gradient(330deg, rgba(225, 225, 225, 0.05) 0%, rgba(225, 225, 225, 0.05) 33.333%,rgba(114, 114, 114, 0.05) 33.333%, rgba(114, 114, 114, 0.05) 66.666%,rgba(52, 52, 52, 0.05) 66.666%, rgba(52, 52, 52, 0.05) 99.999%),linear-gradient(66deg, rgba(181, 181, 181, 0.05) 0%, rgba(181, 181, 181, 0.05) 33.333%,rgba(27, 27, 27, 0.05) 33.333%, rgba(27, 27, 27, 0.05) 66.666%,rgba(251, 251, 251, 0.05) 66.666%, rgba(251, 251, 251, 0.05) 99.999%),linear-gradient(225deg, rgba(98, 98, 98, 0.05) 0%, rgba(98, 98, 98, 0.05) 33.333%,rgba(222, 222, 222, 0.05) 33.333%, rgba(222, 222, 222, 0.05) 66.666%,rgba(228, 228, 228, 0.05) 66.666%, rgba(228, 228, 228, 0.05) 99.999%),linear-gradient(90deg, rgb(28, 20, 63),rgb(40, 160, 253));

            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

      
        .menu {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }

        .btn, .btnLogout {
            background-color: blue;
            border: none;
            color: white;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            cursor: pointer;
            border-radius: 8px;
            transition: background-color 0.3s;
        }

        .btn a, .btnLogout a {
            color: white;
            text-decoration: none;
        }

        .btn:hover, .btnLogout:hover {
            background-color: #45a049;
        }

        .btnLogout {
            position: absolute;
            top: 10px;
            right: 10px;
        }

        
        table {
            width: 90%;
            max-width: 1000px;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: blue;
            color: white;
        }

        td {
            background-color: #f9f9f9;
        }

        tr:nth-child(even) td {
            background-color: #f1f1f1;
        }

        tr:hover td {
            background-color: #e1e1e1;
        }


        h2 {
            color: #333;
            margin-top: 20px;
        }

        p {
            font-size: 18px;
            color: #666;
        }

    </style>
</head>
<body>
    <div class="menu">
        <button class="btn"><a href="appoint.php">Choose Appointment</a></button>
        <button class="btn"><a href="available.php">Your Appointment</a></button>
        <button class="btn"><a href="rate.php">Rating</a></button>
        <button class="btn"><a href="report.php">Send Reports</a></button>
        <button class="btnLogout"><a href="index.php">LogOut</a></button>
    </div>
<h1>Barbers</h1>
</body>
</html>


<?php

   
$con = mysqli_connect("localhost", "root", "", "decorito");


if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}


$sql = "SELECT * FROM barber";
$result = mysqli_query($con, $sql);


if (mysqli_num_rows($result) > 0) {
    echo "<table border='1'>
            <tr>
             
                <th>Name</th>
                <th>Age</th>
              
            </tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                  
                  <td>" . $row["Name"] . "</td>
                  <td>" . $row["Age"] . "</td>
                 
              </tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}


mysqli_close($con);

?>
<h1>Services</h1>

<?php

   
$con = mysqli_connect("localhost", "root", "", "decorito");


if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}


$sql = "SELECT * FROM service";
$result = mysqli_query($con, $sql);


if (mysqli_num_rows($result) > 0) {
    echo "<table border='1'>
            <tr>
                <th>Name</th>
                <th>Cost</th>
                <th>DateCreated</th>
              
            </tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                  <td>" . $row["Name"] . "</td>
                  <td>" . $row["Cost"] . "</td>
                  <td>" . $row["DateCreated"] . "</td>
                 
              </tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}


mysqli_close($con);

?>
