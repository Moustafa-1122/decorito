<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Service</title>
    <style>/* styles.css */


/* Body styles */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f2f2f2;
}

/* Form styles */
form {
    max-width: 400px;
    margin: 20px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

form h2 {
    margin-top: 0;
}

form p {
    margin-bottom: 10px;
}

form input[type="text"],
form input[type="number"],
form button {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}

form button {
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

form button:hover {
    background-color: #45a049;
}

.btn {
    display: inline-block;
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    text-align: center;
    text-decoration: none;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
}

.btn:hover {
    background-color: #45a049;
}

</style>
</head>
<body>
    <h2>INSERT NEW Barber <h2>
    <form action="" method="post">
        <p>Enter Barber Name: <input type="text" name="barber_name" ></p>
        <p>Enter Barber Age: <input type="number" name="barber_age" required></p>
        <button type="submit" name="btnAdd">Add</button>
        <button class="btn" ><a href="showBarber.php">Back</a></button>
    </form>
</body>
</html>

<?php
if (isset($_POST['btnAdd'])) {
    if ($_POST['barber_name'] && $_POST["barber_age"]) {
        $barber_name = $_POST['barber_name'];
        $barber_age = $_POST['barber_age'];
        

        if (!empty($barber_name) && !empty($barber_age) ) {
            $con = mysqli_connect("localhost", "root", "", "decorito");

            if (!$con) {
                die("Connection failed: " . mysqli_connect_error());
            }

            $q = "INSERT INTO barber (Name, Age ) VALUES ('$barber_name','$barber_age')";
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
