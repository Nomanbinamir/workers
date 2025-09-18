<?php
require_once("includes/classes/gov.class.php");
if($_SESSION['contant_id'])
{
$gov = new Gov();
$message = "";
$id = (isset($_GET['gov_id']) ? $_GET['gov_id'] : "");
if($id !== "") {
	$result = $gov->get_gov_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$gov_id = $row['gov_id'];
			$gov_prev_img = $row['gov_img'];
		}
	}
}
if(isset($_POST['save_gov']))
{
	$gov_id = $_POST['gov_id'];
	$gov_prev_img = $_POST['gov_prev_img'];
	$gov_img = $_FILES['gov_img']['name'];
	$gov_upload = $_FILES['gov_img']['tmp_name'];
	$gov_type = pathinfo($gov_img, PATHINFO_EXTENSION);
	if($gov_type !== "jpg" && $gov_type !== "jpeg" && $gov_type !== "png" && $gov_type !== "JPG" && $gov_type !== "JPEG" && $gov_type !== "PNG") {
		$message = show_error_msg("Please upload only jpg/jepg/png");
	}
	else {
		if($gov->update_gov_img($gov_id, $gov_prev_img, $gov_upload, $gov_type))
		{
			$message = show_success_msg("Data Updated Successfully", "view_gov.php");
		}
		else
		{
			$message = show_error_msg("Error Occured. Please Try Again");
		}
	}
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "Update Clients Image";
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
			<h3 class="heading_b uk-margin-bottom">Update Government sites image</h3>
				<div class="uk-grid" data-uk-grid-margin>
					<div class="uk-width-medium-1-2">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>" method="POST" enctype="multipart/form-data">
                                <div class="uk-form-row">
                                    <label for="gov_img"> Upload image (png/jpg/jepg) <span class="req">*</span></label>
                                    <input type="file" name="gov_img" required style="display:block; margin-top: 15px;" />
                                </div>
                                <div class="uk-form-row">
									<input type="hidden" name="gov_id" value="<?php echo $id; ?>">
									<input type="hidden" name="gov_prev_img" value="<?php echo $gov_prev_img; ?>">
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

</body>
</html>
<?php
}
else
{
	header("location: index.php");
}
?>