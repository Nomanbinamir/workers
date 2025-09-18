<?php
require_once("includes/classes/category.class.php");
if($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
$category = new Category();
$message = "";
if(isset($_POST['save_category']))
{
	$category_name = $_POST['category_name'];
	if($category->add_new_category($category_name))
	{
		$message = show_success_msg("Data Inserted Successfully");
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
	$title = "Add Category";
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
			<h3 class="heading_b uk-margin-bottom">Add New Category</h3>
				<div class="uk-grid" data-uk-grid-margin="">
					<div class="uk-width-medium-1-2">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>" method="POST">
                                <div class="uk-form-row">
                                    <label for="category_name">Category Name<span class="req">*</span></label>
                                    <input type="text" name="category_name" required autofocus class="md-input" />
                                </div>
                                <div class="uk-form-row">
                                    <button type="submit" name="save_category" value="save_category" class="md-btn md-btn-primary">Save</button>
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