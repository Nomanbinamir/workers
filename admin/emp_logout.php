<?php 	
	ob_start();
	Session_start();
	session_destroy();
	header("location:emp_login.php");
?>