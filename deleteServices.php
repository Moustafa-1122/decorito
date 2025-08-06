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
    <h2>Delete Services</h2>
    <form action="" method="post">
        <p>Delete by Service Name: <input type="text" name="service_name" ></p>
        <p>Delete by Service Cost: <input type="number" name="service_cost" ></p>
        <p>Delete by Date Created: <input type="date" name="service_date" ></p>
        <button type="submit" name="btnDelete">Delete</button>
        <button class="btn" ><a href="showServices.php">Back</a></button>
    </form>
</body>
</html>


<?php
if (isset($_POST['btnDelete'])) {
    
    if (!empty($_POST['service_name']) || !empty($_POST["service_cost"]) || !empty($_POST["service_date"])) {
        
        $service_name = isset($_POST['service_name']) ? $_POST['service_name'] : '';
        $service_cost = isset($_POST['service_cost']) ? $_POST['service_cost'] : '';
        $service_date = isset($_POST['service_date']) ? $_POST['service_date'] : '';

    
        $con = mysqli_connect("localhost", "root", "", "decorito");
        if (!$con) {
            die("Connection failed: " . mysqli_connect_error());
        }

       
        $service_name = mysqli_real_escape_string($con, $service_name);
        $service_cost = mysqli_real_escape_string($con, $service_cost);
        $service_date = mysqli_real_escape_string($con, $service_date);

      
        $sql = "DELETE FROM service WHERE 1";

        if (!empty($service_name)) {
            $sql .= " AND Name='$service_name'";
        }
        if (!empty($service_cost)) {
            $sql .= " AND Price='$service_cost'";
        }
        if (!empty($service_date)) {
            $sql .= " AND DateCreated='$service_date'";
        }

       
        if (mysqli_query($con, $sql)) {
            echo "<h3>Service(s) deleted successfully</h3>";
        } else {
            echo "Error deleting service: " . mysqli_error($con);
        }

        
        mysqli_close($con);
    } else {
        echo "At least one field is required for deletion.";
    }
}
?>

