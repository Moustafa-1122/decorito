
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    
    <style>body {
    font-family: Arial, sans-serif;
    background-color: #f0f0f0;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

h2 {
    color: #333;
}

form {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 400px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

input[type="text"],
input[type="date"],
input[type="tel"],
select {
    width: 100%;
    padding: 8px;
    margin-bottom: 16px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

input[type="submit"],
input[type="button"] {
    background-color: #007BFF;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 10px 15px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

input[type="submit"]:hover,
input[type="button"]:hover {
    background-color: #0056b3;
}

a {
    text-decoration: none;
}

a input[type="button"] {
    background-color: #6c757d;
}

a input[type="button"]:hover {
    background-color: #5a6268;
}
</style>
</head>
<body>

<?php
session_start();

if (isset($_SESSION['user'])) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['appointmentID'])) {
        $appointmentID = $_POST['appointmentID'];
        $barberID = $_POST['barber'];
        $date = $_POST['date'];
        $time = $_POST['time'];
        $phone = $_POST['phone'];

        $con = mysqli_connect("localhost", "root", "", "decorito");

        if (mysqli_connect_errno()) {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
        }

        $sql = "UPDATE appointment SET BarberID='$barberID', Date='$date', Time='$time', Phone='$phone' WHERE id='$appointmentID'";

        if (mysqli_query($con, $sql)) {
            echo "Appointment updated successfully.";
        } else {
            echo "Error updating appointment: " . mysqli_error($con);
        }

        mysqli_close($con);
    } else {
        echo "";
    }
} else {
    header("location: login.php");
    exit();
}
?>

<?php


if (isset($_SESSION['user'])) {
    if (isset($_GET['id'])) {
        $appointmentID = $_GET['id'];
        
        $con = mysqli_connect("localhost", "root", "", "decorito");

        if (mysqli_connect_errno()) {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
        }

        $sql = "SELECT * FROM appointment WHERE id = '$appointmentID'";
        $result = mysqli_query($con, $sql);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            
            ?>
           
            <form action="edit.php" method="post">
                <input type="hidden" name="appointmentID" value="<?php echo $row['id']; ?>">
              
                <label for="barber">Barber:</label><br>
                <select name="barber" required>
                    <?php
                    $barberSql = "SELECT barberID, Name FROM barber";
                    $barberResult = mysqli_query($con, $barberSql);
                    if (mysqli_num_rows($barberResult) > 0) {
                        while ($barberRow = mysqli_fetch_assoc($barberResult)) {
                            $selected = ($barberRow['barberID'] == $row['BarberID']) ? 'selected' : '';
                            echo "<option value='" . $barberRow['barberID'] . "' $selected>" . $barberRow['Name'] . "</option>";
                        }
                    }
                    ?>
                </select><br>
              
                <label for="date">Date:</label><br>
                <input type="date" name="date" value="<?php echo $row['Date']; ?>" required><br>
                     
                <label for="time">Time:</label><br>
                <select id="time" name="time" required>
                    <option value="10 am to 11 am" <?php echo ($row['Time'] == "10 am to 11 am") ? 'selected' : ''; ?>>10 am to 11 am</option>
                    <option value="11 am to 12 pm" <?php echo ($row['Time'] == "11 am to 12 pm") ? 'selected' : ''; ?>>11 am to 12 pm</option>
                    <option value="12 pm to 1 pm" <?php echo ($row['Time'] == "12 pm to 1 pm") ? 'selected' : ''; ?>>12 pm to 1 pm</option>
                    <option value="1 pm to 2 pm" <?php echo ($row['Time'] == "1 pm to 2 pm") ? 'selected' : ''; ?>>1 pm to 2 pm</option>
                    <option value="2 pm to 3 pm" <?php echo ($row['Time'] == "2 pm to 3 pm") ? 'selected' : ''; ?>>2 pm to 3 pm</option>
                    <option value="3 pm to 4 pm" <?php echo ($row['Time'] == "3 pm to 4 pm") ? 'selected' : ''; ?>>3 pm to 4 pm</option>
                    <option value="4 pm to 5 pm" <?php echo ($row['Time'] == "4 pm to 5 pm") ? 'selected' : ''; ?>>4 pm to 5 pm</option>
                    <option value="5 pm to 6 pm" <?php echo ($row['Time'] == "5 pm to 6 pm") ? 'selected' : ''; ?>>5 pm to 6 pm</option>
                    <option value="6 pm to 7 pm" <?php echo ($row['Time'] == "6 pm to 7 pm") ? 'selected' : ''; ?>>6 pm to 7 pm</option>
                    <option value="7 pm to 8 pm" <?php echo ($row['Time'] == "7 pm to 8 pm") ? 'selected' : ''; ?>>7 pm to 8 pm</option>
                    <option value="8 pm to 9 pm" <?php echo ($row['Time'] == "8 pm to 9 pm") ? 'selected' : ''; ?>>8 pm to 9 pm</option>
                    <option value="9 pm to 10 pm" <?php echo ($row['Time'] == "9 pm to 10 pm") ? 'selected' : ''; ?>>9 pm to 10 pm</option>
                </select><br>

                <label for="phone">Phone Number:</label><br>
                <input type="tel" name="phone" value="<?php echo $row['Phone']; ?>" required><br>

                <input type="submit" value="Update Appointment" name="btnUpdate">
                <a href="available.php"><input type="button" value="Back" name="btnHome"></a>

            </form>
            <?php
        } else {
            echo "Appointment not found.";
        }

        mysqli_close($con);
    } else {
        echo "";
    }
} else {
    header("location: login.php");
    exit();
}
?>
</body>
</html>