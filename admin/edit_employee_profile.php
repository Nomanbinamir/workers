<?php
require_once("includes/classes/candidate.class.php");
require_once("includes/classes/category.class.php");
require_once("includes/classes/countries.class.php");
if ($_SESSION['session_employee_id'] == "") {
	header('location:emp_login.php');
} else {
	$candidate      = new Candidate();
	$message        = "";
	$cand_id        = "";
	$cand_name      = "";
	$cand_name_last = "";
	$cand_gender    = "";
	$cand_dob       = "";
	$cand_edu       = "";
	$cand_ind       = "";
	$cand_major     = "";
	$cand_spec      = "";
	$cand_exp       = "";
	$cand_nat       = "";
	$cand_mobile    = "";
	$cand_phone     = "";
	$cand_prev_pic  = '';
	$cand_address   = "";
	$cand_email     = "";
	$cand_password  = "";
	$cand_status    = "";
	$id             = $_SESSION['session_employee_id'];
	if ($id !== "") {
		$result = $candidate->get_cand_by_id($id);
		if ($result !== false) {
			foreach ($result as $key => $row) {
				$cand_id        = $row['cand_id'];
				$cand_name      = $row['cand_name'];
				$cand_name_last = $row['cand_name_last'];
				$cand_dob       = date("d-m-Y", strtotime($row['cand_dob']));
				$cand_gender    = $row['cand_gender'];
				$cand_edu       = $row['cand_edu'];
				$cand_ind       = $row['cand_ind'];
				$cand_major     = $row['cand_major'];
				//$cand_spec = $row['cand_spec'];
				$cand_spec     = "";
				$cand_exp      = $row['cand_exp'];
				$cand_nat      = $row['cand_nat'];
				$cand_mobile   = $row['cand_mobile'];
				$cand_prev_pic = $row['cand_pic_upload'];
				//$cand_phone = $row['cand_phone'];
				$cand_phone = "";
				//$cand_address = $row['cand_address'];
				$cand_address  = "";
				$cand_email    = $row['cand_email'];
				$cand_password = htmlentities(base64_decode($row['cand_password']));
				$cand_status   = $row['cand_status'];
			}
		}
	}
	$category = new Category();
	$cat_data = "";
	$result   = $category->get_all_category();
	if ($result !== false) {
		foreach ($result as $key => $row) {
			if ($row['cat_id'] == $cand_ind) {
				$cat_data .= '<option value="' . $row['cat_id'] . '" selected>' . $row['cat_name'] . '</option>';
			} else {
				$cat_data .= '<option value="' . $row['cat_id'] . '" >' . $row['cat_name'] . '</option>';
			}
		}
	}
	$country      = new Countries();
	$country_data = "";
	$result       = $country->get_all_countries('edit');
	if ($result !== false) {
		$custom_country = '';
		$countries      = '';
		foreach ($result as $key => $row) {
			if ($row['country_id'] == $cand_nat && $row['country_added'] == 0) {
				$countries .= '<option value="' . $row['country_id'] . '" selected>' . $row['country_name'] . '</option>';
			} elseif ($row['country_id'] == $cand_nat && $row['country_added'] == 1) {
				$custom_country = '<option value="' . $row['country_id'] . '" selected>' . $row['country_name'] . '</option>';
				$custom_country .= '<option value="" disabled>&nbsp;</option>';
			} elseif ($row['country_id'] != $cand_nat && $row['country_added'] == 1) {
				continue;
			} else {
				$countries .= '<option value="' . $row['country_id'] . '">' . $row['country_name'] . '</option>';
			}
		}
		$country_data .= $custom_country;
		$country_data .= $countries;
	}
	if (isset ($_POST['save_cand'])) {
		$cand_id        = $_POST['cand_id'];
		$cand_name      = $_POST['cand_name'];
		$cand_name_last = $_POST['cand_name_last'];
		$cand_gender    = $_POST['cand_gender'];
		$cand_dob       = date("Y-m-d", strtotime($_POST['cand_dob']));
		$cand_edu       = $_POST['cand_edu'];
		$cand_ind       = $_POST['cand_ind'];
		$cand_major     = $_POST['cand_major'];
		//$cand_spec = $_POST['cand_spec'];
		$cand_spec     = "";
		$cand_prev_cv  = $_POST['cand_cv_upload'];
		$cand_exp      = $_POST['cand_exp'];
		$cand_nat      = $_POST['cand_nat'];
		$cand_mobile   = $_POST['cand_mobile'];
		$cand_phone    = (isset ($_POST['cand_phone']) ? $_POST['cand_phone'] : "");
		$cand_address  = $_POST['cand_address'];
		$cand_email    = strtolower($_POST['cand_email']);
		$cand_password = base64_encode($_POST['cand_password']);
		$cand_status   = $_POST['cand_status'];
		if ($candidate->update_candidate($cand_id, $cand_name, $cand_name_last, $cand_gender, $cand_dob, $cand_edu, $cand_ind, $cand_spec, $cand_exp, $cand_nat, $cand_mobile, $cand_phone, $cand_address, $cand_email, $cand_password, $cand_status, $cand_major)) {
			$message = show_success_msg("Data Updated Successfully", "emp_profile.php");
		} else {
			$message = show_error_msg("Error Occured. Please Try Again");
		}
	}
	if (isset ($_POST['save_pic'])) {
		$cand_id         = $_POST['cand_id'];
		$cand_prev_pic   = $_POST['cand_prev_pic'];
		$cand_pic        = $_FILES['cand_pic']['name'];
		$cand_pic_upload = $_FILES['cand_pic']['tmp_name'];
		$pic_type        = pathinfo($cand_pic, PATHINFO_EXTENSION);
		if ($pic_type !== "jpeg" && $pic_type !== "JPEG" && $pic_type !== "png" && $pic_type !== "PNG" && $pic_type !== "png" && $pic_type !== "jpg" && $pic_type !== "JPG") {
			$message = show_error_msg("Please upload only doc/docx/pdf");
		} else {
			if ($candidate->update_candidate_pic($cand_id, $cand_prev_pic, $cand_pic_upload, $pic_type)) {
				$message = show_success_msg("Data Updated Successfully", "emp_profile.php");
			} else {
				$message = show_error_msg("Error Occured. Please Try Again");
			}
		}
	}
	if (isset ($_POST['save_cv'])) {
		$cand_id        = $_POST['cand_id'];
		$cand_prev_cv   = $_POST['cand_prev_cv'];
		$cand_cv        = $_FILES['cand_cv']['name'];
		$cand_cv_upload = $_FILES['cand_cv']['tmp_name'];
		$cv_type        = pathinfo($cand_cv, PATHINFO_EXTENSION);
		if ($cv_type !== "doc" && $cv_type !== "DOC" && $cv_type !== "docx" && $cv_type !== "DOCX" && $cv_type !== "pdf" && $cv_type !== "PDF") {
			$message = show_error_msg("Please upload only doc/docx/pdf");
		} else {
			if ($candidate->update_candidate_cv($cand_id, $cand_prev_cv, $cand_cv_upload, $cv_type)) {
				$message = show_success_msg("Data Updated Successfully", "emp_profile.php");
			} else {
				$message = show_error_msg("Error Occured. Please Try Again");
			}
		}
	}
	?>
	<!doctype html>
	<!--[if lte IE 9]>
	<html class="lte-ie9" lang="en"> <![endif]-->
	<!--[if gt IE 9]><!-->
	<html lang="en"> <!--<![endif]-->
	<head>
		<link rel="stylesheet" href="bower_components/kendo-ui-core/styles/kendo.common-material.min.css"/>
		<link rel="stylesheet" href="bower_components/kendo-ui-core/styles/kendo.material.min.css"/>
		<?php
		$title = "Edit candidate";
		include_once("head_file.php");
		?>
	</head>
	<body class="sidebar_main_open">
	<!-- main header -->
	<?php require_once("includes/emp_header.php"); ?>
	<!-- main header end -->

	<!-- main sidebar -->
	<?php require_once("includes/emp_sidebar.php"); ?>
	<!-- main sidebar end -->

	<div id="page_content">
		<div id="page_content_inner">
			<h3 class="heading_b uk-margin-bottom">Edit candidate Details</h3>
			<div class="uk-grid" data-uk-grid-margin>
				<div class="uk-width-medium-7-10">
					<!-- Messages -->
					<?php echo $message; ?>
					<!-- Messages -->
					<div class="md-card">
						<div class="md-card-content">
							<form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>"
								  method="POST">
								<div class="uk-form-row">
									<label for="cand_name"> Name <span class="req">*</span></label>
									<input type="text" name="cand_name" value="<?php echo $cand_name; ?>" required
										   autofocus class="md-input"/>
								</div>
								<div class="uk-form-row">
									<label for="cand_name"> Name <span class="req">*</span></label>
									<input type="text" name="cand_name_last" value="<?php echo $cand_name_last; ?>"
										   required autofocus class="md-input"/>
								</div>
								<div class="uk-form-row">
									<label for="gender" class="uk-form-label">Gender<span class="req">*</span></label>
									<p>
										<input type="radio"
											   name="cand_gender" <?php echo ($cand_gender == "M") ? "checked" : ""; ?>
											   id="val_radio_male" value="M" data-md-icheck required/>
										<label for="val_radio_male" class="inline-label">Male</label>
									</p>
									<input type="radio"
										   name="cand_gender" <?php echo ($cand_gender == "F") ? "checked" : ""; ?>
										   id="val_radio_female" value="F" data-md-icheck/>
									<label for="val_radio_female" class="inline-label">Female</label>
								</div>
								<div class="uk-form-row">
									<div class="uk-input-group">
										<label for="cand_dob">Date Of Birth<span class="req">*</span></label>
										<input class="md-input" type="text" value="<?php echo $cand_dob; ?>"
											   id="cand_dob" name="cand_dob" data-uk-datepicker="{format:'DD-MM-YYYY'}"
											   required/>
										<span class="uk-input-group-addon"><i
												class="uk-input-group-icon uk-icon-calendar"></i></span>
									</div>
								</div>
								<div class="uk-form-row">
									<label for="cand_edu">Last Degree Title<span class="req">*</span></label>
									<select name="cand_edu" class="browser-default validate select_custom" required="">
										<option value="">--Select Last Degree Title--</option>
										<option
											value="High school" <?php echo ($cand_edu == "High school") ? "selected" : ""; ?>>
											High school
										</option>
										<option
											value="Diploma" <?php echo ($cand_edu == "Diploma") ? "selected" : ""; ?>>
											Diploma
										</option>
										<option
											value="Bachelor" <?php echo ($cand_edu == "Bachelor") ? "selected" : ""; ?>>
											Bachelor
										</option>
										<option value="Master" <?php echo ($cand_edu == "Master") ? "selected" : ""; ?>>
											Master
										</option>
										<option value="PHD" <?php echo ($cand_edu == "PHD") ? "selected" : ""; ?>>PHD
										</option>
									</select>
								</div>

								<div class="uk-form-row">
									<label for="cand_exp"> Major Subjects <span class="req">*</span></label>
									<textarea name="cand_major" required
											  class="md-input"><?php echo $cand_major; ?></textarea>
								</div>

								<div class="uk-form-row">
									<label for="cand_ind"> Sector <span class="req">*</span></label>
									<select id="kUI_multiselect_basic" multiple="multiple" name="cand_ind[]"
											data-placeholder="-----Select------" required multiple>
										<?php echo $cat_data; ?>
									</select>
								</div>
								<!--<div class="uk-form-row">
            <label for="cand_spec"> Speciality <span class="req">*</span></label>
            <input type="text" name="cand_spec"  value="<?php echo $cand_spec; ?>" required class="md-input" />
        </div>-->
								<div class="uk-form-row">
									<label for="cand_exp">Current Job title <span class="req">*</span></label>
									<input type="text" name="cand_exp" value="<?php echo $cand_exp; ?>" required
										   class="md-input"/>
								</div>
								<div class="uk-form-row">
									<label for="cand_nat"> Nationality <span class="req">*</span></label>
									<select name="cand_nat" class="select_custom" required>
										<option value="">--Select--</option>
										<?php echo $country_data; ?>
									</select>
								</div>
								<div class="uk-form-row">
									<label for="cand_mobile"> Mobile# <span class="req">*</span></label>
									<input type="text" name="cand_mobile" value="<?php echo $cand_mobile; ?>" required
										   class="md-input" data-parsley-type="number"/>
								</div>
								<!--<div class="uk-form-row">
            <label for="cand_phone"> Telephone# <span class="req">*</span></label>
            <input type="text" name="cand_phone" value="<?php echo $cand_phone; ?>" class="md-input" data-parsley-type="number" />
        </div>-->
								<!--<div class="uk-form-row">
            <label for="cand_address"> Address <span class="req">*</span></label>
            <textarea name="cand_address"  required class="md-input" /><?php echo $cand_address; ?></textarea>
        </div>-->
								<div class="uk-form-row">
									<label for="cand_email"> Email <span class="req">*</span></label>
									<input type="email" name="cand_email" value="<?php echo $cand_email; ?>"
										   id="cand_email" required readonly class="md-input"/>
								</div>
								<div class="uk-form-row">
									<label for="cand_password"> Password <span class="req">*</span></label>
									<input type="text" name="cand_password" value="<?php echo $cand_password; ?>"
										   required class="md-input" data-parsley-minlength="6"/>
								</div>
								<div class="uk-form-row">
									<input type="hidden" name="cand_id" value="<?php echo $cand_id; ?>">
									<input type="hidden" name="cand_status" value="<?php echo $cand_status; ?>">
									<button type="submit" name="save_cand" value="save_cand"
											class="md-btn md-btn-primary">Save
									</button>
								</div>
							</form>
						</div>
					</div>
				</div>

				<div class="uk-width-medium-3-10">
					<div class="md-card">
						<div class="md-card-content">
							<form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>"
								  method="POST" enctype="multipart/form-data">
								<div class="uk-form-row">
									<label for="emp_trade"> Upload Profile picture (gif/jpeg/png) <span
											class="req">*</span></label>
								</div>
								<div class="uk-form-row">

									<?php
									if ($cand_prev_pic != '') {
										?>
										<img src="<?php echo $cand_prev_pic; ?>" height="200px" width="200px"/>
										<?php
									} else {
										?>
										<img src="assets/img/logo_main.png" height="200px" width="200px"/>
									<?php } ?>
								</div>
								<div class="uk-form-row">
									<input type="file" name="cand_pic" required
										   style="display:block; margin-top: 15px;"/>
								</div>
								<div class="uk-form-row">
									<input type="hidden" name="cand_id" value="<?php echo $id; ?>">
									<input type="hidden" name="cand_prev_pic" value="<?php echo $cand_prev_pic; ?>">
									<button type="submit" name="save_pic" value="save_pic"
											class="md-btn md-btn-primary">Save
									</button>
								</div>
							</form>
						</div>
					</div>

					<div class="md-card">
						<div class="md-card-content">
							<form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>"
								  method="POST" enctype="multipart/form-data">
								<div class="uk-form-row">
									<label for="cand_cv"> Upload CV (doc/docx/pdf) <span class="req">*</span></label>
									<input type="file" name="cand_cv" required
										   style="display:block; margin-top: 15px;"/>
								</div>
								<div class="uk-form-row">
									<input type="hidden" name="cand_id" value="<?php echo $id; ?>">
									<input type="hidden" name="cand_prev_cv" value="<?php echo $cand_prev_cv; ?>">
									<button type="submit" name="save_cv" value="save_cv" class="md-btn md-btn-primary">
										Save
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
	<script>
		$('#cand_collar').on("change", function () {
			if ($(this).val() == "Blue Collar") {
				$('#skill_status').css('display', 'block');
				$('#cand_skill').prop('required', true);
			} else {
				$('#skill_status').css('display', 'none');
				$('#cand_skill').prop('required', false);
			}
		});
	</script>
	<!--  forms_validation functions -->
	<script src="assets/js/pages/forms_validation.min.js"></script>
	<!-- page specific plugins -->
	<!-- kendo UI -->
	<script src="assets/js/kendoui.custom.min.js"></script>
	<!--  kendoui functions -->
	<script src="assets/js/pages/kendoui.min.js"></script>
	</body>
	</html>
	<?php
}
?>