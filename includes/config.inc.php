<?php

if (session_status() == PHP_SESSION_NONE) {
  session_start();
}  
$servername = "localhost"; //change this  accordingly
  $dBUsername = "root";
  $dBPassword = "";
  $dBName = "zag-city";
  //session_start();
  $conn=mysqli_connect($servername, $dBUsername, $dBPassword, $dBName);
  // header('content-type:application/json ; charset=UTF-8');
  // header('access-contrl-allow-origin:*');

  if (!$conn) {
    die("Connection Failed: ".mysqli_connect_error());
  }
  date_default_timezone_set('Africa/Cairo');

?>
