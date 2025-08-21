<?php 

require("db.php");

$category = $_POST['category'];
$product_name = $_POST['product_name'];
$product_description = $_POST['product_description'];
$product_quantity = $_POST['product_quantity'];
$product_amount = $_POST['product_amount'];

$product_pic = $_FILES['product_pic'];

$pro_pic_name = $product_pic['name'];
$location = $product_pic['tmp_name'];

// check if the product table exist

$check_table = $db->query("SHOW TABLES LIKE 'product'");
if ($check_table->num_rows !=0) {
	$file_check = file_exists("../../product_pic/".$pro_pic_name);

    	if ($file_check) {
    		echo "file already exist";
    	}
    	else{
    		$upload_pic = move_uploaded_file($location, "../../product_pic/".$pro_pic_name);
    		if ($upload_pic) {
    			$data_store = "INSERT INTO product(category,product_pic,product_name,product_description,product_quantity,product_amount)VALUES('$category','$pro_pic_name','$product_name','$product_description','$product_quantity','$product_amount')";
    			$store_response = $db->query($data_store);

    			if ($store_response) {
    				echo "success";
    			}
    			else{
    				echo "failed";
    			}
    		}
    		else{
    			echo "file not uploaded";
    		}
    	}
}

else{
	$create_table = $db->query("CREATE TABLE product(
        id INT(11) NOT NULL AUTO_INCREMENT,
        category VARCHAR(100),
        product_pic VARCHAR(200),
        product_name VARCHAR(200),
        product_description MEDIUMTEXT,
        product_quantity VARCHAR(200),
        product_amount VARCHAR(100),
        PRIMARY KEY(id)
    )");

    if ($create_table) {
    	$file_check = file_exists("../../product_pic/".$pro_pic_name);

    	if ($file_check) {
    		echo "file already exist";
    	}
    	else{
    		$upload_pic = move_uploaded_file($location, "../../product_pic/".$pro_pic_name);
    		if ($upload_pic) {
    			$data_store = "INSERT INTO product(category,product_pic,product_name,product_description,product_quantity,product_amount)VALUES('$category','$pro_pic_name','$product_name','$product_description','$product_quantity','$product_amount')";
    			$store_response = $db->query($data_store);

    			if ($store_response) {
    				echo "success";
    			}
    			else{
    				echo "failed";
    			}
    		}
    		else{
    			echo "file not uploaded";
    		}
    	}
    }
    else{
    	echo "table creation failed";
    }
}



 ?>