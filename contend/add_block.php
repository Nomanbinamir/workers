<?php
require_once("includes/classes/block.class.php");
if($_SESSION['contant_id'])
{
$block = new Block();
$message = "";
if(isset($_POST['save_block']))
{
	$block_name = $_POST['block_name'];
	$block_detail = $_POST['block_detail'];
	$block_img = $_FILES['block_img']['name'];
	$block_upload = $_FILES['block_img']['tmp_name'];
	$block_type = pathinfo($block_img, PATHINFO_EXTENSION);
	
	if($block_type !== "jpg" && $block_type !== "jpeg" && $block_type !== "png" && $block_type !== "JPG" && $block_type !== "JPEG" && $block_type !== "PNG") {
		$message = show_error_msg("Please upload only jpg/jepg/png");
	}
	else {
				$result = $block->add_new_block($block_name, $block_detail, $block_upload, $block_type);
				if($result !== true)
				{
					$message = show_error_msg("Error Occured. Please try again.");
				}
				else 
				{
					$message = show_success_msg("Data Inserted Successfully");
				}
		}
	
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "Add block";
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
			<h3 class="heading_b uk-margin-bottom">Add New block</h3>
				<div class="uk-grid" data-uk-grid-margin="">
					<div class="uk-width-medium-1-1">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" name="" action="<?php echo PHP_SELF; ?>" method="POST" enctype="multipart/form-data">
                                <div class="uk-form-row">
                                    <label for="block_name">block Name<span class="req">*</span></label>
                                    <input type="text" name="block_name" required autofocus class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="block_img"> Upload image (png/jpg/jpeg) <span class="req">*</span></label><br/><br/>
                                    <input type="file" name="block_img" required />
                                </div>
								<div class="uk-form-row">
                                    <label for="cand_address"> Detail <span class="req">*</span></label>
                                    <textarea class="ckeditor" name="block_detail" required class="md-input" /></textarea>
                                </div>
                                <div class="uk-form-row">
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