<?php require("../db.php"); ?>

<style >
	.box{
		box-shadow: 0px 0px 30px #ccc;
		border-radius: 10px;
	}
</style>

<div class="row">
	<!-- Add category form coding -->
	<div class="col-md-6 mb-3">
		<div class="box p-4 ">
		<h1>Add Category</h1>
		<hr>
		<form class="cat_frm">
			<div class="form-group">
				<label for="category_name" class="mb-2" >Category Name</label>
				<input type="text" name="category_name" id="category_name" class="form-control mb-3" >
			</div>

			<button type="submit" class="btn btn-primary cat_btn">Add Category</button>
		</form>
		</div>
	</div>
<!-- category table coding -->

	<div class="col-md-6 ">
		<div class="box p-4">
			<table class="table">
  <thead>
    <tr>
      <th scope="col">Id</th>
      <th scope="col">Category Name</th>
      <th scope="col">Edit</th>
      <th scope="col">Delete</th>
    </tr>
  </thead>

  <tbody>
  	<?php 

  	$check_table_query = "SHOW TABLES LIKE 'category'";
  	$result = $db->query($check_table_query);

	if ($result->num_rows != 0) { 

  	$data = $db->query("SELECT * FROM category");

  	while ($aa = $data->fetch_assoc()) {
  		echo "<tr>
				<td>".$aa['id']."</td>
				<td>".$aa['category_name']."</td>
				<td><i class='fas fa-edit text-success cat_edit_btn' id='".$aa['id']."'></i></td>
				<td><i class='fas fa-trash text-danger cat_del_btn' id='".$aa['id']."'></i></td>
			</tr>";
  	}
  }
  

  	 ?>
  </tbody>

</table>
		</div>
	</div>
</div>

<!-- edit button modal coding -->

<div class="modal fade" tabindex="-1" id="cat_id_modal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
      	<form class="edit_cat_frm">
			<div class="form-group">
				<label for="edit_cat_name" class="mb-2" >Category Name</label>
				<input type="text" name="edit_cat_name" id="edit_cat_name" class="form-control mb-3" >

				<input type="hidden" id="edit_cat_id" name="edit_cat_id">
			</div>

			<button type="submit" class="btn btn-primary update_cat_btn">Update Category</button>
		</form>


      </div>
     
    </div>
  </div>
</div>


<script type="text/javascript">
	$(document).ready(function () {
		var myModal = new bootstrap.Modal(document.getElementById('cat_id_modal'));
		$(".cat_frm").submit(function (e) {
			e.preventDefault();
			
			$.ajax({
				type:"POST",
				url:"php/add_cat.php",
				data: new FormData(this),//new form data se pura form ka data send hota hai pr form ise use karne k liye sabhi input tags me name attribute hona chaiye or isme har baar processdata and content type use hoga
				processData:false,
				contentType:false,
				beforeSend:function () {
					$(".cat_btn").html("Please Wait...");
					$(".cat_btn").attr("disabled","disabled");
				},
				success:function (response) {
					$(".cat_btn").removeAttr("disabled");
					$(".cat_btn").html("Add Category");

					if (response.trim() == "success") {
						var div = document.createElement("DIV");
						$(div).addClass("alert alert-primary fs-1 text-center p-5");
						$(div).html("<i class='fas fa-check-circle display-1'></i><br>Category Add Successful !");
						$(".msg").html(div);
						$(".msg").removeClass("d-none");

						setTimeout(function () {
							$(".msg").addClass("d-none");
							$('[p_link="category"]').click();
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
							$('[p_link="category"]').click();
						},2500);
					}
				}
			});
		});

// edit button coding

		$(".cat_edit_btn").each(function () {
			$(this).click(function () {
				var cat_id = $(this).attr("id");
				$.ajax({
					type:"POST",
					url:"php/get_cat_data.php",
					data:{
						cat_id:cat_id
					},
					success: function (response) {
						var cat_data = JSON.parse(response);

						$("#edit_cat_name").val(cat_data.category_name);
						$("#edit_cat_id").val(cat_data.id);
						
						myModal.show();
					}
				});
			});
		});

// edit category modal form coding

		$(".edit_cat_frm").submit(function (e) {
			e.preventDefault();

			$.ajax({
				type:"POST",
				url:"php/edit_cat.php",
				data: new FormData(this),
				processData:false,
				contentType:false,
				success:function (response) {
					if(response.trim() == "success"){
						myModal.hide();

						$('[p_link="category"]').click();
					}
				}
			});
		});

// delete button coding

		$(".cat_del_btn").each(function () {
			$(this).click(function () {
			var id =	$(this).attr("id");
			var click_element = $(this);
				$.ajax({
				type:"POST",
				url:"php/cat_del_file.php",
				data:{
					id:id
				},
				success:function (response) {
					var obj = JSON.parse(response);
					if (obj.msg == "Category Deleted Successfully") {
						$(click_element).parent().parent().remove();
					}
					else{
						var div = document.createElement("DIV");
						$(div).addClass("alert alert-danger fs-1 text-center p-5");
						$(div).html("<i class='fas fa-times-circle display-1'></i><br>"+response);
						$(".msg").html(div);
						$(".msg").removeClass("d-none");

						setTimeout(function () {
							$(".msg").addClass("d-none");
							$('[p_link="category"]').click();
						},2500);
					}
				}
			});
			});
		});


	});

</script>