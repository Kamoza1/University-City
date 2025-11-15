<?php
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
// require_once 'config.inc.php';
$email  =$_POST['email'];

$token = bin2hex(random_bytes(16));


$token_hash =hash("sha256",$token);

$expiry=date("Y-m-d H:i:d" ,time() + 60 * 30);


$sql="UPDATE  password_reset 
      SET reset_token_hash =?,
          reset_token_expires_at =?
          WHERE email=?
          ";
 

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("sss",$token_hash,$expiry,$email);
$stmt->execute();

if($mysqli->affected_rows){
 $mail=   require __DIR__ ."../mailer.php";

 $mail->setFrom("ahmedkhalifamohamed20@gmail.com");
 $mail->addAddress($email);
 $mail->Subject = "Password Reset";
 $mail->Body = <<<END
    Click <a href="http://example.com/reset-password.php?token=$token">here</a>
    to reset your password

    END;
    
    try{

        $mail->send();
    }catch(Exception $e){
        echo"Message could not be sent . Mailer error : {$mail->ErrorInfo}";
    }


}

echo "<script type='text/javascript'>
alert('Message sent, please check your inbox.');
window.location.href = '../index.php';
</script>";    


