<?php
session_start();

$error = '';

if (isset($_POST['btnLogin'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $con = mysqli_connect("localhost", "root", "", "decorito");

    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    // Prepared statement to prevent SQL injection
    $stmt = $con->prepare("SELECT * FROM user WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user_data = $result->fetch_assoc();
        // Verify the hashed password
        if (password_verify($password, $user_data['Password'])) {
            $_SESSION['user'] = $user_data;
            header("Location: appointt.php");
            exit();
        } else {
            $error = "Invalid username or password";
        }
    } else {
        $error = "Invalid username or password";
    }

    $stmt->close();
    $con->close();
}
?>

<?php


$error = '';

if (isset($_POST['btnLogin'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

 
   
    $con= mysqli_connect("localhost", "root","", "decorito");
    $sql = "SELECT * FROM admin WHERE username = '$email' AND Password = '$password'";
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
    <title>Webpage Design</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <div class="main">
        <div class="navbar">
            <div class="icon">
                <div class="iconnn"><img src="logo" alt="Logo"></div>
                <h2 class="logo">DECORITO</h2>
            </div>
            <div class="menu">
                <ul>
                    <li><a href="#">HOME</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="team.php">Team</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="shop.php">Shop</a></li>
                </ul>
            </div>
        </div>
        <div class="content">
            <h1>Welcome To <br><span>DECORITO</span> <br>BARBERSHOP FOR MEN</h1>
            <p class="par"></p>
            <button class="cn"><a href="#">APPOINTMENT</a></button>
            <form action="index.php" class="form" method="post">
                <h2>Login Here</h2>
                <input type="text" name="email" placeholder="Enter Email or User Name Here" required>
                <input type="password" name="password" placeholder="Enter Password Here" required>
                <p><input type="submit" value="Login" name="btnLogin"></p>
                <?php if ($error): ?>
                    <p style="color: red;"><?php echo $error; ?></p>
                <?php endif; ?>
                <p class="link">Don't have an account?<br>
                    <a href="insertUser.php">Sign up </a> here</a></p>
                <p class="liw">Log in with</p>
                <div class="icons">
                    <a href="https://www.facebook.com/photo/?fbid=859132081109585&set=a.280030639019735"><ion-icon name="logo-facebook"></ion-icon></a>
                    <a href="#"><ion-icon name="logo-instagram"></ion-icon></a>
                    <a href="#"><ion-icon name="logo-twitter"></ion-icon></a>
                    <a href="#"><ion-icon name="logo-google"></ion-icon></a>
                    <a href="#"><ion-icon name="logo-skype"></ion-icon></a>
                </div>
            </form>
        </div>
    </div>
    <script src="https://unpkg.com/ionicons@5.4.0/dist/ionicons.js"></script>
</body>
</html>
