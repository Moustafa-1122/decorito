<?php


session_start();

$error = '';

if (isset($_POST['btnLogin'])) {
    $first_name = $_POST['first_name'];
    $password = $_POST['password'];

 
   
    $con= mysqli_connect("localhost", "root","", "decorito");
    $sql = "SELECT * FROM admin WHERE username = '$first_name' AND Password = '$password'";
    $result = mysqli_query($con, $sql);
    $rows = mysqli_num_rows($result);

    if ($rows == 1) {
       
        header("location: admin.php");
    } else {
        $error = "Invalid username or password";
    }
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>body {
        background-image: linear-gradient(250deg, rgba(151, 151, 151, 0.05) 0%, rgba(151, 151, 151, 0.05) 33.333%,rgba(222, 222, 222, 0.05) 33.333%, rgba(222, 222, 222, 0.05) 66.666%,rgba(56, 56, 56, 0.05) 66.666%, rgba(56, 56, 56, 0.05) 99.999%),linear-gradient(311deg, rgba(70, 70, 70, 0.05) 0%, rgba(70, 70, 70, 0.05) 33.333%,rgba(210, 210, 210, 0.05) 33.333%, rgba(210, 210, 210, 0.05) 66.666%,rgba(137, 137, 137, 0.05) 66.666%, rgba(137, 137, 137, 0.05) 99.999%),linear-gradient(272deg, rgba(106, 106, 106, 0.05) 0%, rgba(106, 106, 106, 0.05) 33.333%,rgba(226, 226, 226, 0.05) 33.333%, rgba(226, 226, 226, 0.05) 66.666%,rgba(25, 25, 25, 0.05) 66.666%, rgba(25, 25, 25, 0.05) 99.999%),linear-gradient(90deg, rgb(159, 18, 219),rgb(240, 47, 230));
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f0f0f0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

h2 {
    font-size: 2rem;
    font-weight: bold;
    color: #333;
    text-align: center;
    padding: 2rem 0;
}

form {
    width: 20rem;
    margin: 0 auto;
    background-color: #fff;
    padding: 2rem;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
}

form label {
    display: block;
    margin: 1rem 0;
    font-size: 1.2rem;
    font-weight: bold;
}

form input[type="text"],
form input[type="password"] {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
    font-size: 1rem;
    color: #333;
    margin-bottom: 1rem;
}

form input[type="submit"] {
    width: 100%;
    padding: 0.5rem;
    background-color: pink;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.3s ease;
}

form input[type="submit"]:hover {
    background-color: #45a049;
}

</style>
</head>
<body>
   
 
<form action="loginAdmin.php" method="post">
        <p>Enter UserName: <input type="text" name="first_name" ></p>
        <p>Enter Password: <input type="password" name="password" ></p>
        <p><input type="submit" value="Login" name="btnLogin"></p>
    </form>
</body>
</html>