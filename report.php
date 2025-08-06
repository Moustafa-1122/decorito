<!DOCTYPE html>
<html>
<head>
	<title>User Report</title>
    <style>

        body {     
    background-image: linear-gradient(330deg, rgba(225, 225, 225, 0.05) 0%, rgba(225, 225, 225, 0.05) 33.333%,rgba(114, 114, 114, 0.05) 33.333%, rgba(114, 114, 114, 0.05) 66.666%,rgba(52, 52, 52, 0.05) 66.666%, rgba(52, 52, 52, 0.05) 99.999%),linear-gradient(66deg, rgba(181, 181, 181, 0.05) 0%, rgba(181, 181, 181, 0.05) 33.333%,rgba(27, 27, 27, 0.05) 33.333%, rgba(27, 27, 27, 0.05) 66.666%,rgba(251, 251, 251, 0.05) 66.666%, rgba(251, 251, 251, 0.05) 99.999%),linear-gradient(225deg, rgba(98, 98, 98, 0.05) 0%, rgba(98, 98, 98, 0.05) 33.333%,rgba(222, 222, 222, 0.05) 33.333%, rgba(222, 222, 222, 0.05) 66.666%,rgba(228, 228, 228, 0.05) 66.666%, rgba(228, 228, 228, 0.05) 99.999%),linear-gradient(90deg, rgb(28, 20, 63),rgb(40, 160, 253));
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f5f5f5;
}

.container {

    max-width: 600px;
    margin: 20px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

header {
    text-align: center;
    margin-bottom: 20px;
}

header h1 {
    font-size: 24px;
    color: #333;
}

section {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 5px;
    color: #333;
}

input[type="text"],
textarea {
    width: 100%;
    padding: 8px;
    margin-bottom: 10px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 4px;
}

textarea {
    resize: vertical;
}

button {
    padding: 10px 20px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

button:hover {
    background-color: #0056b3;
}

    </style>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<div class="container">
		<header>
			<h1>User Report</h1>
		</header>
		<section>
			<form id="reportForm" method="post" >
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
            ?> <br><br>
        
        </select><br><br><br>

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
<br><br>


				<label for="feedback">Feedback:</label><br>
				<textarea id="feedback" name="feedback" rows="4" cols="50" required></textarea><br><br>

				<button name="btnSubmit" type="submit">Submit Report</button>
                
			</form>
		</section>
        <button><a href="appointt.php">Back</a></button>
	</div>
</body>
</html>

<?php
    if (isset($_POST['btnSubmit'])) {
        $barberID = $_POST['barber'];
        $serviceID = $_POST['service'];
        $feedback = $_POST['feedback'];

        if (!empty($barberID) && !empty($serviceID) && !empty($feedback)) {
            $con = mysqli_connect("localhost", "root", "", "decorito");

            if (!$con) {
                die("Connection failed: " . mysqli_connect_error());
            }

            $q = "INSERT INTO report (barberID, serviceID, Feedback) VALUES ('$barberID','$serviceID', '$feedback')";
            $result = mysqli_query($con, $q);

            if ($result) {
                echo "<h1>Report added successfully</h1>";
            } else {
                echo "Error: " . mysqli_error($con);
            }

            mysqli_close($con);
        } else {
            echo "Fields empty: Please Check if all the information is not empty";
        }
    }
?>
