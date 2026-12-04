<?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db_name = "Lab_5b";

    $conn = new mysqli($host, $user, $pass, $db_name);

    if ($conn->connect_error)
    {
        die("Connection failed: " . $conn->connect_error);
    }
?>
     