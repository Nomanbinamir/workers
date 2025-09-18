<?php
require_once("includes/classes/lpo.class.php");
if($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
$lpo = new Lpo();
$message = "";
$id = (isset($_GET['lpo_id']) ? $_GET['lpo_id'] : "");
if($id !== "") {
	$result = $lpo->get_lpo_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$prev_demand_doc = $row['lpo_agency_doc'];
		}
	}
}
if(isset($_POST['save_doc']))
{
	$lpo_id = $_POST['lpo_id'];
	$prev_demand_doc = $_POST['prev_demand_doc'];
	$lpo_doc = $_FILES['lpo_doc']['name'];
	$lpo_doc_upload = $_FILES['lpo_doc']['tmp_name'];
	$doc_type = pathinfo($lpo_doc, PATHINFO_EXTENSION);
	
	$allowed_ext = ["doc", "DOC", "docx", "DOCX", "pdf", "PDF"];
	
	if(!in_array($doc_type, $allowed_ext)) 
	{
		$message = show_error_msg("Please upload only doc/docx/pdf");
	}
	else 
	{
		if($lpo->update_lpo_document($lpo_id, $prev_demand_doc, $lpo_doc_upload, $doc_type))
		{
			$message = show_success_msg("Data Updated Successfully", "view_job_lpo.php");
		}
		else
		{
			$message = show_error_msg("Error Occured. Please Try Again");
		}
	}
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "Update Demand Doc";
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
			<h3 class="heading_b uk-margin-bottom">Update LPO Document</h3>
				<div class="uk-grid" data-uk-grid-margin>
					<div class="uk-width-medium-1-2">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>" method="POST" enctype="multipart/form-data">
                                <div class="uk-form-row">
                                    <label for="lpo_doc"> Upload Document (doc/docx/pdf) <span class="req">*</span></label>
                                    <input type="file" name="lpo_doc" required style="display:block; margin-top: 15px;" />
                                </div>
                                <div class="uk-form-row">
									<input type="hidden" name="lpo_id" value="<?php echo $id; ?>">
									<input type="hidden" name="prev_demand_doc" value="<?php echo $prev_demand_doc; ?>">
                                    <button type="submit" name="save_doc" value="save_doc" class="md-btn md-btn-primary">Save</button>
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