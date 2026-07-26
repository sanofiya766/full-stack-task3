<?php

$conn = mysqli_connect("localhost", "root", "", "validation_project");

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

?>