<?php 

require("db.php");

$btn_type = $_POST['btn_type'];
$oid = $_POST['oid'];

$update = $db->query("UPDATE receive_order SET $btn_type='completed' WHERE id='$oid'");

if ($update) {
	echo "success";
}
else{
	echo "failed";
}



 ?>