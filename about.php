<?php
$q="select appoint.*,u.FirstName,u.LastName from appointment appont,user u where appoint.id=u.userID";
$q = "SELECT appoint.*, u.FirstName, u.LastName FROM appointment appoint, user u WHERE appoint.id = u.userID";




?>






<!DOCTYPE html>
<html>
<head>
    <title>Appointment Page</title>
    <link rel="stylesheet" href="appoint.css">
    <style>
        
body {
    background: transparent ;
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
    background-color: #4CAF50;
    color: #fff;
    border: none;
    border-radius: 4px;
    font-size: 1rem;
   
  
}

input[type="submit"]:hover {
    background-color: blue;
}


    </style>
</head>
<body>
    <div name="main">
    <h2>Appointment Time</h2>
    <form action="appoint.php" method="post">
       
        <label for="phone_number">Phone Number:</label><br>
        <input type="tel"  name="phone_number" required><br>
        <label for="date">Date:</label><br>
        <input type="date"  name="date" required><br>
        <label for="barber">Barber:</label><br>
        <select  name="barber" required>
            <option value="Nizar Al kadi">Nizar Al kadi</option>
            <option value="Mohammad Mariam">Mohammad Mariam</option>
            <option value="Mohamad Nour">Mohamad Nour</option>
            <option value="Gearge Fahham">Gearge Fahham</option>
            <option value="Mohammad al kadi">Mohammad al kadi</option>
            <option value="Nouh Obead">Nouh Obead</option>
            <option value="Hussein Chamma">Hussein Chamma</option>
            <option value="Ahmad Kaddour">Ahmad Kaddour</option>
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
        
   
    <h2>Choose a Services</h2> 
    <label for="service">Services:</label><br>
        <select id="service" name="service" required>
            <option value="Haircut">Haircut(50$)</option>
            <option value="Shave">Shave(20$)</option>
            <option value="Hair and Shave">Hair And Shave(70$)</option>
            <option value="HairCut and Wash">HairCUt And Wash(55$)</option>
            <option value="Hiarcut and Styling">HiarCut and Styling(60$)</option>
            <option value=" Styling"> Styling(10$)</option>
            <option value="Skin Cleaning ">Skin Cleaning(20$)</option>
            <option value="Massage">Massage(30$)</option>
            <option value="Massage and Mask">Massage And Mask(45$)</option>
            <option value="Massage and SkinCleaning">Massage and Skin Cleaning(50$)</option>
            <option value="Mask">Mask(15$)</option>
            
            
        </select><br>

  <br>
                <input type="submit" value="Submit Appointment" name="btnSubmit">
                <br>
               
                <br>
             </form>
             <a href="index.php"><input  type="submit" value="HomePage" name="btnHome"></a> 
             <a href="appointt.php"><input  type="submit" value="Back" name="btnHome"></a> 
             </div>
            </body>
</html>

<?php
if (isset($_POST['btnSubmit'])) {
    if ($_POST['phone_number'] && $_POST["date"] && $_POST["barber"] && $_POST["time"] && $_POST["service"]) {
        $phone_number = $_POST['phone_number'];
        $date = $_POST['date'];
        $barber = $_POST['barber'];
        $time = $_POST['time'];
        $service = $_POST['service'];

     $con = mysqli_connect("localhost", "root", "", "decorito");
       $sql="select * from appointment where Date ='$date' && Barber = '$barber' && Time = '$time'";
       $result=mysqli_query($con,$sql);
       $countUser=mysqli_num_rows($result);
       
       if($countUser==0){

       


        if (!empty($phone_number) && !empty($date) && !empty($barber) && !empty($time) && !empty($service)) {
           
            
                    $con = mysqli_connect("localhost", "root", "", "decorito");

                    $q = "INSERT INTO appointment (Phone, Date, Barber, Time,Service) VALUES ('$phone_number','$date', '$barber','$time','$service')";
                    $result = mysqli_query($con, $q);
                        
                    if ($result) {
                        echo "<h1>You have registered successfully</h1>";
                      
                        
                    } else {
                        echo "Error: " . mysqli_error($con);
                    }
                }
            }else{echo"<h1>The appointment time is not available Please choose another Time</h1>";}
        } 
        }
   
       

?>