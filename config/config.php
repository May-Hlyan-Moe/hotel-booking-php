<?php

try {

    // host
    define("HOST", "localhost");

    //dbname
    define("DBNAME", "hotel-booking");

    //user
    define("USER", "root");

    //password
    define("PASS", "");


    $conn = new PDO("mysql:host=" . HOST . ";dbname=" . DBNAME, USER, PASS);

    // $conn = new PDO("mysql:host=".HOST.";
    //                 dbname=".DBNAME."",
    //                 USER,
    //                 PASS);


    // if($conn == true) {
    //     echo "db connection is a success";
    // } else {
    //     echo "error";
    // }

}  catch(PDOException $e)  {

    echo $e -> getMessage();

}
