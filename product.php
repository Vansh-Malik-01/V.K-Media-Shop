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

	<title>Product page</title>
</head>
<body>
	<?php require("element/nav.php") ?>


<div class="container">
	<?php 

	$cat = $_GET['category_name'];

	$product_heading = str_replace("-", " ", $cat);

	$product_heading = ucfirst($product_heading);//ucfirst se first letter bada ho jata hai kisi bhi word ka


	$check_table_query = "SHOW TABLES LIKE 'product'";
				$result = $db->query($check_table_query);
				if ($result->num_rows != 0) {
					echo '<div class="row">

					<h1 class="my-5 text-center">'.$product_heading.'</h1>

					';

					// $product_sql = "SELECT * FROM product WHERE category='$cat_url'";
					$product_sql = $db->query("SELECT * FROM product WHERE category='$cat' ORDER BY id DESC");
					while ($pro_data = $product_sql->fetch_assoc()) {
						echo '
						<div class="col-md-3">
							<a href="'.$domain.'product-details/'.$pro_data['id'].'" >	<div class="card rounded-0 mb-4">
									<img src="'.$domain.'product_pic/'.$pro_data['product_pic'].'" class="w-100" >
									<div class="card-body rounded-0" style="background: #e5e5e5;">
										<label class="fs-6 text-dark">'.$pro_data['product_name'].'</label><br>

												<label class="fs-6 text-dark">&#8377; '.$pro_data['product_amount'].'</label>
									</div>
								</div></a>
							</div>

						';
					}

					echo '</div>';
				}

	 ?>
</div>
<?php require("element/footer.php") ?>
</body>
</html>