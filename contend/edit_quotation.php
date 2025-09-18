<?php
require_once("includes/classes/quotation.class.php");
if($_SESSION['contant_id'])
{
$quotation= new Quotation();
$message = "";
	$quotation_name = "";
	$quotation_detail = "";
$id = (isset($_GET['quotation_id']) ? $_GET['quotation_id'] : "");
if($id !== "") {
	$result = $quotation->get_quotation_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$quotation_id	 = $row['quotation_id'];
			$quotation_name = $row['quotation_name'];
			$quotation_detail = $row['quotation_detail'];
		}
	}
}
if(isset($_POST['save_quotation']))
{
	$quotation_id = $_POST['quotation_id'];
	$quotation_name = $_POST['quotation_name'];
	$quotation_detail = $_POST['quotation_detail'];
	$result = $quotation->update_quotation($quotation_id, $quotation_name, $quotation_detail);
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
	$title = "Add quotation";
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
			<h3 class="heading_b uk-margin-bottom">Add New Quotation</h3>
				<div class="uk-grid" data-uk-grid-margin="">
					<div class="uk-width-medium-1-1">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" name="" action="<?php echo PHP_SELF; ?>" method="POST" enctype="multipart/form-data">
                                <div class="uk-form-row">
                                    <label for="quotation_name">quotation Name<span class="req">*</span></label>
                                    <input type="text" value="<?php echo $quotation_name; ?>" name="quotation_name" required autofocus class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="cand_address"> Detail <span class="req">*</span></label>
                                    <textarea class="ckeditor" name="quotation_detail" required class="md-input" /><?php echo $quotation_detail; ?></textarea>
                                </div>
                                <div class="uk-form-row">
								<input type="hidden" name="quotation_id" value="<?php echo $quotation_id;?>" class="form-control" >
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