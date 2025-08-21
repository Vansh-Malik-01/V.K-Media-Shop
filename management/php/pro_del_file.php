<?php 

require("db.php");

$id = $_POST['id'];
$file = $_POST['file'];


unlink("../../product_pic/".$file);

$del_sql = $db->query("DELETE FROM product WHERE id='$id'");

if ($del_sql) {
	echo json_encode( array("msg"=>"Product Deleted Successfully"));
}
else{
	echo json_encode( array("msg"=>"Product Not Deleted"));
}




 ?>