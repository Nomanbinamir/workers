<?php
require_once("includes/classes/industry.class.php");
if($_SESSION['contant_id'])
{
$industry = new Industry();
$message = "";
$id = (isset($_GET['industry_id']) ? $_GET['industry_id'] : "");
if($id !== "") {
	$result = $industry->get_industry_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$industry_id = $row['industry_id'];
			$industry_prev_img = $row['industry_img'];
		}
	}
}
if(isset($_POST['save_industry']))
{
	$industry_id = $_POST['industry_id'];
	$industry_prev_img = $_POST['industry_prev_img'];
	$industry_img = $_FILES['industry_img']['name'];
	$industry_upload = $_FILES['industry_img']['tmp_name'];
	$industry_type = pathinfo($industry_img, PATHINFO_EXTENSION);
	if($industry_type !== "jpg" && $industry_type !== "jpeg" && $industry_type !== "png" && $industry_type !== "JPG" && $industry_type !== "JPEG" && $industry_type !== "PNG") {
		$message = show_error_msg("Please upload only jpg/jepg/png");
	}
	else {
		if($industry->update_industry_img($industry_id, $industry_prev_img, $industry_upload, $industry_type))
		{
			$message = show_success_msg("Data Updated Successfully", "view_industry.php");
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
			<h3 class="heading_b uk-margin-bottom">Update Clients image</h3>
				<div class="uk-grid" data-uk-grid-margin>
					<div class="uk-width-medium-1-2">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>" method="POST" enctype="multipart/form-data">
                                <div class="uk-form-row">
                                    <label for="industry_img"> Upload image (png/jpg/jepg) <span class="req">*</span></label>
                                    <input type="file" name="industry_img" required style="display:block; margin-top: 15px;" />
                                </div>
                                <div class="uk-form-row">
									<input type="hidden" name="industry_id" value="<?php echo $id; ?>">
									<input type="hidden" name="industry_prev_img" value="<?php echo $industry_prev_img; ?>">
                                    <button type="submit" name="save_industry" value="save_industry" class="md-btn md-btn-primary">Save</button>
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