<?php 
    $servername = "localhost";
    $username = "root";
    $password = "Anvit*/123";
    $db_name = "furniture_stock";  
    $conn = mysqli_connect($servername, $username, $password, $db_name);
    if(!$conn){
        die("Connection failed".mysqli_connect_error());
    }
    echo "";
    
    ?>