<?php
require_once("includes/classes/candidate.class.php");
require_once("includes/classes/category.class.php");
require_once("includes/classes/contact.class.php");
require_once("includes/classes/countries_states_cities.class.php");
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin") {
	$category = new Category();
	$cat_data = "";
	$result   = $category->get_all_category();
	if ($result !== false) {
		foreach ($result as $key => $row) {
			$cat_data .= '<option value="' . $row['cat_id'] . '">' . $row['cat_name'] . '</option>';
		}
	}
	$csc          = new Countries_states_cities();
	$country_data = "";
	$result       = $csc->get_all_countries();
	if ($result !== false) {
		foreach ($result as $key => $row) {
			$country_data .= '<option value="' . $row['country_id'] . '" >' . $row['country_name'] . '</option>';
		}
	}
	$countries_data = "";
	$result         = $csc->get_all_countries();
	if ($result !== false) {
		foreach ($result as $key => $row) {
			$countries_data .= '<option value="' . $row['country_name'] . '"  id="' . $row['country_id'] . '">' . $row['country_name'] . '</option>';
		}
	}
	$candidate = new Candidate();
	$message   = "";
	if (isset ($_POST['save_cand'])) {
		$cand_name      = $_POST['cand_name'];
		$cand_name_last = $_POST['cand_name_last'];
		$cand_gender    = $_POST['cand_gender'];
		$cand_dob       = date("Y-m-d", strtotime($_POST['cand_dob']));
		$cand_edu       = $_POST['cand_edu'];
		$cand_ind       = $_POST['cand_ind'];
		$cand_major       = $_POST['cand_major'];
		//$cand_spec = $_POST['cand_spec'];
		$cand_spec   = "";
		$cand_exp    = $_POST['cand_exp'];
		$cand_nat    = $_POST['cand_nat'];
		$cand_mobile = $_POST['cand_mobile'];
		//$cand_phone = (isset($_POST['cand_phone']) ? $_POST['cand_phone'] : "");
		$cand_phone   = "";
		$cand_address = "";
		//$cand_address = $_POST['cand_address'];
		$cand_email      = strtolower($_POST['cand_email']);
		$cand_password   = base64_encode($_POST['cand_password']);
		$cand_status     = $_POST['cand_status'];
		$loction_country = $_POST['loction_country'];
		$loction_state   = '';
//        $loction_city    = $_POST['loction_city'];
		$loction_city = '';
		$cand_pic        = $_FILES['cand_pic']['name'];
		$cand_pic_upload = $_FILES['cand_pic']['tmp_name'];
		$cand_pic_type   = pathinfo($cand_pic, PATHINFO_EXTENSION);
		$cv_upload_path = "";
		$cand_cv        = $_FILES['cand_cv']['name'];
		$cand_cv_upload = $_FILES['cand_cv']['tmp_name'];
		$cv_type        = pathinfo($cand_cv, PATHINFO_EXTENSION);
		if ($cv_type !== "doc" && $cv_type !== "DOC" && $cv_type !== "docx" && $cv_type !== "DOCX" && $cv_type !== "pdf" && $cv_type !== "PDF") {
			$message = show_error_msg("Please upload only doc/docx/pdf");
		} else if ($cand_pic_type !== "jpeg" && $cand_pic_type !== "JPEG" && $cand_pic_type !== "png" && $cand_pic_type !== "PNG" && $cand_pic_type !== "png" && $cand_pic_type !== "jpg" && $cand_pic_type !== "JPG") {
			$message = show_error_msg("Please upload only jpg/jpeg/png/gif");
		} else {
			$contact       = new Contact();
			$contact_email = $contact->get_all_contact();
			$contact_email = $contact_email[0]['contact_email'];
			$result        = $candidate->add_new_candidate($cand_name, $cand_name_last, $cand_gender, $cand_dob, $cand_edu, $cand_ind, $cand_spec, $cand_exp, $cand_nat, $cand_mobile, $cand_phone, $cand_address, $cand_email, $cand_password, $cand_cv_upload, $cv_type, $cand_pic_upload, $cand_pic_type, $cand_status, $cv_upload_path, $loction_country, $loction_state, $loction_city, $contact_email, $cand_major);
			if ($result == false) {
				if ($result == "email_error") {
					$message = show_error_msg("Error Occured. Email already exists. Please enter another email id");
				} else {
					$message = show_error_msg("Error Occured. Please try again.");
				}
			} else {
				$message = show_success_msg("Data Inserted Successfully");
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
		<!-- additional styles for plugins -->
		<!-- kendo UI -->
		<link rel="stylesheet" href="bower_components/kendo-ui-core/styles/kendo.common-material.min.css"/>
		<link rel="stylesheet" href="bower_components/kendo-ui-core/styles/kendo.material.min.css"/>
		<?php
		$title = "Add candidate";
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
			<h3 class="heading_b uk-margin-bottom">Add New Candidate</h3>
			<div class="uk-grid" data-uk-grid-margin="">
				<div class="uk-width-medium-1-2">
					<!-- Messages -->
					<?php echo $message; ?>
					<!-- Messages -->
					<div class="md-card">
						<div class="md-card-content">
							<form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>"
								  method="POST" enctype="multipart/form-data">
								<div class="uk-form-row">
									<label for="cand_name">First Name <span class="req">*</span></label>
									<input type="text" name="cand_name" required autofocus class="md-input"/>
								</div>
								<div class="uk-form-row">
									<label for="cand_name_last">Last Name <span class="req">*</span></label>
									<input type="text" name="cand_name_last" required autofocus class="md-input"/>
								</div>
								<div class="uk-form-row">
									<label for="gender" class="uk-form-label">Gender<span class="req">*</span></label>
									<p>
										<input type="radio" name="cand_gender" id="val_radio_male" value="M"
											   data-md-icheck required/>
										<label for="val_radio_male" class="inline-label">Male</label>
									</p>
									<input type="radio" name="cand_gender" id="val_radio_female" value="F"
										   data-md-icheck/>
									<label for="val_radio_female" class="inline-label">Female</label>
								</div>
								<div class="uk-form-row">
									<div class="uk-input-group">
										<label for="cand_dob">Date Of Birth<span class="req">*</span></label>
										<input class="md-input" type="text" id="cand_dob" name="cand_dob"
											   data-uk-datepicker="{format:'DD-MM-YYYY'}" required/>
										<span class="uk-input-group-addon"><i
												class="uk-input-group-icon uk-icon-calendar"></i></span>
									</div>
								</div>
								<div class="uk-form-row">
									<label for="cand_edu"> Education (Last Degree Title)<span
											class="req">*</span></label>
									<select name="cand_edu" required class="select_custom"
											data-placeholder="-----Select------">
										<option value="" selected>--Select Last Degree Title--</option>
										<option value="High school">High school</option>
										<option value="Diploma">Diploma</option>
										<option value="Bachelor">Bachelor</option>
										<option value="Master">Master</option>
										<option value="PHD">PHD</option>
									</select>
								</div>

								<div class="uk-form-row">
									<label for="cand_exp"> Major Subjects <span class="req">*</span></label>
									<textarea name="cand_major" required class="md-input"></textarea>
								</div>

								<div class="uk-form-row">
									<label for="cand_ind"> Category <span class="req">*</span></label>
									<select id="kUI_multiselect_basic" multiple="multiple" name="cand_ind[]"
											data-placeholder="-----Select------" required multiple>
										<?php echo $cat_data; ?>
									</select>
								</div>
								<!--<div class="uk-form-row">
	<label for="cand_spec"> Speciality <span class="req">*</span></label>
	<input type="text" name="cand_spec" required class="md-input" />
</div>-->
								<div class="uk-form-row">
									<label for="cand_exp"> Current Job title <span class="req">*</span></label>
									<input type="text" name="cand_exp" required class="md-input"/>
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
									<input type="text" name="cand_mobile" required class="md-input"
										   data-parsley-type="number"/>
								</div>
								<!--<div class="uk-form-row">
	<label for="cand_phone"> Telephone# <span class="req">*</span></label>
	<input type="text" name="cand_phone" class="md-input" data-parsley-type="number" />
</div>
								<div class="uk-form-row">
	<label for="cand_address"> Address <span class="req">*</span></label>
	<textarea name="cand_address" required class="md-input" /></textarea>
</div>-->
								<div class="uk-form-row">
									<label for="cand_nat"> Current Location <span class="req">*</span></label>
									<select name="loction_country" class="countries select_custom" id="country">
										<option value="">Select Country</option>
										<?php echo $countries_data; ?>
									</select>
									<!--                                            <select name="loction_state" class="states select_custom" id="state">
																					<option value="">Select State</option>
																				</select>
																				<select name="loction_city" class="cities select_custom" id="city">
																					<option value="">Select City</option>
																				</select>-->
								</div>
								<!--<div class="uk-form-row">
									<label for="cand_email"> Enter City <span class="req">*</span></label>
									<input type="text" name="loction_city" required class="md-input" />
								</div>-->
								<div class="uk-form-row">
									<label for="cand_email"> Email <span class="req">*</span></label>
									<input type="email" name="cand_email" id="cand_email" required class="md-input"/>
								</div>
								<div class="uk-form-row">
									<label for="cand_password"> Password <span class="req">*</span></label>
									<input type="text" name="cand_password" required class="md-input"
										   data-parsley-minlength="6"/>
								</div>
								<div class="uk-form-row">
									<label for="cand_cv"> Upload CV (doc/docx/pdf) <span class="req">*</span></label>
									<input type="file" name="cand_cv" required/>
								</div>

								<div class="uk-form-row">
									<label for="emp_trade"> Upload Photo (png/jpeg/gif) <span
											class="req">*</span></label>
									<input type="file" name="cand_pic" required/>
								</div>
								<div class="uk-form-row">
									<label for="cand_status"> Login Status <span class="req">*</span></label>
									<select name="cand_status" class="select_custom" required>
										<option value="">--Select--</option>
										<option value="1">Active</option>
										<option value="0">Suspended</option>
									</select>
								</div>
								<div class="uk-form-row">
									<button type="submit" name="save_cand" id="save_cand" value="save"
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
	<!-- page specific plugins -->
	<!-- kendo UI -->
	<script src="assets/js/kendoui.custom.min.js"></script>
	<!--  kendoui functions -->
	<script src="assets/js/pages/kendoui.min.js"></script>


	</body>
	</html>
	<?php
} else {
	header("location: index.php");
}
?>