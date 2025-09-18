<?php
require_once("includes/classes/gov.class.php");
if($_SESSION['contant_id'])
{
$gov = new Gov();
$message = "";
if(isset($_POST['save_gov']))
{
	$gov_name = $_POST['gov_name'];
	$gov_url = $_POST['gov_url'];
	$gov_img = $_FILES['gov_img']['name'];
	$gov_upload = $_FILES['gov_img']['tmp_name'];
	$gov_type = pathinfo($gov_img, PATHINFO_EXTENSION);
	
	if($gov_type !== "jpg" && $gov_type !== "jpeg" && $gov_type !== "png" && $gov_type !== "JPG" && $gov_type !== "JPEG" && $gov_type !== "PNG") {
		$message = show_error_msg("Please upload only jpg/jepg/png");
	}
	else {
				$result = $gov->add_new_gov($gov_name, $gov_url, $gov_upload, $gov_type);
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
	$title = "Add Government";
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
			<h3 class="heading_b uk-margin-bottom">Add New Government Site</h3>
				<div class="uk-grid" data-uk-grid-margin="">
					<div class="uk-width-medium-1-1">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" name="" action="<?php echo PHP_SELF; ?>" method="POST" enctype="multipart/form-data">
                                <div class="uk-form-row">
                                    <label for="gov_name">Government Site Name<span class="req">*</span></label>
                                    <input type="text" name="gov_name" required autofocus class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="gov_img"> Upload image (png/jpg/jpeg) <span class="req">*</span></label><br/><br/>
                                    <input type="file" name="gov_img" required />
                                </div>
								<div class="uk-form-row">
                                    <label for="cand_address"> URL <span class="req">*</span></label>
									<input type="text" name="gov_url" required autofocus class="md-input" />
                                    
                                </div>
                                <div class="uk-form-row">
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