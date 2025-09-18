<?php
require_once("includes/classes/contact.class.php");
if($_SESSION['contant_id'])
{
$contact = new Contact();
$message = "";

?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "Dashboard";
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
			<h3 class="heading_b uk-margin-bottom">Dashboard</h3>
				<div class="uk-grid" data-uk-grid-margin="">
					<div class="uk-width-medium-1-1">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
						<div class="md-card-content">
                            <div class="uk-grid" data-uk-grid-margin>
							<h3>Clients</h3><br>
							</div>
                            <div class="uk-grid" data-uk-grid-margin>
							
								<div class="uk-width-medium-1-6">
									<a class="md-btn md-btn-defult" href="add_industry.php"><i class="md-icon material-icons"> library_add</i></a>
								</div>
								<div class="uk-width-medium-1-6">
									<a class="md-btn md-btn-defult" href="view_industry.php"><i class="md-icon material-icons">chrome_reader_mode</i></a>
								</div>
								
							</div>
							 <div class="uk-grid" data-uk-grid-margin>
							<h3>Pages</h3><br>
							</div>
							<div class="uk-grid" data-uk-grid-margin>
							
								<div class="uk-width-medium-1-6">
									<a class="md-btn md-btn-defult" href="add_block.php"><i class="md-icon material-icons"> library_add</i></a>
								</div>
								<div class="uk-width-medium-1-6">
									<a class="md-btn md-btn-defult" href="view_block.php"><i class="md-icon material-icons">chrome_reader_mode</i></a>
								</div>
								
							</div>
							<div class="uk-grid" data-uk-grid-margin>
							<h3>NEWS</h3><br>
							</div>
							<div class="uk-grid" data-uk-grid-margin>
								<div class="uk-width-medium-1-6">
									<a class="md-btn md-btn-defult" href="add_news.php"><i class="md-icon material-icons"> library_add</i></a>
								</div>
								<div class="uk-width-medium-1-6">
									<a class="md-btn md-btn-defult" href="view_news.php"><i class="md-icon material-icons">chrome_reader_mode</i></a>
								</div>
								
							</div>
							<div class="uk-grid" data-uk-grid-margin>
							<h3>Contact</h3><br>
							</div>
							<div class="uk-grid" data-uk-grid-margin>
								<div class="uk-width-medium-1-6">
									<a class="md-btn md-btn-defult" href="view_contact.php"><i class="md-icon material-icons">chrome_reader_mode</i></a>
								</div>
								
							</div>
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