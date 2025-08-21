<?php 

require("db.php");

$ods = $_POST['ods'];
$o_date = $_POST['o_date'];
$all_data = [];

  	$check_table_query = "SHOW TABLES LIKE 'receive_order'";
  	$result = $db->query($check_table_query);

	if ($result->num_rows != 0) {
  	 
		$response = $db->query("SELECT * FROM receive_order WHERE order_status='$ods' AND order_date='$o_date'");

		while ($data = $response->fetch_assoc()) {
			array_push($all_data, $data);//array_push me array ko store kiya jata hai while loop se 1 1 kr ke data aata hai lekin hame 1 sath sara data send karna hai to uske liye ye hai isme pahela parameter vo hai ki kisme array store karna hai or dusra vo hai jisme array baar baar aa raha hai
		}
		echo json_encode($all_data);
  	}

 ?>