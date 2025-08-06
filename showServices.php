<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>

body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f2f2f2;
}


.btn {
    background-color: #4CAF50;
    border: none;
    color: white;
    padding: 10px 20px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 10px;
    cursor: pointer;
    border-radius: 5px;
}

.btn:hover {
    background-color: #45a049;
}


table {
    width: 80%;
    margin: 20px auto;
    border-collapse: collapse;
}

table th, table td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}

table th {
    background-color: #4CAF50;
    color: white;
}
</style>
</head>
<body>

<button class="btn" ><a href="admin.php">Back</a></button>
<button class="btn" ><a href="AddServices.php">Add</a></button>
<button class="btn" ><a href="deleteServices.php">Delete</a></button>


</body>
</html>




    <?php

   
    $con = mysqli_connect("localhost", "root", "", "decorito");

   
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    
    $sql = "SELECT * FROM service";
    $result = mysqli_query($con, $sql);

   
    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1'>
                <tr>
                    <th>Name</th>
                    <th>Cost</th>
                    <th>DateCreated</th>
                  
                </tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                      <td>" . $row["Name"] . "</td>
                      <td>" . $row["Cost"] . "</td>
                      <td>" . $row["DateCreated"] . "</td>
                     
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "0 results";
    }

  
    mysqli_close($con);

    ?>
