<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f0f0f0;
    background-image: linear-gradient(10deg, rgba(134, 134, 134, 0.05) 0%, rgba(134, 134, 134, 0.05) 33.333%,rgba(203, 203, 203, 0.05) 33.333%, rgba(203, 203, 203, 0.05) 66.666%,rgba(48, 48, 48, 0.05) 66.666%, rgba(48, 48, 48, 0.05) 99.999%),linear-gradient(295deg, rgba(90, 90, 90, 0.05) 0%, rgba(90, 90, 90, 0.05) 33.333%,rgba(23, 23, 23, 0.05) 33.333%, rgba(23, 23, 23, 0.05) 66.666%,rgba(71, 71, 71, 0.05) 66.666%, rgba(71, 71, 71, 0.05) 99.999%),linear-gradient(313deg, rgba(186, 186, 186, 0.05) 0%, rgba(186, 186, 186, 0.05) 33.333%,rgba(174, 174, 174, 0.05) 33.333%, rgba(174, 174, 174, 0.05) 66.666%,rgba(196, 196, 196, 0.05) 66.666%, rgba(196, 196, 196, 0.05) 99.999%),linear-gradient(356deg, rgba(2, 2, 2, 0.05) 0%, rgba(2, 2, 2, 0.05) 33.333%,rgba(110, 110, 110, 0.05) 33.333%, rgba(110, 110, 110, 0.05) 66.666%,rgba(207, 207, 207, 0.05) 66.666%, rgba(207, 207, 207, 0.05) 99.999%),linear-gradient(343deg, rgba(39, 39, 39, 0.05) 0%, rgba(39, 39, 39, 0.05) 33.333%,rgba(145, 145, 145, 0.05) 33.333%, rgba(145, 145, 145, 0.05) 66.666%,rgba(205, 205, 205, 0.05) 66.666%, rgba(205, 205, 205, 0.05) 99.999%),linear-gradient(90deg, rgb(227, 5, 98),rgb(215, 148, 27));
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center center;
}

h1 {
    font-size: 2rem;
    font-weight: bold;
    color: #333;
    text-align: center;
    padding: 2rem 0;
}

.form-container {
    width: 30rem;
    margin: 0 auto;
    padding: 2rem;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    background-color: rgba(255, 255, 255, 0.8);
}

.form-container p {
    margin: 1rem 0;
}

.form-container input[type="text"],
.form-container input[type="password"] {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box;
    font-size: 1rem;
    color: #333;
}

.form-container input[type="text"]:focus,
.form-container input[type="password"]:focus {
    border-color: #4CAF50;
    outline: none;
}

.form-container input[type="submit"],
.form-container input[type="reset"] {
    width: 100%;
    padding: 0.5rem;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.3s ease;
}

.form-container input[type="submit"] {
    background-color: #4CAF50;
}

.form-container input[type="submit"]:hover {
    background-color: #45a049;
}

.form-container input[type="reset"] {
    background-color: #f44336;
}

.form-container input[type="reset"]:hover {
    background-color: #da190b;
}

.form-container a {
    display: block;
    width: 20rem;
    margin: 0 auto;
    padding: 1rem;
    background-color: #4CAF50;
    color: #fff;
    text-align: center;
    text-decoration: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.form-container a:hover {
    background-color: #45a049;
}

.error {
    color: black;
    font-size: 0.9rem;
}
</style>

</head>
<body>
    <?php
        require 'connection.php';

        $first_name = $last_name = $email = $pass = $confPass = '';
        $errors = [];

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $first_name = $_POST["firstName"];
            $last_name = $_POST["lastName"];
            $email = $_POST["email"];
            $pass = $_POST["password"];
            $confPass = $_POST["confirmPassword"];

            if (empty($first_name) || empty($last_name) ||  empty($email) ||  empty($pass) || empty($confPass)) {
                $errors['general'] = "All fields are required.";
            } elseif ($pass != $confPass) {
                $errors['password'] = "Password and confirm password do not match.";
            } elseif (strlen($pass) < 8 || !preg_match("/[A-Z]/", $pass) || !preg_match("/[0-9]/", $pass)) {
                $errors['password'] = "Password must be at least 8 characters long and include at least one capital letter and one number.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = "Invalid email format.";
            } else {
                $con = new mysqli("localhost", "root", "", "decorito");
                if ($con->connect_error) {
                    die("Connection failed: " . $con->connect_error);
                }

                $stmt = $con->prepare("SELECT * FROM user WHERE Email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $stmt->store_result();

                if ($stmt->num_rows == 0) {
                    $hashedPass = password_hash($pass, PASSWORD_BCRYPT);
                    $stmt = $con->prepare("INSERT INTO user (FirstName, LastName, Email, Password) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("ssss", $first_name, $last_name, $email, $hashedPass);

                    if ($stmt->execute()) {
                        echo "<h1>You have registered successfully</h1>";
                        header("Location: index.php");
                        exit();
                    } else {
                        $errors['general'] = "Error: " . $stmt->error;
                    }

                    $stmt->close();
                } else {
                    $errors['general'] = "User with this email already exists.";
                }

                $con->close();
            }
        }
    ?>

    <main>
        <h1>Sign Up</h1>
        <?php if (!empty($errors['general'])) { ?>
            <p class="error"><?php echo $errors['general']; ?></p>
        <?php } ?>
        <div class="form-container">
            <form action="insertUser.php" method="post">
                <input type="text" id="firstName" name="firstName" placeholder="First Name" value="<?php echo htmlspecialchars($first_name); ?>" required>
                <br><br>
                <input type="text" id="lastName" name="lastName" placeholder="Last Name" value="<?php echo htmlspecialchars($last_name); ?>" required>
                <br><br>
                <input type="text" id="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($email); ?>" required>
                <br><br>
                <?php if (!empty($errors['email'])) { ?>
                    <p class="error"><?php echo $errors['email']; ?></p>
                <?php } ?>
                <input type="password" id="password" name="password" placeholder="Password" value="<?php echo htmlspecialchars($pass); ?>" required>
                <br><br>
                <?php if (!empty($errors['password'])) { ?>
                    <p class="error"><?php echo $errors['password']; ?></p>
                <?php } ?>
                <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm Password" value="<?php echo htmlspecialchars($confPass); ?>" required>
                <br><br>
                <input type="submit" value="Sign Up">
                <br><br><br><br><br><br><br>
            
            <a href="index.php">Back to Login</a>
        </div>
    </main>
    </form>
</body>
</html>
