<?php 

require("php/db.php");
require('vendor/autoload.php');

// print_r($_GET);

$p_id = $_GET['p_id'];
$pro_sql = $db->query("SELECT * FROM product WHERE id='$p_id'");
$aa = $pro_sql->fetch_assoc();


$product_name = $aa['product_name'];
$product_amount = $aa['product_amount'];
$product_qty = $_GET['p_qty'];

$tp_amount = $product_qty*$product_amount;

$user_email = base64_decode($_COOKIE['_aut_ui_']);
$user_response = $db->query("SELECT * FROM register WHERE email='$user_email'");
$user_aa = $user_response->fetch_assoc();

$c_name = $user_aa['fullname'];
$c_mobile = $user_aa['mobile'];
$c_address = $user_aa['address'];

$p_mode = $_GET['p_mode'];

use Razorpay\Api\Api;

$api_key = 'rzp_test_8X1cIXVe4zahGD';
$api_secret = 's2H6cPidkZobDao7g0YsIEEl';

$api = new Api($api_key, $api_secret);

$data = [
    "key"               => $api_key, // Enter the Key ID generated from the Dashboard
    "amount"            => $tp_amount, // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise
    "currency"          => "INR",
    "name"              => "V.K MEDIA SHOP",
    "description"       => $product_name,
    "image"             => "https://cdn.razorpay.com/logos/GhRQcyean79PqE_medium.png",
    "prefill"           => [
    "name"              => $c_name,
    "email"             => $user_email,
    "contact"           => $c_mobile,
    ],
    "theme"             => [
    "color"             => "#3399cc"
    ],
];

echo json_encode($data);
// require("order_details.php/checkout/{$checkout}.php");


 ?>