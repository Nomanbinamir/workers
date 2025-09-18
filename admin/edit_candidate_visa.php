<?php
require_once("includes/classes/agency_candidate.class.php");
require_once("includes/classes/email.php");
if($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
$candidate = new Candidate();
$message = "";
$id = (isset($_GET['cand_id']) ? $_GET['cand_id'] : "");
if($id !== "") {
	$result = $candidate->get_cand_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$cand_id = $row['cand_id'];
			$cand_email = $row['cand_email'];
			$cand_mobile = $row['cand_mobile'];
			$cand_prev_visa = $row['cand_visa_upload'];
		}
	}
}
if(isset($_POST['save_visa']))
{
	$cand_id = $_POST['cand_id'];
	$cand_email = $_POST['cand_email'];
	$cand_mobile = '+'.$_POST['cand_mobile'];
	$cand_prev_visa = $_POST['cand_prev_visa'];
	$cand_visa = $_FILES['cand_visa']['name'];
	$cand_visa_upload = $_FILES['cand_visa']['tmp_name'];
        $msg='Congratulations! Your request for VISA renewal was successful. ';
	$visa_type = pathinfo($cand_visa, PATHINFO_EXTENSION);
	if($visa_type !== "doc" && $visa_type !== "DOC" && $visa_type !== "docx" && $visa_type !== "DOCX" && $visa_type !== "pdf" && $visa_type !== "PDF") {
		$message = show_error_msg("Please upload only doc/docx/pdf", "edit_candidate_visa.php?cand_id=".$cand_id);
	}
	else {
		if($candidate->update_candidate_visa($cand_id, $cand_prev_visa, $cand_visa_upload, $visa_type,$cand_email,$cand_mobile,$msg))
		{
                    $message = show_success_msg("Data Updated Successfully. ", "view_agency_applicant.php");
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
	$title = "Add / Update Applicant visa";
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
			<h3 class="heading_b uk-margin-bottom">Add / Update Applicant Visa</h3>
				<div class="uk-grid" data-uk-grid-margin>
					<div class="uk-width-medium-1-2">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>" method="POST" enctype="multipart/form-data">
                                <div class="uk-form-row">
                                    <label for="cand_visa"> Upload visa (doc/docx/pdf) <span class="req">*</span></label>
                                    <input type="file" name="cand_visa" required style="display:block; margin-top: 15px;" />
                                </div>
                                <div class="uk-form-row">
									<input type="hidden" name="cand_id" value="<?php echo $id; ?>">
									<input type="hidden" name="cand_email" value="<?php echo $cand_email; ?>">
									<input type="hidden" name="cand_mobile" value="<?php echo $cand_mobile; ?>">
									<input type="hidden" name="cand_prev_visa" value="<?php echo $cand_prev_visa; ?>">
                                    <button type="submit" name="save_visa" value="save_visa" class="md-btn md-btn-primary">Save</button>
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