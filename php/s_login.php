<?php 
require("db.php");

$email = mysqli_real_escape_string($db,$_POST['email']);//mysqli_real_escape_string ka use hacking se bachane me hota hai
$password = mysqli_real_escape_string($db,md5($_POST['password']));



$check = $db->query("SHOW TABLES LIKE 'register'");


if ($check->num_rows != 0) {
	$check_email = $db->query("SELECT email FROM register WHERE email='$email'");
	if ($check_email->num_rows !=0) {
		$check_password = $db->query("SELECT email,password FROM register WHERE email='$email' AND password='$password'");
		if ($check_password->num_rows !=0) {
			$c_email = base64_encode($email);
			$c_time = time()+(60*60*24*365);//time method current time nikalta hai

			setcookie("_aut_ui_",$c_email,$c_time,'/');//cookie ka use session ki trah hota hai pr isme jb tk user apne app logout nahi karta tb tk vo login raheta hai or session me browser cut hone pr user logout ho jata hai or cookie k dusre parameter me vo likte hai jiski cookie store karni hai or third parameter me time likte hai or time second k andar likte hai or foutht parameter me ye likte hai ki cookie kis page se read ho sakti hai agar sabhi page se read karni hai to '/' likege
			echo "success";
		}
		else{
			echo "Wrong password";
		}
	}
	else{
		echo "You are not a registered user";
	}
}
else{
	echo "Table not created";
}

 ?>