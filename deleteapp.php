<?php
session_start();

if (isset($_SESSION['user'])) {
    if (isset($_GET['id'])) {
        $appointmentID = $_GET['id'];
        // Delete appointment by ID
        $con = mysqli_connect("localhost", "root", "", "decorito");

        if (mysqli_connect_errno()) {
            echo "Failed to connect to MySQL: " . mysqli_connect_error();
        }

        $sql = "DELETE FROM appointment WHERE id = '$appointmentID'";
        if (mysqli_query($con, $sql)) {
            echo "Appointment deleted successfully.";
        } else {
            echo "Error deleting appointment: " . mysqli_error($con);
        }

        mysqli_close($con);
    } else {
        echo "Appointment ID not provided.";
    }
} else {
    header("location: login.php");
    exit(); 
}
?>
