<?php require("php/db.php");
 require("php/base.php");
?>

<!DOCTYPE html>
<html>
<head>
	<base href="<?php echo $domain; ?>">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<script type="text/javascript" src="js/bootstrap.bundle.min.js"></script>

	<!-- bootstrap css cdn -->
	<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> -->
	
	<!-- bootstrap js cdn -->

	<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script> -->
	
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

	<title>Product Details</title>
	<style type="text/css">
		@media(max-width:992px){
			.b_btn{
				width: 100% !important;
			}
		}
	</style>
</head>
<body>
	<?php require("element/nav.php") ?>

	<?php 

	$pro_id = $_GET['id'];

	$pro_sql = $db->query("SELECT * FROM product WHERE id='$pro_id'");

	$aa = $pro_sql->fetch_assoc();

	 ?>

	 <h1 class="mt-5 mb-3 text-center">Product Details</h1>

	 <div class="container">
	 	<div class="row">
	 		<div class="col-md-6">
	 			<img src="<?php echo $domain; ?>product_pic/<?php echo $aa['product_pic']; ?>" width="90%">
	 		</div>

	 		<div class="col-md-6 ">
	 			<div class="d-flex justify-content-center flex-column p-2">
	 			<h2><?php echo $aa['product_name']; ?></h2>
	 			<hr>
	 			<h2>&#8377; <?php echo $aa['product_amount']; ?></h2>

	 			<?php 

	 				if ($aa['product_quantity'] == 0) {
	 					echo '<h2 class="text-danger">Stock : Not Available</h2>';
	 				}
	 				else{
	 					echo '<h2 class="text-success">Stock : Available</h2>';
	 				}

	 			 ?>

	 			<label class="fs-4">Product Features</label>
	 			<?php echo $aa['product_description']; ?>
	 			</div>


	 		<?php 
       
        		if (!empty($_COOKIE['_aut_ui_'])) {
        			echo '<a href="'.$domain.'order-details/'.$pro_id.'"><button class="btn-success b_btn btn w-25 mb-3">Buy Now</button></a>';
 				}
 				else{
 					echo '<a href="'.$domain.'login"><button class="btn-success b_btn btn w-25 mb-3">Buy Now</button></a>';
 				}

    		 ?>
	 			
	 		</div>
	 	</div>
	 </div>
<?php require("element/footer.php") ?>
</body>
</html>