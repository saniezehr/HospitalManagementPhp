<?php

$server = "mysql:host=localhost;dbname=covid_19";
$user ="root";
$pass="";

$pdo =new PDO($server,$user,$pass);

if($pdo){
    //use this for only database connection checking
    
    // echo "<script>alert('connected')</script>";
}

?>

