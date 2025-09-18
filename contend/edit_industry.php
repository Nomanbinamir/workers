<?php
require_once("includes/classes/industry.class.php");
if($_SESSION['contant_id'])
{
$industry = new Industry();
$message = "";
	$industry_name = "";
	$industry_detail = "";
$id = (isset($_GET['industry_id']) ? $_GET['industry_id'] : "");
if($id !== "") {
	$result = $industry->get_industry_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$industry_id	 = $row['industry_id'];
			$industry_name = $row['industry_name'];
			$industry_detail = $row['industry_detail'];
		}
	}
}
if(isset($_POST['save_industry']))
{
	$industry_id = $_POST['industry_id'];
	$industry_name = $_POST['industry_name'];
	$industry_detail = $_POST['industry_detail'];
	$result = $industry->update_industry($industry_id, $industry_name, $industry_detail);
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
			<h3 class="heading_b uk-margin-bottom">Update Clients details</h3>
				<div class="uk-grid" data-uk-grid-margin="">
					<div class="uk-width-medium-1-1">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" name="" action="<?php echo PHP_SELF; ?>" method="POST" enctype="multipart/form-data">
                                <div class="uk-form-row">
                                    <label for="industry_name">Industry Name<span class="req">*</span></label>
                                    <input type="text" value="<?php echo $industry_name; ?>" name="industry_name" required autofocus class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="cand_address"> URL <span class="req">*</span></label>
                                    <input type="text" name="industry_detail" value="<?php echo $industry_detail; ?>" required autofocus class="md-input" />
                                </div>
                                <div class="uk-form-row">
								<input type="hidden" name="industry_id" value="<?php echo $industry_id;?>" class="form-control" >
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