<?php
require_once("includes/classes/news.class.php");
if($_SESSION['contant_id'])
{
$news= new News();
$message = "";
	$news_name = "";
	$news_detail = "";
$id = (isset($_GET['news_id']) ? $_GET['news_id'] : "");
if($id !== "") {
	$result = $news->get_news_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$news_id	 = $row['news_id'];
			$news_name = $row['news_name'];
			$news_detail = $row['news_detail'];
		}
	}
}
if(isset($_POST['save_news']))
{
	$news_id = $_POST['news_id'];
	$news_name = $_POST['news_name'];
	$news_detail = $_POST['news_detail'];
	$result = $news->update_news($news_id, $news_name, $news_detail);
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
	$title = "Add news";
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
			<h3 class="heading_b uk-margin-bottom">Add New news</h3>
				<div class="uk-grid" data-uk-grid-margin="">
					<div class="uk-width-medium-1-1">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" name="" action="<?php echo PHP_SELF; ?>" method="POST" enctype="multipart/form-data">
                                <div class="uk-form-row">
                                    <label for="news_name">news Name<span class="req">*</span></label>
                                    <input type="text" value="<?php echo $news_name; ?>" name="news_name" required autofocus class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="cand_address"> Source <span class="req">*</span></label>
                                    <textarea  name="news_detail" required class="md-input" /><?php echo $news_detail; ?></textarea>
                                </div>
                                <div class="uk-form-row">
								<input type="hidden" name="news_id" value="<?php echo $news_id;?>" class="form-control" >
                                    <button type="submit" name="save_news" value="save_news" class="md-btn md-btn-primary">Save</button>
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