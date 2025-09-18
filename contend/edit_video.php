<?php
require_once("includes/classes/video.class.php");
if($_SESSION['contant_id'])
{
$video= new Video();
$message = "";
	$video_name = "";
	$video_url = "";
$id = (isset($_GET['video_id']) ? $_GET['video_id'] : "");
if($id !== "") {
	$result = $video->get_video_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$video_id	 = $row['video_id'];
			$video_name = $row['video_name'];
			$video_url = $row['video_url'];
		}
	}
}
if(isset($_POST['save_video']))
{
	$video_id = $_POST['video_id'];
	$video_name = $_POST['video_name'];
	$video_url = $_POST['video_url'];
	$result = $video->update_video($video_id, $video_name, $video_url);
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
	$title = "Add video";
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
			<h3 class="heading_b uk-margin-bottom">Add New Video</h3>
				<div class="uk-grid" data-uk-grid-margin="">
					<div class="uk-width-medium-1-1">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" name="" action="<?php echo PHP_SELF; ?>" method="POST" enctype="multipart/form-data">
                                <div class="uk-form-row">
                                    <label for="video_name">Video Name<span class="req">*</span></label>
                                    <input type="text" value="<?php echo $video_name; ?>" name="video_name" required autofocus class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="cand_address">URL <span class="req">*</span></label>
                                    <textarea  name="video_url" required class="md-input" /><?php echo $video_url; ?></textarea>
                                </div>
                                <div class="uk-form-row">
								<input type="hidden" name="video_id" value="<?php echo $video_id;?>" class="form-control" >
                                    <button type="submit" name="save_video" value="save_video" class="md-btn md-btn-primary">Save</button>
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