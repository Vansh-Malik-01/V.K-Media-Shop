<?php require("../db.php"); ?>

<style >
	.box{
		box-shadow: 0px 0px 30px #ccc;
		border-radius: 10px;
	}
</style>

<div class="row">
	<!-- Add category form coding -->
	<div class="col-md-6">
		<div class="box p-4">
		<h1>Add Product</h1>
		<hr>
		<form class="add_product_frm">
			<label class="form-label">Select Category</label>
			<select name="category" id="category" class="form-control mb-3" >
				<option value="none">Select Category</option>

				<?php 

  	$data = $db->query("SELECT * FROM category");

  	while ($aa = $data->fetch_assoc()) {
  		echo "<option value='".$aa['category_url']."'>".$aa['category_name']."</option>";
  	}

  	 ?>

			</select>

			<label class="mb-2">Upload Product Image</label>
			<input type="file" name="product_pic" class="form-control mb-3" accept="image/*" required="required">

			<label class="mb-2">Product Name</label>
			<input type="text" name="product_name" class="form-control mb-3" required="required">

			<label class="mb-2">Product Description</label>
			<textarea name="product_description" cols="30" rows="10" class="form-control mb-3" required="required"></textarea>

			<label class="mb-2">Product Quantity</label>
			<input type="number" name="product_quantity" class="form-control mb-3" required="required">

			<label class="mb-2">Product Amount</label>
			<input type="number" name="product_amount" class="form-control mb-3" required="required">

			<button class="btn btn-primary pro_add_btn" type="submit">Add Product</button>

		</form>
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



<script >
	$(document).ready(function () {
		// add product coding start
		$(".add_product_frm").submit(function (e) {
			e.preventDefault();
			$.ajax({
				type:"POST",
				url: "php/add_product.php",
				data: new FormData(this),
				processData:false,
				contentType:false,
				beforeSend:function () {
					$(".pro_add_btn").html("Please Wait...");
					$(".pro_add_btn").attr("disabled","disabled");
				},
				success:function (response) {
					// alert(response);
					$(".pro_add_btn").html("Add Product");
					$(".pro_add_btn").removeAttr("disabled");
					if (response.trim() === "success") {
						var div = document.createElement("DIV");
						$(div).addClass("alert alert-primary fs-1 text-center p-5");
						$(div).html("<i class='fas fa-check-circle display-1'></i><br>Product Add Successful !");
						$(".msg").html(div);
						$(".msg").removeClass("d-none");

						setTimeout(function () {
							$(".msg").addClass("d-none");
							$(".add_product_frm").trigger('reset');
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
							$(".add_product_frm").trigger('reset');
						},2500);
					}
				}
			});
		});
	});
</script>