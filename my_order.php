<?php require("php/db.php"); 
require ("php/base.php");
?>

<!DOCTYPE html>
<html>
<head>
	<base href="<?php echo $domain; ?>">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<script type="text/javascript" src="js/bootstrap.bundle.min.js"></script>
	<script type="text/javascript" src="js/jqury.js"></script>

	<!-- bootstrap css cdn -->
	<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> -->
	
	<!-- bootstrap js cdn -->

	<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script> -->
	
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

	<title>Product Details</title>
</head>
<body>
	<?php require("element/nav.php") ?>

	 <h1 class="mt-5 mb-3 text-center">My Orders</h1>

	 <div class="container">
	 	<div class="row">
	 		<div class="col-md-3"></div>

	 		<div class="col-md-6">
	 			<h2 class="mt-2 mb-3">Pending Orders</h2>
	 			<?php 

	 			$user_email = base64_decode($_COOKIE['_aut_ui_']);

	 			$get_data = $db->query("SELECT * FROM receive_order WHERE c_email = '$user_email' AND order_status='pending'");
	 			while ($data = $get_data->fetch_assoc()) {
	 				$date = date_create($data['order_date']);//isme wo date hai jise change karna hai
	 				$c_date = date_format($date,"d-F-Y");//isme pahele vo date dalte hai jiska format change karna hai or dusri vo jon sa format chaiye
	 				// isme agar small y dale ge to year k only last 2 digit aayege or Y dalne se pura aayega or small m dalne se month number me aayega or M dalne se 3 digit aayege month k or F dalne se pura name aayega 
	 				echo'
	 				<div class="d-flex align-items-center mb-3 border p-2">
	 				<div>
	 					<img src="'.$domain.'product_pic/'.$data['p_pic'].'" width="150">
	 				</div>

	 				<div class="ps-4">
	 					<p class="fs-5 p-0 m-0">'.$data['p_name'].'</p>
	 					<p class="fs-6 p-0 m-0">&#8377; '.$data['tp_amount'].'</p>
	 					<p class="fs-6 p-0 m-0">Quantity : '.$data['p_qty'].'</p>
	 					<p class="fs-6 p-0 m-0">Order Id : '.$data['id'].'</p>
	 					<p class="fs-6 p-0 m-0">Order Date : '.$c_date.'</p>
	 				</div>
	 				</div>
	 				';
	 			}

	 			 ?>
	 			 <hr>
	 			 <h2 class="my-4">Complete Orders</h2>
	 			<?php 

	 			$user_email = base64_decode($_COOKIE['_aut_ui_']);

	 			$get_data = $db->query("SELECT * FROM receive_order WHERE c_email = '$user_email' AND order_status='completed'");
	 			while ($data = $get_data->fetch_assoc()) {
	 				$date = date_create($data['order_date']);//isme wo date hai jise change karna hai
	 				$c_date = date_format($date,"d-F-Y");//isme pahele vo date dalte hai jiska format change karna hai or dusri vo jon sa format chaiye
	 				echo'
	 				<div class="d-flex align-items-center mb-3 border p-2">
	 				<div>
	 					<img src="'.$domain.'product_pic/'.$data['p_pic'].'" width="150">
	 				</div>

	 				<div class="ps-4">
	 					<p class="fs-5 p-0 m-0">'.$data['p_name'].'</p>
	 					<p class="fs-6 p-0 m-0">&#8377; '.$data['tp_amount'].'</p>
	 					<p class="fs-6 p-0 m-0">Quantity : '.$data['p_qty'].'</p>
	 					<p class="fs-6 p-0 m-0">Order Id : '.$data['id'].'</p>
	 					<p class="fs-6 p-0 m-0">Order Date : '.$c_date.'</p>
	 				</div>
	 				</div>
	 				';
	 			}

	 			 ?>
	 		</div>

	 		<div class="col-md-3"></div>
	 	</div>
	 </div>
<?php require("element/footer.php") ?>
</body>
</html>