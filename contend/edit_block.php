<?php
require_once("includes/classes/block.class.php");
if($_SESSION['contant_id'])
{
$block= new Block();
$message = "";
	$block_name = "";
	$block_detail = "";
$id = (isset($_GET['block_id']) ? $_GET['block_id'] : "");
if($id !== "") {
	$result = $block->get_block_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$block_id	 = $row['block_id'];
			$block_name = $row['block_name'];
			$block_detail = $row['block_detail'];
		}
	}
}
if(isset($_POST['save_block']))
{
	$block_id = $_POST['block_id'];
	$block_name = $_POST['block_name'];
	$block_detail = $_POST['block_detail'];
	$result = $block->update_block($block_id, $block_name, $block_detail);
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
                                    <input type="text" value="<?php echo $block_name; ?>" name="block_name" required autofocus class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="cand_address"> Detail <span class="req">*</span></label>
                                    <textarea class="ckeditor" name="block_detail" required class="md-input" /><?php echo $block_detail; ?></textarea>
                                </div>
                                <div class="uk-form-row">
								<input type="hidden" name="block_id" value="<?php echo $block_id;?>" class="form-control" >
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