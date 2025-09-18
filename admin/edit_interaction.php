<?php
require_once("includes/classes/interaction.class.php");
$interaction = new Interaction();
$message = "";
$interaction_id = "";
$interaction_company_name = "";
$interaction_email = "";
$interaction_contact_no = "";
$interaction_address = "";
$interaction_person_name = "";
$interaction_person_designation = "";
$interaction_medium = "";
$interaction_date = "";
$interaction_time = "";
$interaction_comment = "";
$id = (isset($_GET['interaction_id']) ? $_GET['interaction_id'] : "");
if($id !== "") {
	$result = $interaction->get_interaction_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$interaction_id = $row['interaction_id'];
			$interaction_company_name = $row['interaction_company_name'];
			$interaction_email = strtolower($row['interaction_email']);
			$interaction_contact_no = $row['interaction_contact_no'];
			$interaction_address = $row['interaction_address'];
			$interaction_person_name = $row['interaction_person_name'];
			$interaction_person_designation = $row['interaction_person_designation'];
			$interaction_medium = $row['interaction_medium'];
			$interaction_time = date("h:i A", strtotime($row['interaction_time']));
			$interaction_date = date("d-m-Y", strtotime($row['interaction_date']));
			$interaction_comment = $row['interaction_comment'];
		}
	}
}
if(isset($_POST['save_interaction']))
{
	$interaction_id = $_POST['interaction_id'];
	$interaction_company_name = $_POST['interaction_company_name'];
	$interaction_email = strtolower($_POST['interaction_email']);
	$interaction_contact_no = $_POST['interaction_contact_no'];
	$interaction_address = $_POST['interaction_address'];
	$interaction_person_name = $_POST['interaction_person_name'];
	$interaction_person_designation = $_POST['interaction_person_designation'];
	$interaction_medium = $_POST['interaction_medium'];
	$interaction_time = date("H:i:s", strtotime($_POST['interaction_time']));
	$interaction_date = date("Y-m-d", strtotime($_POST['interaction_date']));
	$interaction_comment = $_POST['interaction_comment'];
	
	if($interaction->update_interaction($interaction_id, $interaction_company_name, $interaction_email, $interaction_contact_no, $interaction_address, $interaction_person_name, $interaction_person_designation, $interaction_medium, $interaction_time, $interaction_date, $interaction_comment))
	{
		$message = show_success_msg("Data Updated Successfully", "view_interaction.php");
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
	$title = "Edit BDO Call";
	include_once("head_file.php"); 
	?>
	<!-- Time picker -->
	<link rel="stylesheet" href="assets/css/jquery.timepicker.css">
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
			<h3 class="heading_b uk-margin-bottom">Edit BDO Call Details</h3>
				<div class="uk-grid" data-uk-grid-margin>
					<div class="uk-width-medium-1-2">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>" method="POST">
                                <div class="uk-form-row">
                                    <label for="interaction_company_name">Company Name<span class="req">*</span></label>
                                    <input type="text" name="interaction_company_name" value="<?php echo $interaction_company_name;?>" required class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="interaction_email"> Email <span class="req">*</span></label>
                                    <input type="email" name="interaction_email" value="<?php echo $interaction_email;?>" id="interaction_email" required class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="interaction_contact_no"> Telephone# <span class="req">*</span></label>
                                    <input type="text" name="interaction_contact_no" value="<?php echo $interaction_contact_no;?>" required class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="interaction_address"> Address <span class="req">*</span></label>
                                    <textarea name="interaction_address" required class="md-input" /><?php echo $interaction_address;?></textarea>
                                </div>
								<div class="uk-form-row">
                                    <label for="interaction_person_name"> Person Called <span class="req">*</span></label>
                                    <input type="text" name="interaction_person_name" value="<?php echo $interaction_person_name;?>" required class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="interaction_person_designation"> Designation <span class="req">*</span></label>
                                    <input type="text" name="interaction_person_designation" value="<?php echo $interaction_person_designation;?>" required class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="interaction_medium"> Communicated Through <span class="req">*</span></label>
                                    <input type="text" name="interaction_medium" value="<?php echo $interaction_medium;?>" required class="md-input" />
                                </div>
								<div class="uk-form-row">
									<div class="uk-input-group">
											<label for="interaction_time">Time</label>
											<input class="md-input" type="text" name="interaction_time" value="<?php echo $interaction_time;?>" id="interaction_time" required>
											<span class="uk-input-group-addon"><i class="uk-input-group-icon uk-icon-clock-o"></i></span>
									</div>
								 </div>
								 <div class="uk-form-row">
									<div class="uk-input-group">
										<label for="interaction_date">Date<span class="req">*</span></label>
										<input class="md-input" type="text" id="interaction_date" name="interaction_date" value="<?php echo $interaction_date;?>" data-uk-datepicker="{format:'DD-MM-YYYY', minDate: 0}" required />
										<span class="uk-input-group-addon"><i class="uk-input-group-icon uk-icon-calendar"></i></span>
									</div>
                                </div>
								<div class="uk-form-row">
                                    <label for="interaction_comment"> Comments <span class="req">*</span></label>
                                    <textarea name="interaction_comment" required class="md-input" /><?php echo $interaction_comment;?></textarea>
                                </div>
                                <div class="uk-form-row">
									<input type="hidden" name="interaction_id" value="<?php echo $interaction_id; ?>">
                                    <button type="submit" name="save_interaction" value="save_interaction" class="md-btn md-btn-primary">Save</button>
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
	<!--  Time picker -->
	<script src="assets/js/jquery.timepicker.min.js"></script>
	<script>
	
	$(document).ready(function() {
		$('#interaction_time').timepicker({
			'minTime': '9:00 AM',
			'maxTime': '6:00 PM',
			'timeFormat': 'h:i A',
			'step': 5,
			'disableTimeRanges': [['1:00 PM', '2:00 PM']]
		});
	});
	</script>
	<script src="bower_components/parsleyjs/dist/parsley.min.js"></script>

	<!--  forms_validation functions -->
	<script src="assets/js/pages/forms_validation.min.js"></script>

</body>
</html>