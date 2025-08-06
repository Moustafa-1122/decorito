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
    background-image: repeating-linear-gradient(45deg, hsla(64,83%,54%,0.05) 0px, hsla(64,83%,54%,0.05) 1px,transparent 1px, transparent 11px,hsla(64,83%,54%,0.05) 11px, hsla(64,83%,54%,0.05) 12px,transparent 12px, transparent 32px),repeating-linear-gradient(90deg, hsla(64,83%,54%,0.05) 0px, hsla(64,83%,54%,0.05) 1px,transparent 1px, transparent 11px,hsla(64,83%,54%,0.05) 11px, hsla(64,83%,54%,0.05) 12px,transparent 12px, transparent 32px),repeating-linear-gradient(0deg, hsla(64,83%,54%,0.05) 0px, hsla(64,83%,54%,0.05) 1px,transparent 1px, transparent 11px,hsla(64,83%,54%,0.05) 11px, hsla(64,83%,54%,0.05) 12px,transparent 12px, transparent 32px),repeating-linear-gradient(135deg, hsla(64,83%,54%,0.05) 0px, hsla(64,83%,54%,0.05) 1px,transparent 1px, transparent 11px,hsla(64,83%,54%,0.05) 11px, hsla(64,83%,54%,0.05) 12px,transparent 12px, transparent 32px),linear-gradient(90deg, rgb(41, 27, 158),rgb(249, 77, 212));}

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
    color: #f80000;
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
                    <li><a href="">Shop</a></li>
                    
                </ul>
            </div><br><br><br><br><br>
<div class="container">
    <h1>Our Shop</h1>
    <div class="services">
        <div class="service">
            <img src="i1" alt="Haircut">
            <h2>50$</h2>
            <p></p>
        </div>
        <div class="service">
            <img src="i2" alt="Shave">
            <h2>20$</h2>
            <p></p>
        </div>
        <div class="service">
            <img src="i3" alt="Beard Trim">
            <h2>34$</h2>
            <p></p>
        </div>
        <div class="service">
            <img src="i4" alt="Shave">
            <h2>22$</h2>
            <p></p>
        </div>
        <div class="service">
            <img src="i5" alt="Beard Trim">
            <h2>15$</h2>
            <p></p>
        </div>
        <div class="service">
            <img src="i6" alt="Shave">
            <h2>33$</h2>
            <p></p>
        </div>
        <div class="service">
            <img src="i7.jpg" alt="Beard Trim">
            <h2>20$</h2>
            <p></p>
        </div>
        <div class="service">
            <img src="i8.jpg" alt="Shave">
            <h2>10$</h2>
            <p></p>
        </div>
        <div class="service">
            <img src="i9.jpg" alt="Beard Trim">
            <h2>30$</h2>
            <p></p>
        </div>
        <div class="service">
            <img src="i10.jpg" alt="Beard Trim">
            <h2>31$</h2>
            <p></p>
        </div>
        <div class="service">
            <img src="i11.jpg" alt="Shave">
            <h2>22$</h2>
            <p></p>
        </div>
        <div class="service">
            <img src="i12.jpg" alt="Beard Trim">
            <h2>15$</h2>
            <p></p>
        </div>
        <div class="service">
            <img src="i13.jpg" alt="Beard Trim">
            <h2>45$</h2>
            <p></p>
        </div>
        <div class="service">
            <img src="i15" alt="Shave">
            <h2>27$</h2>
            <p></p>
        </div>
        <div class="service">
            <img src="i16.jpg" alt="Beard Trim">
            <h2>33$</h2>
            <p></p>
        </div>
    </div>
</div>
</body>
</html>
