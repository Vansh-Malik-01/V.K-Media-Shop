<?php 
require("db.php");

$fullname = mysqli_real_escape_string($db,strip_tags($_POST['fullname']));//mysqli_real_escape_string ka use hacking se bachane me hota hai
// strip_tag lagane se ye tag ko remove kr deta hai or plain text me convert kr deta hai 
$mobile = mysqli_real_escape_string($db,strip_tags($_POST['mobile']));
$email = mysqli_real_escape_string($db,strip_tags($_POST['email']));
$password = mysqli_real_escape_string($db,strip_tags($_POST['password']));
$address = mysqli_real_escape_string($db,strip_tags($_POST['address']));

$password = md5($password);

$current_date= date('Y-m-d');

$check = $db->query("SHOW TABLES LIKE 'register'");


if ($check->num_rows != 0) { 
    $check_user = $db->query("SELECT * FROM register WHERE email='$email'");
        	if ($check_user->num_rows != 0) {
        		echo "User already exist";
        	}
        	else{
        	$data_store = $db->query("INSERT INTO register(fullname, mobile, email, address, password, date) VALUES('$fullname', '$mobile', '$email', '$address','$password', '$current_date')");

			      if ($data_store) {
			          echo "success";
			      } else {
			 echo "Data store failed";
		}
     }
} else {
    // Table does not exist, create the table
    $create_table = $db->query("CREATE TABLE register(
        id INT(11) NOT NULL AUTO_INCREMENT,
        fullname VARCHAR(255),
        mobile VARCHAR(100),
        email VARCHAR(200),
        address MEDIUMTEXT,
        password VARCHAR(255),
        date Date,
        PRIMARY KEY(id)
    )");

    if ($create_table) {
        	$check_user = $db->query("SELECT * FROM register WHERE email='$email'");
        	if ($check_user->num_rows != 0) {
        		echo "User already exist";
        	}
        	else{
        		$data_store = $db->query("INSERT INTO register(fullname, mobile, email,address, password, date) VALUES('$fullname', '$mobile', '$email', '$address', '$password', '$current_date')");

			        if ($data_store) {
			            echo "success";
			        } else {
			            echo "Data store failed";
			        }
        	}
    	} 
    else {
        echo "Table not found";
    }
}




 ?>


