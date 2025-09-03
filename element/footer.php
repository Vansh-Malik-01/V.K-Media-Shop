<footer class="bg-dark w-100 px-5 mt-5">
	<div class="row pt-4">
		<div class="col-md-4 p-4">
			<label class="fs-5" style="color: #06B0EF; font-weight: 500;">Contact info.</label>
			<ul class="p-0 m-0">
				<li class="text-white" style="text-decoration:none ; list-style: none; font-weight: 100;">admin@vkmedia.com</li>

				<li class="text-white" style="text-decoration:none ; list-style: none; font-weight: 100;">contact@vkmedia.com</li>

				<li class="text-white" style="text-decoration:none ; list-style: none; font-weight: 100;">+91 8777777777</li>

				<li class="text-white" style="text-decoration:none ; list-style: none; font-weight: 100;">Bus Stand Baraut</li>
			</ul>
		</div>

		<div class="col-md-4 p-4">
			<label class="fs-5" style="color: #06B0EF; font-weight: 500;">Usefull Links</label>
			<ul class="p-0 m-0">
				<?php 

                    	$check_table_query = "SHOW TABLES LIKE 'category'";
					  	$result = $db->query($check_table_query);

						if ($result->num_rows != 0) { 

					  	$data = $db->query("SELECT * FROM category LIMIT 4");

					  	while ($aa = $data->fetch_assoc()) {
					  		echo '<li>
					  		<a class="text-white" style="text-decoration: none; list-style: none; font-weight: 100;" href="'.$domain.'category/'.$aa['category_url'].'" class="nav-link " aria-current="page" >'.$aa['category_name'].'</a>
					  		</li>';
							  	}
							  }

                     ?>
			</ul>
		</div>

		<div class="col-md-4 p-4">
			<label class="fs-5" style="color: #06B0EF; font-weight: 500;">Follow Us</label>
			<br>
			<i class="fab fa-facebook text-white fs-5"></i>

			<i class="fab fa-twitter text-white fs-5"></i>

			<i class="fab fa-youtube text-white fs-5"></i>

			<i class="fab fa-instagram text-white fs-5"></i>
			<br>
			<label class="fs-5" style="color: #06B0EF; font-weight: 500;">Other Links</label>
			<ul class="p-0 m-0">
				<li class="text-white" style="text-decoration:none ; list-style: none; font-weight: 100;">Terms & Conditions</li>

				<li class="text-white" style="text-decoration:none ; list-style: none; font-weight: 100;">Privacy Policy</li>
			</ul>
		</div>
	</div>

	<hr style="background-color: white; width: 100%;">
	<p class="text-white m-0 pb-4 text-center" style="text-decoration: none; list-style: none; font-weight: 100;">Design & Developed By : Vansh Malik</p>

</footer>