<?php
    if(!isset($_SESSION)) 
    { 
        session_start(); 
    } 
    $con = mysqli_connect("127.0.0.1", "root", "", "tps");
    // $event = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM acara WHERE id = 1"));
?>