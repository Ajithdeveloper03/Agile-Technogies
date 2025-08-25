<?php

$to = "vijay@agileteq.in";
$subject = "Agile Technologies Enquiry Details";

$message = "
<html>
<head>
<title>Agile Technologies Enquiry Details</title>
</head>
<body>
<table>
<tr>
<th>Name :</th>
<td>  $_POST[name]</td>
</tr>
<tr>
<th>Email :</th>
<td>$_POST[email]</td>
</tr>
<tr>
<th>Mobile Number :</th>
<td>$_POST[phone]</td>
</tr>
<tr>
<th>Subject :</th>
<td>$_POST[sub]</td>
</tr>
<tr>
<th>Message :</th>
<td>$_POST[msg]</td>
</tr>
</table>
</body>
</html>
";

// Always set content-type when sending HTML email
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers
$headers .= 'From:' .$_POST["email"] . "\r\n";
// $headers .= 'Cc: inymart@gmail.com' . "\r\n";
// mail($to,$subject,$message,$headers);

if(mail($to,$subject,$message,$headers) ==true)
{
   ?><script>window.alert("Successfully Sent...");window.location.href="contact.php";</script><?php
}

else
{
    ?><script>window.alert("Failed..Try Again...");window.location.href="contact.php";</script><?php
}

?>