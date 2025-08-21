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
	<script src="js/jqury.js"></script>

	<!-- bootstrap css cdn -->
	<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> -->
	
	<!-- bootstrap js cdn -->

	<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script> -->
	
	
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	
	<title>Register page</title>

	<style type="text/css">
		        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
	*{
            font-family: "Poppins", serif;
            outline: none;
        }
        body{
            background: linear-gradient(90deg, #e2e2e2, #c9d6ff);
        }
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
		z-index: 100000000;
		}
        .s_row{
            border-radius: 30px;
            transition: transform 1s ease-in-out, opacity 1s ease-in-out;
        }

        .r_btn{
            background-color: #7494ec ; 
            color: white;
            
        }
        .l_btn{
            background-color: #7494ec ; 
            color: white;
            
        }
        .social_icon{
            border-radius: 10px;
            font-size: 18px;
        }
        .b_icon{
            border: none;
        }
       .login_line{
        
        background-color: #7494ec ;
       border-top-left-radius: 150px;
       border-bottom-left-radius: 150px;
       }
       .sign_line{
        background-color: #7494ec ;
        border-top-right-radius: 150px;
        border-bottom-right-radius: 150px;
       }
       .n_btn{
        background-color: transparent;
       }
       .hidden {
            opacity: 0;
            transform: translateX(-100%);
            position: absolute;
        }
        .visible {
            opacity: 1;
            transform: translateX(0);
            position: relative;
        }
        @media(max-width:768px){
        .login_line{        
        background-color: #7494ec ;
        border-top-left-radius: 150px;
        border-bottom-left-radius: 0px;
        border-top-right-radius: 150px;
       }
       .sign_line{
        background-color: #7494ec ;
        border-top-right-radius: 0px;
        border-bottom-right-radius: 150px;
        border-bottom-left-radius: 150px;       
       }
       .hidden {
            opacity: 0;
            transform: translateY(100%);
            position: absolute;
        }
        .visible {
            opacity: 1;
            transform: translateY(0);
            position: relative;
        }
      

	
	</style>
</head>
<body>
	<?php require("element/nav.php"); ?>


	<div class="row ">
            <div class="col-md-2"></div>

            <div class="col-md-8 p-5 ">
                <div class="row  s_row bg-white visible " id="sb">
                        <div class="col-md-6 p-4 mb-4">
                            <h1 class="text-center mb-4">Sign Up</h1>

    						<form class="register-frm">
                            <div class="mb-4">
                                <div class="input-group ">                                    
                                    <input type="text" required name="fullname"  class=" form-control b_icon p-2 bg-light" placeholder="Enter Your Name">
                                    <span class="input-group-text bg-light b_icon"><i class="fas fa-user text-secondary "></i></span>
                                </div>
                            </div>
    
                            <div class="mb-4">
                                <div class="input-group">                                    
                                    <input type="number" required name="mobile" class="form-control b_icon p-2 bg-light" placeholder="Enter Your Mobile No..">
                                    <span class="input-group-text bg-light b_icon"><i class="fas fa-star text-secondary "></i></span>
                                </div>
                            </div>
    
                            <div class="mb-4">
                                <div class="input-group">
                                    <input type="email" required name="email" class="form-control b_icon p-2 bg-light" placeholder="Enter Your Email Id">
                                    <span class="input-group-text bg-light b_icon"><i class="fas fa-envelope text-secondary "></i></span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="input-group">
                                  <textarea class="form-control address b_icon p-2 bg-light" name="address" rows="3" placeholder="Enter Full Address" required></textarea>
                                </div>
                            </div>
        
                            <div class="mb-4">
                                <div class="input-group">
                                    <input type="password" required name="password" class="form-control b_icon p-2 bg-light" placeholder="Enter Your Password">
                                    <span class="input-group-text bg-light b_icon"><i class="fas fa-lock text-secondary "></i></span>
                                </div>
                            </div>
        
                            <!-- <button type="submit" class="btn w-100 s_btn">Register</button> -->
                            <button class="btn r_btn w-100 ">Register Now !</button>
                            <!-- <p class="text-center mt-3 text-secondary">Or register with social platform</p> -->
    
                            <!-- <div class="row mb-4">
                                <div class="col-md-12 d-flex justify-content-center align-items-center">
                                    <i class="fas fa-user mx-2 border p-3 social_icon "></i>
                                    <i class="fas fa-user mx-2 border p-3 social_icon "></i>
                                    <i class="fas fa-user mx-2 border p-3 social_icon "></i>
                                    <i class="fas fa-user mx-2 border p-3 social_icon "></i>
                                </div>
                            </div> -->
                                
                            </form>
                        </div>
    
                        <div class="col-md-6 p-4 login_line d-flex align-items-center justify-content-center flex-column">
                            <h1 class="text-white mb-3">Welcome Back !</h1>
                            <p class="text-white">Already have an account?</p>
                            <button class="btn border-white text-white w-50 btn-oultine-ligth n_btn" id="login2Button">Login</button>
                        </div>
                    </div>
    
    <!-- login form coding -->
    
                    <div class="row  s_row bg-white hidden" id="lb">
                        <div class="col-md-6 p-4 sign_line d-flex align-items-center justify-content-center flex-column">
                            <h1 class="text-white mb-3">Hello, Welcome !</h1>
                            <p class="text-white">Don't have an account?</p>
                            <button class="btn border-white text-white w-50 btn-oultine-ligth n_btn" id="register2Button">Register</button>
                        </div>
    
                        <div class="col-md-6 p-4 mb-4">
                            <h1 class="text-center mb-4 mt-5">Login</h1>
    
                            <form class="login-frm">
    
                            <div class="mb-4">
                                <div class="input-group  mt-5">
                                    <input type="email" required name="email" class="form-control b_icon p-2 bg-light" placeholder="Enter Your Email Id">
                                    <span class="input-group-text bg-light b_icon"><i class="fas fa-envelope text-secondary "></i></span>
                                </div>
                            </div>
        
                            <div class="mb-4">
                                <div class="input-group">
                                    <input type="password" required name="password" class="form-control b_icon p-2 bg-light" placeholder="Enter Your Password">
                                    <span class="input-group-text bg-light b_icon"><i class="fas fa-lock text-secondary "></i></span>
                                </div>
                            </div>
        
                            <!-- <button type="submit" class="btn w-100 l_btn mb-5">Login</button> -->
                            <button class="w-100 btn l_btn mb-5">Login Now !</button>
                            <!-- <p class="text-center mt-3 text-secondary">Or register with social platform</p> -->
    
                            <!-- <div class="row mb-4">
                                <div class="col-md-12 d-flex justify-content-center align-items-center">
                                    <i class="fas fa-user mx-2 border p-3 social_icon "></i>
                                    <i class="fas fa-user mx-2 border p-3 social_icon "></i>
                                    <i class="fas fa-user mx-2 border p-3 social_icon "></i>
                                    <i class="fas fa-user mx-2 border p-3 social_icon "></i>
                                </div>
                            </div> -->
                               
                            </form>
                        </div>
    
                        
                    </div>

                </div>
            <div class="col-md-2"></div>
        </div>


	<div class="msg d-none"></div>
<?php require("element/footer.php") ?>
</body>
</html>

<script >
	$(document).ready(function () {

	$("#login2Button").click(function () {
        $("#sb").addClass("hidden").removeClass("visible");       
        $("#lb").removeClass("hidden").addClass("visible");
    });

    $("#register2Button").click(function () {
        $("#lb").addClass("hidden").removeClass("visible");
        $("#sb").removeClass("hidden").addClass("visible");
    });


		$(".register-frm").submit(function (e) {
			e.preventDefault();
			
			$.ajax({
				type:"POST",
				url:"<?php echo $domain; ?>php/new_user.php",
				data: new FormData(this),
				contentType:false,
				processData:false,
				beforeSend:function () {
					$(".r_btn").html("Please Wait...");
					$(".r_btn").attr("disabled","disabled");
				},
				success:function (response) {
					$(".r_btn").html("Register Now !");
					$(".r_btn").removeAttr("disabled");

					if (response.trim() === "success") {
						var div = document.createElement("DIV");
						$(div).addClass("alert alert-success fs-1 text-center p-5");
						$(div).html("<i class='fas fa-check-circle display-1'></i><br>Registeration Successful !");
						$(".msg").html(div);
						$(".msg").removeClass("d-none");

						setTimeout(function () {
							$(".msg").addClass("d-none");
							// $(".register-frm").trigger('reset');
						},2500);
					}
					else{
						var div = document.createElement("DIV");
						$(div).addClass("alert alert-danger fs-1 text-center p-5");
						$(div).html("<i class='fas fa-times-circle display-1'></i><br>"+response);
						$(".msg").html(div);
						$(".msg").removeClass("d-none");

						setTimeout(function () {
							$(".msg").addClass("d-none");
							$(".register-frm").trigger('reset');
						},2500);
					}
					
				}
			});
		});


		$(".login-frm").submit(function (e) {
			e.preventDefault();
			
			$.ajax({
				type:"POST",
				url:"<?php echo $domain; ?>php/s_login.php",
				data: new FormData(this),
				contentType:false,
				processData:false,
				beforeSend:function () {
					$(".l_btn").html("Please Wait...");
					$(".l_btn").attr("disabled","disabled");
				},
				success:function (response) {
					$(".l_btn").html("Login Now !");
					$(".l_btn").removeAttr("disabled");
					
					if (response.trim() === "success") {
						location.href="index.php";
					}
					else{
						var div = document.createElement("DIV");
						$(div).addClass("alert alert-danger fs-1 text-center p-5");
						$(div).html("<i class='fas fa-times-circle display-1'></i><br>"+response);
						$(".msg").html(div);
						$(".msg").removeClass("d-none");

						setTimeout(function () {
							$(".msg").addClass("d-none");
							$(".login-frm").trigger('reset');
						},2500);
					}
					
				}
			});
		});



	});
</script>