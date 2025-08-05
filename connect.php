<?php
    if(!isset($_SESSION)) 
    { 
        session_start(); 
    } 
    $con = mysqli_connect("localhost", "root", "", "tps");
    // $event = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM acara WHERE id = 1"));
?>