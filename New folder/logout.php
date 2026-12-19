<?php
include "connect.php";
if(!isset($_SESSION)) 
    { 
        session_start(); 
    } 
session_destroy();
header("location:https://tps.petra.ac.id/main/index.php");
