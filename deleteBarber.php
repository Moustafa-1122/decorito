<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Service</title>
    <style>

body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f2f2f2;
}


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
form input[type="date"],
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
    <h2>Delete Barber</h2>
    <form action="" method="post">
        <p>Delete by ID: <input type="number" name="barber_id" ></p>
        <p>Delete by Name: <input type="text" name="barber_name" ></p>
        <p>Delete by Age: <input type="number" name="barber_age" ></p>
        <button type="submit" name="btnDelete">Delete</button>
        <button class="btn" ><a href="showBarber.php">Back</a></button>
    </form>
</body>
</html>


<?php
if (isset($_POST['btnDelete'])) {
    
    if (!empty($_POST['barber_id']) || !empty($_POST["barber_name"]) || !empty($_POST["barber_age"])) {
        
        $barber_id = isset($_POST['barber_id']) ? $_POST['barber_id'] : '';
        $barber_name = isset($_POST['barber_name']) ? $_POST['barber_name'] : '';
        $barber_age= isset($_POST['barber_age']) ? $_POST['barber_age'] : '';

    
        $con = mysqli_connect("localhost", "root", "", "decorito");
        if (!$con) {
            die("Connection failed: " . mysqli_connect_error());
        }

       
        $barber_id = mysqli_real_escape_string($con, $barber_id);
        $barber_name = mysqli_real_escape_string($con, $barber_name);
        $barber_age = mysqli_real_escape_string($con, $barber_age);

      
        $sql = "DELETE FROM barber WHERE 1";

        if (!empty($barber_id)) {
            $sql .= " AND Id='$barber_id'";
        }
        if (!empty($barber_name)) {
            $sql .= " AND FullName='$barber_name'";
        }
        if (!empty($barber_age)) {
            $sql .= " AND Age='$barber_age'";
        }

       
        if (mysqli_query($con, $sql)) {
            echo "<h3>Barber(s) deleted successfully</h3>";
        } else {
            echo "<h1>rror deleting barber: </h1>E" . mysqli_error($con);
        }

        
        mysqli_close($con);
    } else {
        echo "<h1>At least one field is required for deletion.</h1>";
    }
}
?>

