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

	<?php 

	$pro_id = $_GET['p_id'];

	$pro_sql = $db->query("SELECT * FROM product WHERE id='$pro_id'");

	$aa = $pro_sql->fetch_assoc();

	$user_email = base64_decode($_COOKIE['_aut_ui_']);

	$user_response = $db->query("SELECT * FROM register WHERE email='$user_email'");

	$user_aa = $user_response->fetch_assoc();



	 ?>

	 <h1 class="mt-5 mb-3 text-center">Order Details</h1>

	 <div class="container">
	 	<div class="row">
	 		<div class="col-md-3"></div>

	 		<div class="col-md-6 border p-3 mb-3">
	 			<div class="d-flex">
	 				<div>
	 				<img src="<?php echo $domain; ?>product_pic/<?php echo $aa['product_pic']; ?>" width="150">
	 			</div>

	 			<div class="ms-3 d-flex justify-content-center flex-column">
	 				<h4><?php echo $aa['product_name']; ?></h4>
	 				<h5>&#8377; <?php echo $aa['product_amount']; ?></h5>
	 			</div>
	 			</div>
	 			<hr>
	 			<h4>Customer Details</h4>
	 			<table class="table table-bordered">
	 				<tr>
	 					<th>Name</th>
	 					<td><?php echo $user_aa['fullname']; ?></td>
	 				</tr>

	 				<tr>
	 					<th>Phone No.</th>
	 					<td><?php echo $user_aa['mobile']; ?></td>
	 				</tr>

	 				<tr>
	 					<th>Email Id</th>
	 					<td><?php echo $user_email; ?></td>
	 				</tr>

	 				<tr>
	 					<th>Address</th>
	 					<td><?php echo $user_aa['address']; ?></td>
	 				</tr>
	 			</table>

	 			<form class="order-frm">
	 				<label class="mb-2">Product Quantity</label>
	 				<input type="number" class="form-control product_qty mb-3" value="1">

	 				
	 				<label class="mb-2">Payment Mode</label>
	 				<div class="form-check">
					  <input class="form-check-input" type="radio" name="payment_mode" id="flexRadioDefault1" value="online">
					  <label class="form-check-label" for="flexRadioDefault1">
					    Online
					  </label>
					</div>
					<div class="form-check">
					  <input class="form-check-input" type="radio" name="payment_mode" id="flexRadioDefault2" value="cod">
					  <label class="form-check-label" for="flexRadioDefault2" >
					    Cash On Delivery
					  </label>
					</div>
					<hr>
					<button class="btn-primary btn" type="submit">Place Order</button>
	 			</form>
	 		</div>

	 		<div class="col-md-3"></div>
	 	</div>
	 </div>
<?php require("element/footer.php") ?>
</body>
</html>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
	$(document).ready(function () {
		$(".order-frm").submit(function (e) {
			e.preventDefault();
			var payment_mode = $("[name='payment_mode']:checked").val();
			if (payment_mode) {
				if (payment_mode == "online") {
					// window.location.href="pay.php?p_id=<?php echo $pro_id; ?>& p_qty="+$(".product_qty").val()+"&p_mode="+payment_mode;

					$.ajax({  
							    url: "<?php echo $domain; ?>pay.php",  
							    type: "GET",  
							    data: {  
							        p_id: <?php echo $pro_id; ?>,  
							        p_qty: $(".product_qty").val(),  
							        p_mode: payment_mode  
							    },  
							    success: function(response) { 
							    var obj = JSON.parse(response);
							    obj.amount *= 100;
							    console.log(obj);
							         function startPayment() {
							         	var options = {
								            key: obj.key ,
								            amount: obj.amount, 
								            currency:obj.currency,
								            name: obj.name,
								            description: obj.description,
								            image: obj.image,								            
								            prefill: {
								               name: obj.prefill.name,
								                email: obj.prefill.email,
								                contact: obj.prefill.contact
								            },
								            theme: {
								                "color": obj.theme.color
								            },
								            "handler": function (response) {
				                 				$.ajax({
				                 					type:"GET",
				                 					url:"<?php echo $domain; ?>php/receive_order.php",
				                 					data: {  
												        p_id: <?php echo $pro_id; ?>,  
												        p_qty: $(".product_qty").val(),  
												        p_mode: payment_mode,
												        payment_id: response.razorpay_payment_id 
												    },
												    complete: function() {
												        // complete function se bina response aaye dusre page pr redirect or jo function chalane chaye vo chala sakte hai
												        window.location.href = "<?php echo $domain; ?>my-order";
												    }
				                 				});
				                 			}
								        };
								        var rzp = new Razorpay(options);
								        rzp.open();
							         }
							          startPayment();
							    },  
							    error: function(xhr, status, error) {  
							        // Your code to handle error  
							        console.log(xhr, status, error);  
							    }  
							});  

				}
				if (payment_mode == "cod") {
					window.location.href="<?php echo $domain; ?>php/receive_order.php?p_id=<?php echo $pro_id; ?>& p_qty="+$(".product_qty").val()+"&p_mode="+payment_mode;
				}
			}
			else{
				alert("Please Select Payment Mode");
			}
		});
	});



	
</script>';
</script>