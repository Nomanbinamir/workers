<?php
require_once("includes/classes/quotation.class.php");
if($_SESSION['contant_id'])
{
$quotation = new Quotation();
$message = "";
$id = (isset($_GET['quotation_id']) ? $_GET['quotation_id'] : "");
if($id !== "") {
	$result = $quotation->get_quotation_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$quotation_id = $row['quotation_id'];
			$quotation_prev_img = $row['quotation_img'];
		}
	}
}
if(isset($_POST['save_quotation']))
{
	$quotation_id = $_POST['quotation_id'];
	$quotation_prev_img = $_POST['quotation_prev_img'];
	$quotation_img = $_FILES['quotation_img']['name'];
	$quotation_upload = $_FILES['quotation_img']['tmp_name'];
	$quotation_type = pathinfo($quotation_img, PATHINFO_EXTENSION);
	if($quotation_type !== "jpg" && $quotation_type !== "jpeg" && $quotation_type !== "png" && $quotation_type !== "JPG" && $quotation_type !== "JPEG" && $quotation_type !== "PNG") {
		$message = show_error_msg("Please upload only jpg/jepg/png");
	}
	else {
		if($quotation->update_quotation_img($quotation_id, $quotation_prev_img, $quotation_upload, $quotation_type))
		{
			$message = show_success_msg("Data Updated Successfully", "view_quotation.php");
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
	$title = "Update quotation CV";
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
			<h3 class="heading_b uk-margin-bottom">Update Quotation image</h3>
				<div class="uk-grid" data-uk-grid-margin>
					<div class="uk-width-medium-1-2">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>" method="POST" enctype="multipart/form-data">
                                <div class="uk-form-row">
                                    <label for="quotation_img"> Upload Image (png/jpg/jepg) <span class="req">*</span></label>
                                    <input type="file" name="quotation_img" required style="display:quotation; margin-top: 15px;" />
                                </div>
                                <div class="uk-form-row">
									<input type="hidden" name="quotation_id" value="<?php echo $id; ?>">
									<input type="hidden" name="quotation_prev_img" value="<?php echo $quotation_prev_img; ?>">
                                    <button type="submit" name="save_quotation" value="save_quotation" class="md-btn md-btn-primary">Save</button>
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