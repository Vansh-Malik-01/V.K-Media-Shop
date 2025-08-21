<?php 

require("db.php");

$id = $_POST['id'];

$del_sql = $db->query("DELETE FROM category WHERE id='$id'");

if ($del_sql) {
	echo json_encode( array("msg"=>"Category Deleted Successfully"));
}
else{
	echo json_encode( array("msg"=>"Category Not Deleted"));
}

 ?>