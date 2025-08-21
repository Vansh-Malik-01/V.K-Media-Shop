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

	<!-- bootstrap css cdn -->
	<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> -->
	
	<!-- bootstrap js cdn -->

	<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script> -->
	
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<title>V.k Media Shop</title>
</head>
<body>

	<?php require("element/nav.php") ?>
    <!-- carousel coding start -->

    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/banner1.jpg" class="d-block w-100" alt="banner1.jpg">
    </div>
    <div class="carousel-item">
      <img src="images/banner2.jpg" class="d-block w-100" alt="banner2.jpg">
    </div>
    <div class="carousel-item">
      <img src="images/banner3.jpg" class="d-block w-100" alt="banner3.jpg">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<!-- dynamic product image and other detail coding -->

<div class="container" >



	<?php 

	$check_table_query = "SHOW TABLES LIKE 'category'";
		$result = $db->query($check_table_query);
		if ($result->num_rows != 0) { 

	  	$data = $db->query("SELECT * FROM category");

	  	while ($aa = $data->fetch_assoc()) {
	  		
				$check_table_query = "SHOW TABLES LIKE 'product'";
				$result = $db->query($check_table_query);
				$cat_url = $aa['category_url'];
				$cat_name = $aa['category_name'];
				if ($result->num_rows != 0) {
					echo '<div class="row">

					<h1 class="my-5 text-center">'.$cat_name.'</h1>

					';

					// $product_sql = "SELECT * FROM product WHERE category='$cat_url'";
					$product_sql = $db->query("SELECT * FROM product WHERE category='$cat_url' ORDER BY id DESC LIMIT 4");
					while ($pro_data = $product_sql->fetch_assoc()) {
						echo '
						<div class="col-md-3 mb-2">
							<a href="'.$domain.'product-details/'.$pro_data['id'].'" >	<div class="card rounded-0">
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
			}
			  }

	 ?>

</div>
<label class="fs-4"></label>
<?php require("element/footer.php") ?>
</body>
</html>