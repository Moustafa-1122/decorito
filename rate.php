<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$userID = $_SESSION['user']['userID'];
$con = mysqli_connect("localhost", "root", "", "decorito");

if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}

$sql = "SELECT FirstName, LastName FROM user WHERE userID = '$userID'";
$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
    $userData = mysqli_fetch_assoc($result);
    $userFullName = $userData['FirstName'] . " " . $userData['LastName'];
} else {
    echo "User data not found!";
    exit();
}

$feedbackMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['barberID']) && isset($_POST['rating'])) {
        $barberID = $_POST['barberID'];
        $rate = $_POST['rating'];

        $query = "INSERT INTO ratingBarber (userID, barberID, rating) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, "iii", $userID, $barberID, $rate);

        if (mysqli_stmt_execute($stmt)) {
            $feedbackMessage = "Thank you for rating the barber!";
        } else {
            $feedbackMessage = "Error: " . mysqli_error($con);
        }

        mysqli_stmt_close($stmt);
    } else {
        $feedbackMessage = "Error: Rating value or barber ID is not set!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Our Barbers</title>
    <style>
        body {
            background-image: linear-gradient(330deg, rgba(225, 225, 225, 0.05) 0%, rgba(225, 225, 225, 0.05) 33.333%, rgba(114, 114, 114, 0.05) 33.333%, rgba(114, 114, 114, 0.05) 66.666%, rgba(52, 52, 52, 0.05) 66.666%, rgba(52, 52, 52, 0.05) 99.999%), linear-gradient(66deg, rgba(181, 181, 181, 0.05) 0%, rgba(181, 181, 181, 0.05) 33.333%, rgba(27, 27, 27, 0.05) 33.333%, rgba(27, 27, 27, 0.05) 66.666%, rgba(251, 251, 251, 0.05) 66.666%, rgba(251, 251, 251, 0.05) 99.999%), linear-gradient(225deg, rgba(98, 98, 98, 0.05) 0%, rgba(98, 98, 98, 0.05) 33.333%, rgba(222, 222, 222, 0.05) 33.333%, rgba(222, 222, 222, 0.05) 66.666%, rgba(228, 228, 228, 0.05) 66.666%, rgba(228, 228, 228, 0.05) 99.999%), linear-gradient(90deg, rgb(28, 20, 63), rgb(40, 160, 253));
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
        }

        main {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        h1 {
            text-align: center;
        }

        .trainer {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 20px;
        }

        .trainer h2 {
            margin-top: 0;
        }

        .rating input[type="radio"] {
            display: none;
        }

        .rating label {
            font-size: 25px;
            color: #ccc;
            cursor: pointer;
        }

        .rating label:before {
            content: '\2605';
            margin-right: 5px; 
        }

        .rating input[type="radio"]:checked ~ label {
            color: #ffc107; 
        }

        .rating input[type="submit"] {
            margin-top: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .rating input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .feedback {
            text-align: center;
            font-size: 18px;
            color: green;
            margin-top: 20px;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>
<main>
    <h1>Our Barbers</h1>

    <?php
    if (!empty($feedbackMessage)) {
        echo '<div class="feedback">' . htmlspecialchars($feedbackMessage) . '</div>';
    }

    $query = "SELECT * FROM barber";
    $result = mysqli_query($con, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<div class="trainer">';
        echo '<h2>' . htmlspecialchars($row['Name']) . '</h2>';
        echo '<form action="" method="POST">';
        echo '<input type="hidden" name="barberID" value="' . htmlspecialchars($row['barberID']) . '">';
        echo '<div class="rating">';
        for ($i = 5; $i >= 1; $i--) {
            echo '<input type="radio" id="trainer' . htmlspecialchars($row['barberID']) . '_star' . $i . '" name="rating" value="' . $i . '">';
            echo '<label for="trainer' . htmlspecialchars($row['barberID']) . '_star' . $i . '">&#9733;</label>';
        }
        echo '</div>';
        echo '<input type="submit" value="Rate">';
        echo '</form>';
        echo '</div>';
    }
    mysqli_close($con);
    ?>
</main>

<a href="appointt.php"><input type="button" value="Back" name="btnHome"></a>
</body>
</html>
