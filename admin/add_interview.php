<?php
require_once("includes/classes/interview.class.php");
require_once("includes/classes/employer.class.php");

if($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
$interview = new Interview();
$message = "";
$app_type = (isset($_GET['app_type']) ? $_GET['app_type'] : "");
$app_id = (isset($_GET['app_id']) ? $_GET['app_id'] : "");
$app_name = (isset($_GET['app_name']) ? $_GET['app_name'] : "");
$cand_id = (isset($_GET['cand_id']) ? $_GET['cand_id'] : "");
$cand_mobile = (isset($_GET['cand_mobile']) ? $_GET['cand_mobile'] : "");
$cand_email = (isset($_GET['cand_email']) ? $_GET['cand_email'] : "");
$emp_id = (isset($_GET['emp_id']) ? $_GET['emp_id'] : "");
$job_id = (isset($_GET['job_id']) ? $_GET['job_id'] : "");


   
//-----------------------------//
if(isset($_POST['save_interview']))
{
   
	if($_POST['app_id'] !== "" && $_POST['app_type'] !== "") {
		$app_type = $_POST['app_type'];
		$app_id = $_POST['app_id'];
		$app_name = $_POST['app_name'];
		$cand_mobile = '+'.$_POST['cand_mobile'];
		$cand_email = $_POST['cand_email'];
		$cand_id = $_POST['cand_id'];
		$emp_id = $_POST['emp_id'];
		$job_id = $_POST['job_id'];
		$interview_pers_name = $_POST['interview_pers_name'];
		$interview_date = date("Y-m-d", strtotime($_POST['interview_date']));
		$interview_start_time = date("H:i:s", strtotime($_POST['interview_start_time']));
		$interview_end_time = date("H:i:s", strtotime($_POST['interview_end_time']));

                $emp_detail = new Employer();
                $get_emp_detail=$emp_detail->get_emp_by_id($emp_id);
                $emp_address=$get_emp_detail[0]['emp_address'];
 
                $date_=date_create($interview_date);
                $day= date_format($date_,"l");
            
                $message= 'Dear Applicant, <br><br>
				Congratulations! The employer thinks you could be the possible match for the vacancy you had applied. 
                            Your interview has been scheduled as per the below-mentioned details.<br>
                            Day: '.$day.'<br> 
                            Date: '.$interview_date.'<br>
                            Location: '.$emp_address.'<br>
                            Contact Person: '.$interview_pers_name.'<br>
                            Dress Code: Formal <br>
                            Please reach on time.';
            
            
            
		$result = $interview->add_interview_schedule($app_id, $app_type, $cand_id, $emp_id, $job_id, $interview_pers_name, $interview_date, $interview_start_time, $interview_end_time,$cand_mobile,$cand_email,$message);
		if($result !== true)
		{
                    if($result == "time_error")
                    {
                            $message = show_error_msg("Error Occured. Interview Time (".$_POST['interview_start_time']." - ".$_POST['interview_end_time'].") is already occupied please choose other time.", "add_interview.php?app_type=".$_POST['app_type']."&app_id=".$_POST['app_id']."&app_name=".$_POST['app_name']."&cand_id=".$_POST['cand_id']."&emp_id=".$_POST['emp_id']."&job_id=".$_POST['job_id']);
                    }
                    else 
                    {
                            $message = show_error_msg("Error Occured. Please try again.", "add_interview.php?app_type=".$_POST['app_type']."&app_id=".$_POST['app_id']."&app_name=".$_POST['app_name']."&cand_id=".$_POST['cand_id']."&emp_id=".$_POST['emp_id']."&job_id=".$_POST['job_id']);
                    }
		}
		else 
		{
                    
                    if($_POST['app_type'] == "regd"){
                            $message = show_success_msg("Data Inserted Successfully", "view_regd_applicant.php");
                    }
                   
                    
		}
	}
	else 
	{
		$message = show_error_msg("Error Occured. Please fill up complete form.", "index.php");
	}
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "Interview Scheduler";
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
			<h3 class="heading_b uk-margin-bottom">Add Interview Schedule</h3>
                <div class="uk-grid" data-uk-grid-margin="">
                    <div class="uk-width-medium-1-2">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>" method="POST">
								<div class="uk-form-row">
                                    <label for="cand_name"> Candidate Name <span class="req">*</span></label>
                                    <input type="text" name="cand_name" value="<?php echo $app_name; ?>" readonly class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="interview_pers_name"> Interviewer Name <span class="req">*</span></label>
                                    <input type="text" name="interview_pers_name" required autofocus class="md-input" />
                                </div>
								<div class="uk-form-row">
									<div class="uk-input-group">
										<label for="interview_date">Date Of Interview<span class="req">*</span></label>
										<input class="md-input" type="text" id="interview_date" name="interview_date" data-uk-datepicker="{format:'DD-MM-YYYY', minDate: 0}" required />
										<span class="uk-input-group-addon"><i class="uk-input-group-icon uk-icon-calendar"></i></span>
									</div>
                                </div>
								<div class="uk-form-row">
								<div class="uk-grid">
									<div class="uk-width-large-1-2 uk-width-medium-1-1">
										<div class="uk-input-group">
											<label for="interview_start_time">Interview Start Time</label>
											<input class="md-input" type="text" name="interview_start_time" id="interview_start_time" required>
											<span class="uk-input-group-addon"><i class="uk-input-group-icon uk-icon-clock-o"></i></span>
										</div>
									</div>
									<div class="uk-width-large-1-2 uk-width-medium-1-1">
										<div class="uk-input-group">
											<label for="interview_end_time">Interview End Time</label>
											<input class="md-input" type="text" name="interview_end_time" id="interview_end_time" value="" required>
											<span class="uk-input-group-addon"><i class="uk-input-group-icon uk-icon-clock-o"></i></span>
										</div>
									</div>
                                </div>
                                </div>
                                <div class="uk-form-row">
									<input type="hidden" name="app_type" value="<?php echo $app_type; ?>">
									<input type="hidden" name="app_id" value="<?php echo $app_id; ?>">
									<input type="hidden" name="app_name" value="<?php echo $app_name; ?>">
									<input type="hidden" name="cand_id" value="<?php echo $cand_id; ?>">
									<input type="hidden" name="cand_mobile" value="<?php echo $cand_mobile; ?>">
									<input type="hidden" name="cand_email" value="<?php echo $cand_email; ?>">
									<input type="hidden" name="emp_id" value="<?php echo $emp_id; ?>">
									<input type="hidden" name="job_id" value="<?php echo $job_id; ?>">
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