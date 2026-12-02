<?php
    $server = "x7elhu.h.filess.io";
    $username = "furniture_rental_pantopicup";
    $password = "d7ce14b8599ba1eda326952c57bfb00fee729511";
    $dbname = "furniture_rental_pantopicup";
    $port = 61032;

    $dbh = mysqli_connect($server, $username, $password, $dbname, $port);
    if (!$dbh) {
        die("Connection failed: " . mysqli_connect_error());
    }
?>