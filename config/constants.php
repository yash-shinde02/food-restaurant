<?php
//Start Session
session_start();


//Create Constants tostore from repeating values
define('SITEURL', 'http://localhost/food-restaurant/');
define('LOCALHOST','localhost');
define('DB_USERNAME','root');
define('DB_PASSWORD','');
define('DB_NAME','food-restaurant');

$conn = mysqli_connect('LOCALHOST','root','') or die(mysqli_error($conn));  //Database Connection
$db_select=mysqli_select_db($conn,'food-restaurant') or die(mysqli_error($conn));


?>