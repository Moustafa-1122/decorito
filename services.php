<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Barbershop Services</title>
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

body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-image: linear-gradient(44deg, rgba(243, 243, 243, 0.05) 0%, rgba(243, 243, 243, 0.05) 33.333%,rgba(79, 79, 79, 0.05) 33.333%, rgba(79, 79, 79, 0.05) 66.666%,rgba(9, 9, 9, 0.05) 66.666%, rgba(9, 9, 9, 0.05) 99.999%),linear-gradient(97deg, rgba(150, 150, 150, 0.05) 0%, rgba(150, 150, 150, 0.05) 33.333%,rgba(34, 34, 34, 0.05) 33.333%, rgba(34, 34, 34, 0.05) 66.666%,rgba(40, 40, 40, 0.05) 66.666%, rgba(40, 40, 40, 0.05) 99.999%),linear-gradient(29deg, rgba(56, 56, 56, 0.05) 0%, rgba(56, 56, 56, 0.05) 33.333%,rgba(226, 226, 226, 0.05) 33.333%, rgba(226, 226, 226, 0.05) 66.666%,rgba(221, 221, 221, 0.05) 66.666%, rgba(221, 221, 221, 0.05) 99.999%),linear-gradient(90deg, rgb(163, 238, 211),rgb(149, 75, 252));}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    text-align: center;
}

.services {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}

.service {
    width: 300px;
    margin: 20px;
  
}

.service img {
    width: 100%;
    height: auto;
    border-radius: 15px;
   
}

.service h2 {
    margin-top: 10px;
}

.service p {
    color: #666;
}
.menu{
    width: 400px;
    float: left;
    height: 70px;
   
}

ul{
    float: left;
    display: flex;
    justify-content: center;
    align-items: center;
}

ul li{
    list-style: none;
    margin-left: 62px;
    margin-top: 27px;
    font-size: 20px;
}

ul li a{
    text-decoration: none;
    color: black;
    font-family: Arial;
    font-weight: bold;
    transition: 0.4s ease-in-out;
}

ul li a:hover{
    color: blue;
}
.iconnn img {
    width: 100px; 
    height: auto; 
}

</style>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="iconnn"> <img src="logo" alt="Logo"> </div>
                <h2 class="logo">DECORITO</h2>
                
            </div>

            <div class="menu">
                <ul>
                    <li><a href="index.php">HOME</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="team.php">Team</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="shop.php">Shop</a></li>
                    
                </ul>
            </div><br><br><br>
<div class="container">
    <h1>Our Services</h1>
    <div class="services">
        <div class="service">
            <img src="Hair.jpg" alt="Haircut">
            <h2>Haircut</h2>
            <p>A professional haircut to suit your style.</p>
        </div>
        <div class="service">
            <img src="baby.jpg" alt="Shave">
            <h2>Babe HairCut</h2>
            <p>Haircut for children of all ages.</p>
        </div>
        <div class="service">
            <img src="shave.jpg" alt="Beard Trim">
            <h2>Shave</h2>
            <p>A classic shave for a clean and polished look.</p>
        </div>
        <div class="service">
            <img src="styling.jpeg" alt="Shave">
            <h2>Styling</h2>
            <p>Distinctive hair combing for a more elegabt look.</p>
        </div>
        <div class="service">
            <img src="wash.jpg" alt="Beard Trim">
            <h2>Hair Wash</h2>
            <p>Wash your hair with the best types pf shampoo to maintain it.</p>
        </div>
        <div class="service">
            <img src="drink.jfif" alt="Shave">
            <h2>Drinks</h2>
            <p>There is a place designated for drinks.</p>
        </div>
        <div class="service">
            <img src="massage.jpeg" alt="Beard Trim">
            <h2>Massage</h2>
            <p>Full body and head massage.</p>
        </div>
        <div class="service">
            <img src="image11.jpg" alt="Shave">
            <h2>Shave</h2>
            <p>A classic shave for a clean and polished look.</p>
        </div>
        <div class="service">
            <img src="im55.jpeg" alt="Beard Trim">
            <h2>Beard Trim</h2>
            <p>Trim and shape your beard to perfection.</p>
        </div>
        
    </div>
</div>
</body>
</html>
