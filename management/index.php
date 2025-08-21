<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Admin pannel</title>
	<script type="text/javascript" src="../js/jqury.js"></script>

	<link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
	<script type="text/javascript" src="../js/bootstrap.bundle.min.js"></script>

	<!-- bootstrap css cdn -->
	<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> -->
	
	<!-- bootstrap js cdn -->

	<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script> -->
	
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

	<style>
	body{
		margin: 0;
		padding: 0;
	}

	.main-container{
		width: 100%;
		height: 100vh;
	}

	.left{
		width: 18%;
		height: 100vh;
		background-color: #080429;
		overflow: auto;
	}

	.right{
		width: 82%;
		height: 100%;
		overflow: auto;

	}


/*left side menu coding*/


	.left ul{
		padding: 0;
		margin: 0;
		list-style: none;

	}

	.left ul li{
		color: white;
		border-bottom: 1px solid white;
	}

.left ul li:hover{
	background-color: white;
	color: #010c49;
}

.my_menu{
	list-style: none;
	padding: 0;
	margin: 0;
	width: 100%;

}

.my_menu li{
	width: 100%;
	padding: 7px;
	color: #fff;
	padding-left: 40px;
}

.my_menu li:hover{
	background-color: #fff;
	color: #080429;
	cursor: pointer;
}


/*right box loading coidng*/

.msg{
	width: 100%;
	height: 100vh;
	background-color: rgba(0, 0, 0, 0.7);
	position: fixed;
	top: 0;
	left: 0;
	display: flex;
	justify-content: center;
	align-items: center;
	z-index: 1000000;
}
@media(max-width:992px){
	.right{
		width: 100%;
	}
	.mobile_menu{
		position: fixed;
		top: 0;
		left: 0;
		background-color: #080429;
		width: 0%;
		height: 100vh;
		z-index: 1000000000000;
		overflow: hidden;
		transition: 0.4s;
	}
}





</style>


</head>
<body>

<div class="w-100 d-flex main-container">
	<!-- left side box codign -->

	<!-- desktop menu coding -->
	<div class="left d-none d-lg-block">
		<ul >
			<li class="px-4 py-3 menu" p_link="category">Category</li>
			<li class="px-4 py-3 menu" p_link="add_products">Add Product</li>
			<li class="px-4 py-3 menu" p_link="all_products">All Product</li>
			<li class="px-4 py-3 menu" p_link="orders">Orders</li>
		</ul>
	</div>

	<!-- mobile menu coding -->

	<div class="mobile_menu d-block d-lg-none">
		<i class="fas fa-times text-light cut fs-2 pt-4 ps-4 "></i>
		<ul class="my_menu">
			<li class="px-4 py-3 menu mm" p_link="category">Category</li>
			<li class="px-4 py-3 menu mm" p_link="add_products">Add Product</li>
			<li class="px-4 py-3 menu mm" p_link="all_products">All Product</li>
			<li class="px-4 py-3 menu mm" p_link="orders">Orders</li>
		</ul>
	</div>


<!-- right side box coding -->
	<div class="right p-3 ">
		<i class="fas fa-bars fs-4 bar pe-0 d-block d-lg-none"></i>
		<div class="u_right p-3"></div>
	</div>
</div>

<div class="msg d-none">
	
</div>


</body>

<script >
	$(document).ready(function () {
	
	// menu coding start
		$(".menu").each(function () {
			$(this).click(function () {
				var page_link = $(this).attr("p_link");
				$.ajax({
					type:"POST",
					url:"php/pages/"+page_link+".php",
					beforeSend:function () {
						var div = document.createElement("DIV");
						$(div).addClass("alert alert-primary fs-1 text-center p-5");
						$(div).html("<i class='fas fa-spinner fa-spin display-1'></i><br>Loading...");
						$(".msg").html(div);
						$(".msg").removeClass("d-none");
					},
					success:function (response) {
						$(".msg").addClass("d-none");
						$(".u_right").html(response);
					}
				});
			});
		});

		$('[p_link="category"]').click();


// mobile menu coding

$(".cut").click(function () {
	$(".mobile_menu").css({"width":"0%"});
});

$(".bar").click(function () {
	$(".mobile_menu").css({"width":"75%"});
});

$(".mm").each(function () {
	$(this).click(function () {
		$(".mobile_menu").css({"width":"0%"});
	})
});

	});
</script>

</html>