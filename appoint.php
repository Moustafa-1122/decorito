<!DOCTYPE html>
<html>
<head>
    <title>Appointment Page</title>
    <link rel="stylesheet" href="appoint.css">
    <style>
        body {
            background: transparent;
            width: 60%;
            margin: 0 auto;
            background-image: linear-gradient(330deg, rgba(225, 225, 225, 0.05) 0%, rgba(225, 225, 225, 0.05) 33.333%,rgba(114, 114, 114, 0.05) 33.333%, rgba(114, 114, 114, 0.05) 66.666%,rgba(52, 52, 52, 0.05) 66.666%, rgba(52, 52, 52, 0.05) 99.999%),linear-gradient(66deg, rgba(181, 181, 181, 0.05) 0%, rgba(181, 181, 181, 0.05) 33.333%,rgba(27, 27, 27, 0.05) 33.333%, rgba(27, 27, 27, 0.05) 66.666%,rgba(251, 251, 251, 0.05) 66.666%, rgba(251, 251, 251, 0.05) 99.999%),linear-gradient(225deg, rgba(98, 98, 98, 0.05) 0%, rgba(98, 98, 98, 0.05) 33.333%,rgba(222, 222, 222, 0.05) 33.333%, rgba(222, 222, 222, 0.05) 66.666%,rgba(228, 228, 228, 0.05) 66.666%, rgba(228, 228, 228, 0.05) 99.999%),linear-gradient(90deg, rgb(28, 20, 63),rgb(40, 160, 253));
            background-size: cover;
            background-position: center;
        }

        div[name="main"] {
            width: 80%;
            margin: 0 auto;
        }

        form {
            width: 30rem;
            margin: 0 auto;
            padding: 2rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            background-color: rgba(255, 255, 255, 0.5);
        }

        h2 {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        input[type="tel"],
        input[type="date"],
        select {
            width: calc(100% - 10px);
            padding: 0.5rem;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 1rem;
        }

        input[type="submit"] {
            width: 100%;
            padding: 0.8rem;
            background-color: #5AA6F7;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
        }

        input[type="submit"]:hover {
            background-color: blue;
        }
        input[type="button"] {
            width: 23%;
            padding: 0.8rem;
            background-color: #5AA6F7;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
        }

        input[type="button"]:hover {
            background-color: blue;
        }
    </style>
</head>
<body>
<div name="main">
    <h2>Appointment Time</h2>
    <form action="appoint.php" method="post">
        <?php
    
        session_start();

     
        if (isset($_SESSION['user'])) {
           
            $userID = $_SESSION['user']['userID'];

           
            $con = mysqli_connect("localhost", "root", "", "decorito");

       
            if (mysqli_connect_errno()) {
                echo "Failed to connect to MySQL: " . mysqli_connect_error();
            }

          
            $sql = "SELECT FirstName, LastName FROM user WHERE userID = '$userID'";
            $result = mysqli_query($con, $sql);

        
            if (mysqli_num_rows($result) > 0) {
        
                $userData = mysqli_fetch_assoc($result);
                $userFullName = $userData['FirstName'] . " " . $userData['LastName'];

                
                echo "<label for='user_name' style='font-weight: bold;'>Name:</label><br>";
                echo "<input type='text' value='$userFullName' style='border: 1px solid #ccc; padding: 8px; border-radius: 5px;' readonly><br><br>";
                
            } else {
          
                echo "<p>User details not found</p>";
            }

           
            mysqli_close($con);
        } else {
           
            header("location: login.php");
            exit(); 
        }
        ?>

        
        <label for="phone_number">Phone Number:</label><br>
        <input type="tel" name="phone_number" required><br>

  
        <label for="date">Date:</label><br>
        <input type="date" name="date" required><br>

   
        <label for="barber">Barber:</label><br>
        <select name="barber" required>
            <?php
           
            $con = mysqli_connect("localhost", "root", "", "decorito");

        
            if (mysqli_connect_errno()) {
                echo "Failed to connect to MySQL: " . mysqli_connect_error();
            }

          
            $sql = "SELECT barberID, Name FROM barber";
            $result = mysqli_query($con, $sql);

           
            if (mysqli_num_rows($result) > 0) {
             
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<option value='" . $row['barberID'] . "'>" . $row['Name'] . "</option>";
                }
            } else {
                echo "<option value=''>No barbers available</option>";
            }

          
            mysqli_close($con);
            ?>
        </select><br>

     
        <label for="time">Time:</label><br>
        <select id="time" name="time" required>
            <option value="10 am to 11 am">10 am to 11 am</option>
            <option value="11 am to 12 pm">11 am to 12 pm</option>
            <option value="12 pm to 1 pm">12 pm to 1 pm</option>
            <option value="1 pm to 2 pm">1 pm to 2 pm</option>
            <option value="2 pm to 3 pm">2 pm to 3 pm</option>
            <option value="3 pm to 4 pm">3 pm to 4 pm</option>
            <option value="4 pm to 5 pm">4 pm to 5 pm</option>
            <option value="5 pm to 6 pm">5 pm to 6 pm</option>
            <option value="6 pm to 7 pm">6 pm to 7 pm</option>
            <option value="7 pm to 8 pm">7 pm to 8 pm</option>
            <option value="8 pm to 9 pm">8 pm to 9 pm</option>
            <option value="9 pm to 10 pm">9 pm to 10 pm</option>
        </select><br>

       
        <h2>Choose a Service</h2>
        <label for="service">Service:</label><br>
        <select name="service" required>
            <?php
         
            $con = mysqli_connect("localhost", "root", "", "decorito");

       
            if (mysqli_connect_errno()) {
                echo "Failed to connect to MySQL: " . mysqli_connect_error();
            }

            
            $sql = "SELECT serviceID, Name FROM service";
            $result = mysqli_query($con, $sql);

         
            if (mysqli_num_rows($result) > 0) {
              
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<option value='" . $row['serviceID'] . "'>" . $row['Name'] . "</option>";
                }
            } else {
                echo "<option value=''>No services available</option>";
            }

          
            mysqli_close($con);
            ?>
        </select><br>

       
        <input type="submit" value="Submit Appointment" name="btnSubmit">
    </form>

 
    <a href="appointt.php"><input type="button" value="Back" name="btnHome"></a>
    <?php

if (isset($_POST['btnSubmit'])) {
    if ($_POST['phone_number'] && $_POST["date"] && $_POST["barber"] && $_POST["service"] && $_POST["time"]) {
    
        $phone_number = $_POST['phone_number'];
        $date = $_POST['date'];
        $barber = $_POST['barber'];
        $service = $_POST['service'];
        $time = $_POST['time'];

       
        $con = mysqli_connect("localhost", "root", "", "decorito");

      
        if (mysqli_connect_errno()) {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
        }

      
        $sql = "SELECT * FROM appointment WHERE Date = '$date' AND Time = '$time' AND BarberID = '$barber'";
        $result = mysqli_query($con, $sql);


        if (mysqli_num_rows($result) == 0) {
            
            if (isset($_SESSION['user'])) {
                $userID = $_SESSION['user']['userID'];

             
                $q = "INSERT INTO appointment (Phone, Date, BarberID, ServiceID, Time, userID) VALUES ('$phone_number','$date', '$barber', '$service', '$time', '$userID')";
                $result = mysqli_query($con, $q);

                if ($result) {
                    echo "<h1>You have an appointment successfully</h1>";
                } else {
                    echo "Error: " . mysqli_error($con);
                }
            } else {
               
                header("location: login.php");
                exit(); 
            }
        } else {
           
            echo "<h1>Sorry, the selected appointment is not available please choose another time.</h1>";
        }

        
        mysqli_close($con);
    } else {
        echo "All fields are required";
    }
}
?>

</div>
</body>
</html>
