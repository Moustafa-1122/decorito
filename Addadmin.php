<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert a new admin</title>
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
form input[type="password"],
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
    <h2>INSERT NEW Admin <h2>
    <form action="" method="post">
        <p>Enter Admin Name: <input type="text" name="admin_name" ></p>
        <p>Enter Password: <input type="password" name="password" required></p>
        <button type="submit" name="btnAdd">Add</button>
        <button class="btn" ><a href="admin.php">Back</a></button>
    </form>
</body>
</html>

<?php
if (isset($_POST['btnAdd'])) {
    if (isset($_POST['admin_name']) && isset($_POST["password"])) {
        $admin_name = $_POST['admin_name'];
        $password = $_POST['password'];

        if (!empty($admin_name) && !empty($password)) {
            if (strlen($password) < 8 || !preg_match("/[A-Z]/", $password) || !preg_match("/[0-9]/", $password)) {
                echo '<script>alert("Password must be at least 8 characters long and include at least one capital letter and one number");</script>';
            } else {
                $con = mysqli_connect("localhost", "root", "", "decorito");

                if (!$con) {
                    die("Connection failed: " . mysqli_connect_error());
                }

                $hashed_password = password_hash($password, PASSWORD_BCRYPT);

                $stmt = $con->prepare("INSERT INTO admin (username, Password) VALUES (?, ?)");
                $stmt->bind_param("ss", $admin_name, $hashed_password);

                if ($stmt->execute()) {
                    echo "<h1>Admin added successfully</h1>";
                } else {
                    echo "Error: " . $stmt->error;
                }

                $stmt->close();
                mysqli_close($con);
            }
        } else {
            echo "Fields empty: Please check if all the information is not empty";
        }
    }
}
?>




