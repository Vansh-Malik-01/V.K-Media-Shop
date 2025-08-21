<?php 


// echo $_SERVER['PHP_SELF'];is se website ka pura url pata chalta hai 
$basename =  basename($_SERVER['PHP_SELF']);//is se base name aata hai

$domain = str_replace("$basename", "", $_SERVER['PHP_SELF']);//is se website ka url milta hai bina base name wala


 ?>