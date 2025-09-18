<?php
require_once("includes/classes/block.class.php");
if($_SESSION['contant_id'])
{
$block = new Block();
$message = "";
$id = (isset($_GET['block_id']) ? $_GET['block_id'] : "");
if($id !== "") {
	$result = $block->get_block_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$block_id = $row['block_id'];
			$block_prev_img = $row['block_img'];
		}
	}
}
if(isset($_POST['save_block']))
{
	$block_id = $_POST['block_id'];
	$block_prev_img = $_POST['block_prev_img'];
	$block_img = $_FILES['block_img']['name'];
	$block_upload = $_FILES['block_img']['tmp_name'];
	$block_type = pathinfo($block_img, PATHINFO_EXTENSION);
	if($block_type !== "jpg" && $block_type !== "jpeg" && $block_type !== "png" && $block_type !== "JPG" && $block_type !== "JPEG" && $block_type !== "PNG") {
		$message = show_error_msg("Please upload only jpg/jepg/png");
	}
	else {
		if($block->update_block_img($block_id, $block_prev_img, $block_upload, $block_type))
		{
			$message = show_success_msg("Data Updated Successfully", "view_block.php");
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
	$title = "Update block CV";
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
			<h3 class="heading_b uk-margin-bottom">Update block image</h3>
				<div class="uk-grid" data-uk-grid-margin>
					<div class="uk-width-medium-1-2">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>" method="POST" enctype="multipart/form-data">
                                <div class="uk-form-row">
                                    <label for="block_img"> Upload CV (png/jpg/jepg) <span class="req">*</span></label>
                                    <input type="file" name="block_img" required style="display:block; margin-top: 15px;" />
                                </div>
                                <div class="uk-form-row">
									<input type="hidden" name="block_id" value="<?php echo $id; ?>">
									<input type="hidden" name="block_prev_img" value="<?php echo $block_prev_img; ?>">
                                    <button type="submit" name="save_block" value="save_block" class="md-btn md-btn-primary">Save</button>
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