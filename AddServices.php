<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Service</title>
    <style>/* styles.css */
/* Reset default browser styles */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

/* Body styles */
body {
    font-family: Arial, sans-serif;
    background-color: #f2f2f2;
    padding: 20px;
}

/* Form container styles */
form {
    max-width: 400px;
    margin: 0 auto;
    background-color: #fff;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

/* Heading styles */
h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

/* Input field styles */
input[type="text"],
input[type="number"],
input[type="date"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 16px;
}

/* Submit button styles */
button[type="submit"] {
    width: 100%;
    background-color: #4CAF50;
    color: white;
    padding: 14px 20px;
    margin: 8px 0;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
}

button[type="submit"]:hover {
    background-color: #45a049;
}

/* Error message styles */
.error-message {
    color: red;
    margin-top: 10px;
}

</style>
</head>
<body>
    <h2>INSERT NEW SERVICES <h2>
    <form action="" method="post">
        <p>Enter your Service Name: <input type="text" name="service_name" required></p>
        <p>Enter your Service Cost: <input type="number" name="service_cost" required></p>
        <p>Enter your Date Created: <input type="date" name="service_date" required></p>
        <button type="submit" name="btnAdd">Add</button>
        <button type="submit" ><a href="admin.php">Back</a></button>
    </form>
</body>
</html>

<?php
if (isset($_POST['btnAdd'])) {
    if ($_POST['service_name'] && $_POST["service_cost"] && $_POST["service_date"]) {
        $service_name = $_POST['service_name'];
        $service_cost = $_POST['service_cost'];
        $service_date = $_POST['service_date'];

        if (!empty($service_name) && !empty($service_cost) && !empty($service_date)) {
            $con = mysqli_connect("localhost", "root", "", "decorito");

            if (!$con) {
                die("Connection failed: " . mysqli_connect_error());
            }

            $q = "INSERT INTO service (Name, Cost, DateCreated) VALUES ('$service_name','$service_cost', '$service_date')";
            $result = mysqli_query($con, $q);

            if ($result) {
                echo "<h1>Service added successfully</h1>";
            } else {
                echo "Error: " . mysqli_error($con);
            }

            mysqli_close($con);
        } else {
            echo "Fields empty: Please Check if all the information is not empty";
        }
    }
}
?>
