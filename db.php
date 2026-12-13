<?php
$connection = mysqli_connect("localhost", "root", "", "animal_shelter");

if (!$connection) {
    die("Database Connection Failed");
}

echo "Database Connected Successfully";
?>