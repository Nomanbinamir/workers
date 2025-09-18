<?php
require_once("includes/classes/login.class.php");
if($_SESSION['contant_id'])
{
$login= new Login();
$message = "";
	$login_username = "";
	$login_password = "";
	
$id = 1;
if($id !== "") {
	$result = $login->get_all_login_users($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$login_id	 = $row['login_id'];
			$login_username = $row['login_username'];
			$login_password = $row['login_password'];
		}
	}
}
if(isset($_POST['save_admin']))
{
	$login_id = $_POST['login_id'];
	$login_username = $_POST['login_username'];
	$login_password = $_POST['login_password'];
	$result = $login->update_login($login_id, $login_username, $login_password);
				if($result !== true)
				{
					$message = show_error_msg("Error Occured. Please try again.");
				}
				else 
				{
					$message = show_success_msg("Data Update Successfully");
				}
		
	
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "View login";
	include_once("head_file.php"); 
	?>
</head>
<body class="sidebar_main_open">
    <!-- main header -->
		<?php require_once("includes/header.php"); ?>
	<!-- main header end -->

    <!-- main sidebar -->
		<?php require_once("includes/sidebar.php"); ?>
	<!-- main sidebar end -->

    <div id="page_content">
        <div id="page_content_inner">
			<h3 class="heading_b uk-margin-bottom">Edit admin</h3>
				<div class="uk-grid" data-uk-grid-margin="">
					<div class="uk-width-medium-1-1">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" name="" action="<?php echo PHP_SELF; ?>" method="POST" enctype="multipart/form-data">
								<div class="uk-form-row">
										<label for="login_username">User Name<span class="req">*</span></label>
										<input type="text" name="login_username" required autofocus value="<?php echo $login_username; ?>" class="md-input" />
								</div>
                                <div class="uk-form-row">
                                    <label for="login_password">Password<span class="req">*</span></label>
                                    <input type="text" name="login_password" value="<?php echo $login_password; ?>" required autofocus class="md-input" />
                                </div>
								
                                <div class="uk-form-row">
								<input type="hidden" name="login_id" value="<?php echo $login_id;?>" class="form-control" >
                                    <button type="submit" name="save_admin" value="save_admin" class="md-btn md-btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php include_once("footer_script.php"); ?>
	
	<!-- page specific plugins -->
	<!-- parsley (validation) -->
	<script>
	// load parsley config (altair_admin_common.js)
	altair_forms.parsley_validation_config();
	</script>
	<script src="bower_components/parsleyjs/dist/parsley.min.js"></script>

	<!--  forms_validation functions -->
	<script src="assets/js/pages/forms_validation.min.js"></script>
	<script type="text/javascript" src="ckeditor/ckeditor.js"></script>
</body>
</html>
<?php
}
else
{
	header("location: index.php");
}
?>