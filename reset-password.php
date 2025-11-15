<?php
$token =$_GET["token"];


$token_hash =hash("sha256",$token);
$servername = "localhost"; //change this  accordingly
$dBUsername = "root";
$dBPassword = "";
$dBName = "zag-city";
//session_start();
$mysqli=mysqli_connect($servername, $dBUsername, $dBPassword, $dBName);
// header('content-type:application/json ; charset=UTF-8');
// header('access-contrl-allow-origin:*');

if (!$mysqli) {
  die("Connection Failed: ".mysqli_connect_error());
}

$sql = "SELECT *  FROM password_reset
        WHERE reset_token_hash =?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("sss",$token_hash,$expiry,$email);
$stmt->execute();


$result = $stmt->get_result();

$user = $result->fetch_assoc();

if($user ===null){
    die("token not found");

}

if(strtotime($user["reset_token_expires_at"]) <= time()){

} 

echo "tokenis valid";