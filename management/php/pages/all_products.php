<?php require("../db.php"); ?>

<style >
	.box{
		box-shadow: 0px 0px 30px #ccc;
		border-radius: 10px;
	}
	 /* Media query for smaller screens (optional) */
        @media (max-width: 992px) {
            th, td {
                white-space: normal; /* Allow wrapping on smaller screens */
            }
        }
</style>

<div class="row">
	<!-- all product table coding -->

	<div class="col-md-12">
		<div class="box p-4">
			<div class="table-responsive">
			<table class="table">
  <thead>
    <tr>
      <th scope="col">Id</th>
      <th scope="col">Product Image</th>
      <th scope="col">Product Name</th>
      <th scope="col">Product Quantity</th>
      <th scope="col">Product Amount</th>
      <th scope="col">Edit</th>
      <th scope="col">Delete</th>
    </tr>
  </thead>

  <tbody>
  	<?php 

  	 $check_table_query = "SHOW TABLES LIKE 'product'";
  	$result = $db->query($check_table_query);

	if ($result->num_rows != 0) {

  	$data = $db->query("SELECT * FROM product");

  	while ($aa = $data->fetch_assoc()) {
  		echo "<tr>
				<td>".$aa['id']."</td>
				<td><img src='../product_pic/".$aa['product_pic']."' width='100'></td>			
				<td>".$aa['product_name']."</td>
				<td>".$aa['product_quantity']."</td>
				<td>".$aa['product_amount']."</td>
				<td><i class='fas fa-edit text-success pro_edit_btn' id='".$aa['id']."'></i></td>
				<td><i class='fas fa-trash text-danger pro_del_btn' id='".$aa['id']."' file='".$aa['product_pic']."'></i></td>
			</tr>";
  	}
  }

  	 ?>
  </tbody>

</table>
			</div>
		</div>
	</div>
</div>


<!-- edit button modal coding -->

<div class="modal fade" tabindex="-1" id="pro_id_modal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
      	<form class="edit_product_frm">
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
			<input type="file" name="product_pic" id="product_pic" class="form-control mb-3" accept="image/*" >

			<label class="mb-2">Product Name</label>
			<input type="text" name="product_name" id="product_name" class="form-control mb-3" >

			<label class="mb-2">Product Description</label>
			<textarea name="product_description" id="product_description" cols="30" rows="10" class="form-control mb-3" ></textarea>

			<label class="mb-2">Product Quantity</label>
			<input type="number" name="product_quantity" id="product_quantity" class="form-control mb-3" >

			<label class="mb-2">Product Amount</label>
			<input type="number" name="product_amount" id="product_amount" class="form-control mb-3" >

			<input type="hidden" name="id" id="pro_id">

			<input type="hidden" name="old_pic" id="old_pic">

			<button class="btn btn-primary pro_add_btn" type="submit">Update Product</button>

		</form>

      </div>
     
    </div>
  </div>
</div>

<script >
	$(document).ready(function () {
		// add product edit modal coding
		var myModal = new bootstrap.Modal(document.getElementById('pro_id_modal'));
		$(".pro_edit_btn").each(function () {
			$(this).click(function () {
				var id = $(this).attr('id');
				$.ajax({
					type:"POST",
					url: "php/product_data.php",
					data:{
						id:id
					},
					success: function (response) {
						var pro_data = JSON.parse(response);
						$("#category").val(pro_data.category);
						$("#product_name").val(pro_data.product_name);
						$("#product_description").val(pro_data.product_description);
						$("#product_quantity").val(pro_data.product_quantity);
						$("#product_amount").val(pro_data.product_amount);
						$("#pro_id").val(pro_data.id);
						$("#old_pic").val(pro_data.product_pic);

						myModal.show();
					}
				});
			});
		});

// edit modal coding

		$(".edit_product_frm").submit(function (e) {
			e.preventDefault();
			$.ajax({
				type:"POST",
				url: "php/edit_product.php",
				data: new FormData(this),
				processData: false,
				contentType:false,
				success:function (response) {
					myModal.hide();

					if (response.trim() === "success") {
						var div = document.createElement("DIV");
						$(div).addClass("alert alert-primary fs-1 text-center p-5");
						$(div).html("<i class='fas fa-check-circle display-1'></i><br>Product Edit Successful !");
						$(".msg").html(div);
						$(".msg").removeClass("d-none");

						setTimeout(function () {
							$(".msg").addClass("d-none");
							$('[p_link="all_products"]').click();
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
							$('[p_link="all_products"]').click();s
						},2500);
					}
				}
			});
		});

// delete button coding

		$(".pro_del_btn").each(function () {
			$(this).click(function () {
				var id = $(this).attr("id");
				var file = $(this).attr("file");
				var click_element = $(this);
				// alert(folder);
				$.ajax({
				type:"POST",
				url:"php/pro_del_file.php",
				data:{
					id:id,
					file:file
				},
				success:function (response) {
					var obj = JSON.parse(response);
					if (obj.msg == "Product Deleted Successfully") {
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
							$('[p_link="all_products"]').click();
						},2500);
					}
				}
			});
			});
		});

	});
</script>