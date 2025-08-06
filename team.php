<?php
require 'connection.php';

$avgQuery = "
    SELECT b.barberID, b.Name as barberName, AVG(r.rating) as avgRating 
    FROM ratingBarber r
    JOIN barber b ON r.barberID = b.barberID
    GROUP BY b.Name
";

$avgResult = mysqli_query($con, $avgQuery);

if (!$avgResult) {
    die("Query failed: " . mysqli_error($con));
}


$ratings = [];
while ($avgRow = mysqli_fetch_assoc($avgResult)) {
    $ratings[$avgRow['barberID']] = $avgRow['avgRating'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Our Barber Team</title>
    <style>
   *{
    margin: 0;
    padding: 0;
}
.logo{
  
    font-size: 35px;
    font-family: Arial;
    padding-left: 20px;
    float: left;
    padding-top: 10px;
    margin-top: 5px
}


.menu {
    width: 400px;
    float: left;
    height: 100px;
}

ul {
    float: left;
    display: flex;
    justify-content: center;
    align-items: center;
}

ul li {
    list-style: none;
    margin-left: 42px; 
    margin-top: 17px;
    font-size: 20px;
}

ul li a {
    text-decoration: none;
    color: black;
    font-family: Arial;
    font-weight: bold;
    transition: 0.4s ease-in-out;
}

ul li a:hover {
    color: blue;
}

body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-image: linear-gradient(52deg, rgba(163, 163, 163, 0.09) 0%, rgba(163, 163, 163, 0.09) 33.3%,rgba(100, 100, 100, 0.09) 33.3%, rgba(100, 100, 100, 0.09) 66.6%,rgba(162, 162, 162, 0.09) 66.6%, rgba(162, 162, 162, 0.09) 99%),linear-gradient(258deg, rgba(193, 193, 193, 0.06) 0%, rgba(193, 193, 193, 0.06) 33.3%,rgba(169, 169, 169, 0.06) 33.3%, rgba(169, 169, 169, 0.06) 66.6%,rgba(92, 92, 92, 0.06) 66.6%, rgba(92, 92, 92, 0.06) 99%),linear-gradient(129deg, rgba(45, 45, 45, 0.03) 0%, rgba(45, 45, 45, 0.03) 33.3%,rgba(223, 223, 223, 0.03) 33.3%, rgba(223, 223, 223, 0.03) 66.6%,rgba(173, 173, 173, 0.03) 66.6%, rgba(173, 173, 173, 0.03) 99%),linear-gradient(280deg, rgba(226, 226, 226, 0.06) 0%, rgba(226, 226, 226, 0.06) 33.3%,rgba(81, 81, 81, 0.06) 33.3%, rgba(81, 81, 81, 0.06) 66.6%,rgba(186, 186, 186, 0.06) 66.6%, rgba(186, 186, 186, 0.06) 99%),linear-gradient(85deg, rgba(225, 225, 225, 0.04) 0%, rgba(225, 225, 225, 0.04) 33.3%,rgba(95, 95, 95, 0.04) 33.3%, rgba(95, 95, 95, 0.04) 66.6%,rgba(39, 39, 39, 0.04) 66.6%, rgba(39, 39, 39, 0.04) 99%),linear-gradient(128deg, rgba(184, 184, 184, 0.06) 0%, rgba(184, 184, 184, 0.06) 33.3%,rgba(0, 0, 0, 0.06) 33.3%, rgba(0, 0, 0, 0.06) 66.6%,rgba(140, 140, 140, 0.06) 66.6%, rgba(140, 140, 140, 0.06) 99.89999999999999%),linear-gradient(323deg, rgba(40, 40, 40, 0.07) 0%, rgba(40, 40, 40, 0.07) 33.3%,rgba(214, 214, 214, 0.07) 33.3%, rgba(214, 214, 214, 0.07) 66.6%,rgba(190, 190, 190, 0.07) 66.6%, rgba(190, 190, 190, 0.07) 99.89999999999999%),linear-gradient(61deg, rgba(230, 230, 230, 0) 0%, rgba(230, 230, 230, 0) 33.3%,rgba(241, 241, 241, 0) 33.3%, rgba(241, 241, 241, 0) 66.6%,rgba(55, 55, 55, 0) 66.6%, rgba(55, 55, 55, 0) 99%),linear-gradient(0deg, #2625e3,#0bbaef);}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

h1 {
    text-align: left left;
    margin-bottom: 20px;
}

p {
    text-align: center;
    margin-bottom: 40px;
}

.barber {
    display: flex;
    background-color: #fff;
    margin: 50px; 
    padding: 15px;
    border-radius: 50px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.barber img {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 20px;
}

.barber-info h2 {
    margin-top: 0;
    margin-bottom: 10px;
}

.icons {
    display: flex;
    justify-content: center;
}

.icons a {
    margin: 0 5px; 
    font-size: 90px;
    color: #333;
    text-decoration: none;
    transition: color 0.3s ease-in-out;
}

.icons a:hover {
    color: blue; 
}

.iconnn img {
    width: 100px; 
    height: auto; 
}

.icons ion-icons {
    color: #ce3000;
}
.rating {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 10px;
        }
        .star {
            font-size: 25px;
            color: #ffd700;
            margin: 0 2px;
        }
    </style>
  
</head>
<body>
<div class="iconnn"> <img src="logo" alt="Logo"> </div>
<h2 class="logo">DECORITO</h2>

<div class="menu">
    <ul>
        <li><a href="index.php">HOME</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="team.php">Team</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="shop.php">Shop</a></li>
    </ul>
</div>
<br><br><br><br><br>
<h1>Our Barber Team</h1>
<p>Meet our team of expert barbers, each with their own unique skills and experiences.</p>

<div class="container">
<?php
$barbers = [
    ['id' => 1, 'name' => 'Mohammad Mariam', 'img' => 'Mohammad.jfif', 'skills' => 'Specializing in modern barbershops', 'experience' => '7 years', 'age' => '25 years', 'country' => 'Lebanon, Kuait'],
    ['id' => 2, 'name' => 'Nizar Al Kaddi', 'img' => 'Nizar.jfif', 'skills' => 'Expert in classic cuts', 'experience' => '30 years', 'age' => '55 years', 'country' => 'Lebanon, Kuait'],
    ['id' => 3, 'name' => 'Ahmad Kaddour', 'img' => 'Ahmad.jfif', 'skills' => 'Master of fades', 'experience' => '6 years', 'age' => '26 years', 'country' => 'Lebanon, Germany'],
    ['id' => 4, 'name' => 'Mohamad Nour', 'img' => 'im1.jpeg', 'skills' => 'Master of fades', 'experience' => '8 years', 'age' => '31 years', 'country' => 'Lebanon'],
    ['id' => 5, 'name' => 'Nouh Obeaid ', 'img' => 'im2.jpeg', 'skills' => 'Master of fades', 'experience' => '10 years', 'age' => '35 years', 'country' => 'Lebanon'],
    ['id' => 6, 'name' => 'George Fahham', 'img' => 'im5.jpeg', 'skills' => 'Master of fades', 'experience' => '15 years', 'age' => '52 years', 'country' => 'Lebanon'],
    ['id' => 7, 'name' => 'Abed Al Haddi', 'img' => 'im33.jpeg', 'skills' => 'Master of fades', 'experience' => '10 years', 'age' => '36 years', 'country' => 'Lebanon'],
    ['id' => 8, 'name' => 'Louey Sallam', 'img' => 'im44.jpeg', 'skills' => 'Master of fades', 'experience' => '9 years', 'age' => '34 years', 'country' => 'Lebanon'],

];

foreach ($barbers as $barber) {
    $rating = isset($ratings[$barber['id']]) ? $ratings[$barber['id']] : 0;
    $stars = str_repeat('<span class="star">&#9733;</span>', round($rating));
    echo "
    <div class='barber'>
        <div class='barber-info'>
            <h2>{$barber['name']}</h2>
            <img src='{$barber['img']}' alt='Barber'>
            <div class='icons'>
                <a href='https://www.facebook.com/profile.php?id=100054170163140'><ion-icon name='logo-facebook'></ion-icon></a>
                <a href='#'><ion-icon name='logo-instagram'></ion-icon></a>
            </div>
            <div class='rating'>$stars</div>
            <p><strong>Skills:</strong> {$barber['skills']}</p>
            <p><strong>Experience:</strong> {$barber['experience']}</p>
            <p><strong>Age:</strong> {$barber['age']}</p>
            <p><strong>Country:</strong> {$barber['country']}</p>
        </div>
    </div>";
}
?>
</div>

<script src="https://unpkg.com/ionicons@5.4.0/dist/ionicons.js"></script>
</body>
</html>
