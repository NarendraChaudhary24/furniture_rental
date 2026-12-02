<?php
    $server = "x7elhu.h.filess.io";
    $username = "PASTE_YOUR_USER_HERE";
    $password = "PASTE_YOUR_PASSWORD_HERE";
    $dbname = "furniture_rental_pantopicup";
    $port = 61032;

    $dbh = mysqli_connect($server, $username, $password, $dbname, $port);
    if (!$dbh) {
        echo "Connection failed";
    }
?>