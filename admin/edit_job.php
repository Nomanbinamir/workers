<?php
require_once("includes/classes/job.class.php");
require_once("includes/classes/employer.class.php");
require_once("includes/classes/category.class.php");
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin") {
	$message         = "";
	$job             = new Job();
	$job_id          = "";
	$job_emp         = "";
	$job_ind         = "";
	$job_type        = "";
	$job_title       = "";
	$job_exp_type    = "";
	$job_expr        = "";
	$job_loc         = "";
	$job_total       = "";
	$job_desig       = "";
	$job_timing      = "";
	$job_salary      = "";
	$job_detail      = "";
	$job_post_date   = "";
	$job_expiry_date = "";
	$job_status      = "";
	$job_emp_detail  = "";
	$id              = (isset($_GET['job_id']) ? $_GET['job_id'] : "");
	if ($id !== "") {
		$result = $job->get_job_by_id($id);
		if ($result !== false) {
			foreach ($result as $key => $row) {
				$job_id   = $row['job_id'];
				$job_ind  = $row['job_ind'];
				$job_type = $row['job_type'];
				//$job_exp_type = $row['job_exp_type'];
				$job_emp         = $row['job_employer'];
				$job_title       = $row['job_title'];
				$job_expr        = $row['job_exp_req'];
				$job_loc         = $row['job_location'];
				$job_total       = $row['job_tot_pos'];
				$job_desig       = $row['job_desig'];
				$job_timing      = $row['job_timing'];
				$job_salary      = $row['job_salary'];
				$job_detail      = $row['job_details'];
				$job_expiry_date = date("d-m-Y", strtotime($row['job_expiry_date']));
				$job_status      = $row['job_status'];
				$job_emp_detail  = $row['job_emp_detail'];
			}
		}
	}
	$category = new Category();
	$cat_data = "";
	$result   = $category->get_all_category();
	if ($result !== false) {
		foreach ($result as $key => $row) {
			if ($row['cat_id'] == $job_ind) {
				$cat_data .= '<option value="' . $row['cat_id'] . '" selected>' . $row['cat_name'] . '</option>';
			} else {
				$cat_data .= '<option value="' . $row['cat_id'] . '" >' . $row['cat_name'] . '</option>';
			}
		}
	}
	$employer = new Employer();
	$emp_data = "";
	$result   = $employer->get_all_employers();
	if ($result !== false) {
		foreach ($result as $key => $row) {
			if ($row['emp_id'] == $job_emp) {
				$emp_data .= '<option value="' . $row['emp_id'] . '" selected>' . $row['emp_name'] . '</option>';
			} else {
				$emp_data .= '<option value="' . $row['emp_id'] . '">' . $row['emp_name'] . '</option>';
			}
		}
	}
	if (isset($_POST['save_job'])) {
		$job_id  = $_POST['job_id'];
		$job_emp = $_POST['job_emp'];
		$job_ind = $_POST['job_ind'];
		//$job_exp_type = $_POST['job_exp_type'];
		$job_exp_type   = "";
		$job_title      = $_POST['job_title'];
		$job_expr       = $_POST['job_expr'];
		$job_loc        = $_POST['job_loc'];
		$job_salary     = $_POST['job_salary'];
		$job_detail     = $_POST['job_detail'];
		$job_expiry     = date("Y-m-d", strtotime($_POST['job_expiry']));
		$job_status     = $_POST['job_status'];
		$job_emp_detail = $_POST['job_emp_detail'];
		$job_timing     = '';// hide timings
		$job_type       = ''; // hide type
		$job_total      = 0;  // hide total positions
		$job_desig      = $_POST['job_desig'];  //using as competencies
		//$job_type       = $_POST['job_type'];
		//$job_total      = $_POST['job_total'];
		//$job_timing     = $_POST['job_timing'];
		if ($job->update_job($job_id, $job_emp, $job_ind, $job_type, $job_exp_type, $job_title, $job_expr, $job_loc, $job_total, $job_desig, $job_timing, $job_salary, $job_detail, $job_expiry, $job_status, $job_emp_detail)) {
			$message = show_success_msg("Data Updated Successfully", "view_job.php");
		} else {
			$message = show_error_msg("Error Occured. Please Try Again");
		}
	}
	?>
	<!doctype html>
	<!--[if lte IE 9]>
	<html class="lte-ie9" lang="en"> <![endif]-->
	<!--[if gt IE 9]><!-->
	<html lang="en" xmlns="http://www.w3.org/1999/html" xmlns="http://www.w3.org/1999/html"> <!--<![endif]-->
	<head>
		<?php
		$title = "Edit Job";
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
			<h3 class="heading_b uk-margin-bottom">Edit Job Details</h3>
			<div class="uk-grid" data-uk-grid-margin>
				<div class="uk-width-medium-1-2">
					<!-- Messages -->
					<?php echo $message; ?>
					<!-- Messages -->
					<div class="md-card">
						<div class="md-card-content">
							<form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>"
								  method="POST">
								<div class="uk-form-row">
									<label for="job_emp"> Employer Name <span class="req">*</span></label>
									<select name="job_emp" class="select_custom" required>
										<option value="">--Select--</option>
										<?php echo $emp_data; ?>
									</select>
								</div>
								<div class="uk-form-row">
									<label for="job_ind"> Category <span class="req">*</span></label>
									<select name="job_ind" class="select_custom" required>
										<option value="">--Select--</option>
										<?php echo $cat_data; ?>
									</select>
								</div>
								<!--								<div class="uk-form-row">
                                    <label for="job_type"> Job Type <span class="req">*</span></label>
                                    <select name="job_type" class="select_custom" required>
										<option value="">--Select--</option>
										<option value="full" <?php echo($job_type == "full" ? "selected" : ""); ?>>Full Time</option>
										<option value="part" <?php echo($job_type == "part" ? "selected" : ""); ?>>Part Time</option>
										<option value="contract" <?php echo($job_type == "contract" ? "selected" : ""); ?>>Contract</option>
									</select>
                                </div>-->
								<div class="uk-form-row">
									<label for="job_title"> Job position <span class="req">*</span></label>
									<input type="text" name="job_title" value="<?php echo $job_title; ?>" required
										   class="md-input"/>
								</div>
								<div class="uk-form-row">
									<label for="job_desig"> Competencies <span class="req">*</span></label>
									<textarea name="job_desig" required
											  class="ckeditor"><?php echo $job_desig; ?></textarea>
								</div>
								<!--								<div class="uk-form-row">
                                    <label for="job_total"> Total Positions <span class="req">*</span></label>
                                    <input type="number" name="job_total" value="<?php echo $job_total; ?>" required class="md-input" />
                                </div>-->
								<div class="uk-form-row">
									<label for="job_loc"> Location <span class="req">*</span></label>
									<input type="text" name="job_loc" value="<?php echo $job_loc; ?>" required
										   class="md-input"/>
								</div>
								<!--<div class="uk-form-row">
                                    <label for="job_exp_type"> Job Experience Type <span class="req">*</span></label>
                                    <select name="job_exp_type" class="select_custom" required>
										<option value="">--Select--</option>
										<option value="junior" <?php echo($job_exp_type == "junior" ? "selected" : ""); ?>>Junior</option>
										<option value="senior" <?php echo($job_exp_type == "senior" ? "selected" : ""); ?>>Senior</option>
										<option value="manager" <?php echo($job_exp_type == "manager" ? "selected" : ""); ?>>Manager</option>
									</select>
                                </div>-->
								<div class="uk-form-row">
									<label for="job_expr"> Experience Required <span class="req">*</span></label>
									<textarea name="job_expr" required
											  class="ckeditor"><?php echo $job_expr; ?></textarea>
								</div>
								<!--								<div class="uk-form-row">
                                    <label for="job_timing"> Timing <span class="req">*</span></label>
                                    <input type="text" name="job_timing" value="<?php echo $job_timing; ?>" required class="md-input" />
                                </div>-->
								<div class="uk-form-row">
									<label for="job_salary"> Package Range <span class="req">*</span></label>
									<input type="text" name="job_salary" value="<?php echo $job_salary; ?>" required
										   class="md-input"/>
								</div>
								<div class="uk-form-row">
									<label for="job_detail">Job Description <span class="req">*</span></label>
									<textarea name="job_detail" required
											  class="ckeditor"><?php echo $job_detail; ?></textarea>
								</div>
								<div class="uk-form-row">
									<div class="uk-input-group">
										<label for="job_expiry"> Date Of Expiry <span class="req">*</span></label>
										<input class="md-input" type="text" id="job_expiry" name="job_expiry"
											   data-uk-datepicker="{format:'DD-MM-YYYY'}" required
											   value="<?php echo $job_expiry_date; ?>"/>
										<span class="uk-input-group-addon"><i
												class="uk-input-group-icon uk-icon-calendar"></i></span>
									</div>
								</div>
								<div class="uk-form-row">
									<label for="job_status"> Job Status <span class="req">*</span></label>
									<select name="job_status" class="select_custom" required>
										<option value="">--Select--</option>
										<option value="1" <?php echo($job_status == 1 ? "selected" : ""); ?>>Active
										</option>
										<option value="0" <?php echo($job_status == 0 ? "selected" : ""); ?>>Suspended
										</option>
									</select>
								</div>
								<div class="uk-form-row">
									<label for="job_emp_detail"> Job Status <span class="req">*</span></label>
									<select name="job_emp_detail" class="select_custom" required>
										<option value="">--Select--</option>
										<option value="1" <?php echo($job_emp_detail == 1 ? "selected" : ""); ?>>Show
										</option>
										<option value="0" <?php echo($job_emp_detail == 0 ? "selected" : ""); ?>>Hide
										</option>
									</select>
								</div>
								<div class="uk-form-row">
									<input type="hidden" name="job_id" value="<?php echo $job_id; ?>">
									<button type="submit" name="save_job" id="save_job" value="save"
											class="md-btn md-btn-primary">Save
									</button>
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
	<script src="bower_components/ckeditor/ckeditor.js"></script>
	</body>
	</html>
	<?php
} else {
	header("location: index.php");
}
?>