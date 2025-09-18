<?php
require_once("includes/classes/category.class.php");
if($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
$Category = new Category();
$message = "";
$cat_id = "";
$cat_name = "";
$id = (isset($_GET['cat_id']) ? $_GET['cat_id'] : "");
if($id !== "") {
	$result = $Category->get_cat_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$cat_id = $row['cat_id'];
			$cat_name = $row['cat_name'];
		}
	}
}
if(isset($_POST['save_cat']))
{
	$cat_id = $_POST['cat_id'];
	$cat_name = $_POST['cat_name'];
	if($Category->update_cat($cat_id, $cat_name))
	{
		$message = show_success_msg("Data Updated Successfully", "view_category.php");
	}
	else
	{
		$message = show_error_msg("Error Occured. Please Try Again");
	}
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "Edit Category";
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
			<h3 class="heading_b uk-margin-bottom">Edit Category Details</h3>
				<div class="uk-grid" data-uk-grid-margin>
					<div class="uk-width-medium-1-2">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
					<div class="md-card">
						<div class="md-card-content">
                            <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>" method="POST">
                                <div class="uk-form-row">
                                    <label for="cat_name">Category Name<span class="req">*</span></label>
                                    <input type="text" name="cat_name" required class="md-input" value="<?php echo $cat_name; ?>" />
                                </div>
                                <div class="uk-form-row">
									<input type="hidden" name="cat_id" value="<?php echo $cat_id; ?>" />
                                    <button type="submit" name="save_cat" value="save_cat" class="md-btn md-btn-primary">Save</button>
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