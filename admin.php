<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            background-image: linear-gradient(330deg, rgba(225, 225, 225, 0.05) 0%, rgba(225, 225, 225, 0.05) 33.333%,rgba(114, 114, 114, 0.05) 33.333%, rgba(114, 114, 114, 0.05) 66.666%,rgba(52, 52, 52, 0.05) 66.666%, rgba(52, 52, 52, 0.05) 99.999%),linear-gradient(66deg, rgba(181, 181, 181, 0.05) 0%, rgba(181, 181, 181, 0.05) 33.333%,rgba(27, 27, 27, 0.05) 33.333%, rgba(27, 27, 27, 0.05) 66.666%,rgba(251, 251, 251, 0.05) 66.666%, rgba(251, 251, 251, 0.05) 99.999%),linear-gradient(225deg, rgba(98, 98, 98, 0.05) 0%, rgba(98, 98, 98, 0.05) 33.333%,rgba(222, 222, 222, 0.05) 33.333%, rgba(222, 222, 222, 0.05) 66.666%,rgba(228, 228, 228, 0.05) 66.666%, rgba(228, 228, 228, 0.05) 99.999%),linear-gradient(90deg, rgb(28, 20, 63),rgb(40, 160, 253));

            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .menu {
            background-color: #333;
            text-align: center;
            padding: 15px 0;
        }

        .menu button, .menu button a {
            color: white;
            background-color: #4CAF50;
            border: none;
            padding: 5px 10px;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            margin: 5px;
            border-radius: 5px;
        }

        .menu button:hover, .menu button a:hover {
            background-color: #45a049;
        }

        table {
            width: 100%;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        table th {
            background-color: blue;
            color: white;
            font-weight: bold;
        }

        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        table tr:hover {
            background-color: #ddd;
        }
    </style>
</head>

<script>
        function showAppointmentsToday() {
            var today = new Date().toISOString().slice(0, 10);
            var rows = document.querySelectorAll("#appointmentsTable table tr");
            rows.forEach(function(row) {
                var date = row.cells[1].textContent;
                if (date !== today) {
                    row.style.display = "none";
                } else {
                    row.style.display = "table-row";
                }
            });
        }

        function showAppointments() {
            var rows = document.querySelectorAll("#appointmentsTable table tr");
            rows.forEach(function(row) {
                row.style.display = "table-row";
            });
        }

        function showLaterAppointments() {
            var today = new Date().toISOString().slice(0, 10);
            var rows = document.querySelectorAll("#appointmentsTable table tr");
            rows.forEach(function(row) {
                var date = row.cells[1].textContent;
                if (today >= date) {
                    row.style.display = "none";
                } else {
                    row.style.display = "table-row";
                }
            });
        }
    </script>

<body>
<div class="menu">
    <button class="btn" onclick="showAppointments()">AllAppointments</button>
    <button class="btn" onclick="showLaterAppointments()">LaterAppointments</button>
    <button class="btn" onclick="showAppointmentsToday()">AppointmentsToday</button>
    <button class="btn"><a href="showServices.php">ServicesList</a></button>
    <button class="btn"><a href="showBarber.php">BarberList</a></button>
    <button class="btn"><a href="showreport.php">Reports</a></button>
    <button class="btn"><a href="Addadmin.php">Addadmin</a></button>
    <button class="btn"><a href="DisplayRating.php">Rating</a></button>

    <a href="index.php" style="color: red;">LogOut</a>
    
</div>

<div id="appointmentsTable">
    <?php
    $con = mysqli_connect("localhost", "root", "", "decorito");

    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "SELECT appointment.*, user.FirstName, user.LastName, barber.Name AS BarberName, service.Name AS ServiceName FROM appointment
     INNER JOIN user ON appointment.userID = user.userID 
     INNER JOIN barber ON appointment.barberID = barber.barberID 
     INNER JOIN service ON appointment.serviceID = service.serviceID";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1'>
                <tr>
                    <th>Phone Number</th>
                    <th>Date</th>
                    <th>Barber</th>
                    <th>Time</th>
                    <th>Service</th>
                    <th>User</th>
                </tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                      <td>" . $row["Phone"] . "</td>
                      <td>" . $row["Date"] . "</td>
                      <td>" . $row["BarberName"] . "</td>
                      <td>" . $row["Time"] . "</td>
                      <td>" . $row["ServiceName"] . "</td>
                      <td>" . $row["FirstName"] . " " . $row["LastName"] . "</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "0 results";
    }

    mysqli_close($con);
    ?>
</div>
</body>
</html>
