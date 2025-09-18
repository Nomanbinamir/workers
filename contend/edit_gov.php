<?php
require_once("includes/classes/gov.class.php");
if($_SESSION['contant_id'])
{
$gov = new Gov();
$message = "";
	$gov_name = "";
	$gov_url = "";
$id = (isset($_GET['gov_id']) ? $_GET['gov_id'] : "");
if($id !== "") {
	$result = $gov->get_gov_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$gov_id	 = $row['gov_id'];
			$gov_name = $row['gov_name'];
			$gov_url = $row['gov_url'];
		}
	}
}
if(isset($_POST['save_gov']))
{
	$gov_id = $_POST['gov_id'];
	$gov_name = $_POST['gov_name'];
	$gov_url = $_POST['gov_url'];
	$result = $gov->update_gov($gov_id, $gov_name, $gov_url);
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
	$title = "Add Clients";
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
			<h3 class="heading_b uk-margin-bottom">Update Clients Details</h3>
				<div class="uk-grid" data-uk-grid-margin="">
					<div class="uk-width-medium-1-1">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" name="" action="<?php echo PHP_SELF; ?>" method="POST" enctype="multipart/form-data">
                                <div class="uk-form-row">
                                    <label for="gov_name">Government site Name<span class="req">*</span></label>
                                    <input type="text" value="<?php echo $gov_name; ?>" name="gov_name" required autofocus class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="cand_address"> URL <span class="req">*</span></label>
                                    <input type="text" name="gov_url" value="<?php echo $gov_url; ?>" required autofocus class="md-input" />
                                </div>
                                <div class="uk-form-row">
								<input type="hidden" name="gov_id" value="<?php echo $gov_id;?>" class="form-control" >
                                    <button type="submit" name="save_gov" value="save_gov" class="md-btn md-btn-primary">Save</button>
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