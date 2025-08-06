<?php
require 'connection.php';

// Fetch the ratings along with user and barber names
$query = "
    SELECT r.rating, CONCAT(u.FirstName, ' ', u.LastName) as userName, b.Name as barberName 
    FROM ratingBarber r
    JOIN user u ON r.userID = u.userID
    JOIN barber b ON r.barberID = b.barberID
";

$result = mysqli_query($con, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($con));
}

// Fetch the average rating for each barber
$avgQuery = "
    SELECT b.Name as barberName, AVG(r.rating) as avgRating 
    FROM ratingBarber r
    JOIN barber b ON r.barberID = b.barberID
    GROUP BY b.Name
";

$avgResult = mysqli_query($con, $avgQuery);

if (!$avgResult) {
    die("Query failed: " . mysqli_error($con));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Ratings</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table, th, td {
            border: 1px solid #ccc;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        a {
            text-decoration: none;
            color: #007bff;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Ratings Overview</h1>
    <table>
        <tr>
            <th>Barber Name</th>
            <th>Average Rating</th>
        </tr>
        <?php while ($avgRow = mysqli_fetch_assoc($avgResult)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($avgRow['barberName']); ?></td>
                <td><?php echo number_format($avgRow['avgRating'], 2); ?></td>
            </tr>
        <?php } ?>
    </table>
    
    <h2>Individual Ratings</h2>
    <table>
        <tr>
            <th>User Name</th>
            <th>Barber Name</th>
            <th>Rating</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['userName']); ?></td>
                <td><?php echo htmlspecialchars($row['barberName']); ?></td>
                <td><?php echo htmlspecialchars($row['rating']); ?></td>
            </tr>
        <?php } ?>
    </table>

    <a href="admin.php"><input type="button" value="Back" name="btnHome"></a>
</body>
</html>
