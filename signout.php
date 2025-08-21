<?php 
require("php/db.php"); 
 require("php/base.php");
setcookie("_aut_ui_","",time()-(60*60*24),'/');

header('Location:'.$domain.'');

 ?>