<?php 

require("db.php");

$cat_name = $_POST['category_name'];

$cat_url = strtolower($cat_name); // ye capital letters ko small letters me convert karta hai
$cat_url = str_replace(" ", "-", $cat_url); // ye replace k liye hota hai isme pahele likte hai kisko replace karna hai fir kis se replace karna hai or kis me se replace karna hai

// Check if the 'category' table exists
$check_table_query = "SHOW TABLES LIKE 'category'";
$result = $db->query($check_table_query);

if ($result->num_rows != 0) { 
    // Table exists, proceed to insert data
     $duplicate = $db->query("SELECT * FROM category WHERE category_name = '$cat_name' AND category_url='$cat_url'");
       if ($duplicate->num_rows != 0) {
           echo "Category already exist";
       }
       else{
          $data_store = $db->query("INSERT INTO category(category_name, category_url) VALUES('$cat_name','$cat_url')");

        if ($data_store) {
            echo "success";
        } else {
            echo "Data store failed";
        }
       }
} else {
    // Table does not exist, create the table
    $create_table = $db->query("CREATE TABLE category(
        id INT(11) NOT NULL AUTO_INCREMENT,
        category_name VARCHAR(255),
        category_url VARCHAR(255),
        PRIMARY KEY(id)
    )");

    if ($create_table) {
       $duplicate = $db->query("SELECT * FROM category WHERE category_name = '$cat_name' AND category_url='$cat_url'");
       if ($duplicate->num_rows != 0) {
           echo "Category already exist";
       }
       else{
          $data_store = $db->query("INSERT INTO category(category_name, category_url) VALUES('$cat_name','$cat_url')");

        if ($data_store) {
            echo "success";
        } else {
            echo "Data store failed";
        }
       }
    } else {
        echo "Table not created";
    }
}


 ?>

