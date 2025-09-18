<?php
require_once("includes/classes/interview.class.php");
if($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
$interview = new Interview();
$message = "";
$int_id = "";
$pers_name = "";
$int_date = "";
$start_time = "";
$end_time = "";
$id = (isset($_GET['int_id']) ? $_GET['int_id'] : "");
if($id !== "") {
	$result = $interview->get_interview_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$int_id = $row['interview_id'];
			$pers_name = $row['interview_pers_name'];
			$int_date = date("d-m-Y", strtotime($row['interview_date']));
			$start_time = date("h:i A", strtotime($row['interview_start_time']));
			$end_time = date("h:i A", strtotime($row['interview_end_time']));
		}
	}
}
if(isset($_POST['save_interview']))
{
	$int_id = $_POST['int_id'];
	
	$update_flag = 0;
	
	$int_date_1 = strtotime($_POST['int_date']); 
	$int_st_time_1 = strtotime($_POST['int_st_time']); 
	$int_ed_time_1 = strtotime($_POST['int_ed_time']);
	
	$int_date_2 = strtotime($_POST['interview_date']);
	$int_st_time_2 = strtotime($_POST['interview_start_time']);
	$int_ed_time_2 = strtotime($_POST['interview_end_time']);
	
	$interview_pers_name = $_POST['interview_pers_name'];
	$interview_date = date("Y-m-d", strtotime($_POST['interview_date']));
	$interview_start_time = date("H:i:s", strtotime($_POST['interview_start_time']));
	$interview_end_time = date("H:i:s", strtotime($_POST['interview_end_time']));
	
	if(($int_date_1 == $int_date_2) && ($int_st_time_1 == $int_st_time_2) && ($int_ed_time_1 == $int_ed_time_2)) {
		$update_flag = 0;
	}
	else {
		$update_flag = 1;
	}
	
	$result = $interview->update_interview($int_id, $interview_pers_name, $interview_date, $interview_start_time, $interview_end_time, $update_flag);
	
	if($result !== true)
	{
		if($result == "time_error")
		{
			$message = show_error_msg("Error Occured. Interview Time (".$_POST['interview_start_time']." - ".$_POST['interview_end_time'].") is already occupied please choose other time.", "edit_interview.php?int_id=".$_POST['int_id']);
		}
		else 
		{
			$message = show_error_msg("Error Occured. Please try again.", "edit_interview.php?int_id=".$_POST['int_id']);
		}
	}
	else
	{
		$message = show_success_msg("Data Updated Successfully", "view_interview.php");
	}
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "Edit Interview";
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
			<h3 class="heading_b uk-margin-bottom">Edit Interview Details</h3>
				<div class="uk-grid" data-uk-grid-margin="">
                    <div class="uk-width-medium-1-2">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>" method="POST">
								<div class="uk-form-row">
                                    <label for="interview_pers_name"> Interviewer Name <span class="req">*</span></label>
                                    <input type="text" name="interview_pers_name" value="<?php echo $pers_name; ?>" required autofocus class="md-input" />
                                </div>
								<div class="uk-form-row">
									<div class="uk-input-group">
										<label for="interview_date">Date Of Interview<span class="req">*</span></label>
										<input class="md-input" type="text" id="interview_date" name="interview_date" data-uk-datepicker="{format:'DD-MM-YYYY', minDate: 0}" value="<?php echo $int_date; ?>" required />
										<span class="uk-input-group-addon"><i class="uk-input-group-icon uk-icon-calendar"></i></span>
									</div>
                                </div>
								<div class="uk-form-row">
								<div class="uk-grid">
									<div class="uk-width-large-1-2 uk-width-medium-1-1">
										<div class="uk-input-group">
											<label for="interview_start_time">Interview Start Time</label>
											<input class="md-input" type="text" name="interview_start_time" id="interview_start_time" value="<?php echo $start_time; ?>" required>
											<span class="uk-input-group-addon"><i class="uk-input-group-icon uk-icon-clock-o"></i></span>
										</div>
									</div>
									<div class="uk-width-large-1-2 uk-width-medium-1-1">
										<div class="uk-input-group">
											<label for="interview_end_time">Interview End Time</label>
											<input class="md-input" type="text" name="interview_end_time" id="interview_end_time" value="<?php echo $end_time; ?>" required>
											<span class="uk-input-group-addon"><i class="uk-input-group-icon uk-icon-clock-o"></i></span>
										</div>
									</div>
                                </div>
                                </div>
                                <div class="uk-form-row">
									<input type="hidden" name="int_id" value="<?php echo $int_id; ?>">
									<input type="hidden" name="int_date" value="<?php echo $int_date; ?>">
									<input type="hidden" name="int_st_time" value="<?php echo $start_time; ?>">
									<input type="hidden" name="int_ed_time" value="<?php echo $end_time; ?>">
                                    <button type="submit" name="save_interview" id="save_interview" value="save" class="md-btn md-btn-primary">Save</button>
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
		$('#interview_start_time').timepicker({
			'minTime': '9:00 AM',
			'maxTime': '5:30 PM',
			'timeFormat': 'h:i A',
			'step': 30,
			'disableTimeRanges': [['1:00 PM', '2:00 PM']]
		});
		$('#interview_start_time').on("changeTime", function() {
			var t = $("#interview_start_time").val();
			var str1 = t.split(":");
			var str2 = str1[1].split(" ");
			var min_add = parseInt(str2[0]) + 30;
			var hour_add = parseInt(str1[0]) + 1;
			var t2;
			if(min_add <= 30) {
				t2 = str1[0] + ":" + min_add + " " + str2[1];
			}
			else if(hour_add > 12){
				t2 = "01:00 " + str2[1];
			}
			else {
				t2 = ((hour_add < 10) ? "0"+hour_add : hour_add) + ":00 " + ((hour_add < 12) ? str2[1] : "PM");
			}
			$("#interview_end_time").val(t2).focus();
			
		});
	});
	</script>
</body>
</html>
<?php
}
else
{
	header("location: index.php");
}
?>