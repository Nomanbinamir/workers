<?php
require_once("includes/classes/employer.class.php");
if ($_SESSION['session_emp_id'] == "") {
	header('location:employer_login.php');
} else {
	$employer      = new Employer();
	$message       = "";
	$emp_id        = "";
	$emp_name      = "";
	$emp_mobile    = "";
	$emp_phone     = "";
	$emp_address   = "";
	$emp_site      = "";
	$emp_email     = "";
	$user_password = "";
	$emp_status    = "";
	$id            = $_SESSION['session_emp_id'];
	if ($id !== "") {
		$result = $employer->get_emp_by_id($id);
		if ($result !== false) {
			foreach ($result as $key => $row) {
				$emp_id      = $row['emp_id'];
				$emp_name    = $row['emp_name'];
				$emp_mobile  = $row['emp_mobile'];
				$emp_phone   = $row['emp_phone'];
				$emp_address = $row['emp_address'];
				$emp_site    = $row['emp_site'];
				$emp_prev_pic = $row['emp_pic_upload'];
				$emp_email    = $row['emp_email'];
				$emp_password = htmlentities(base64_decode($row['emp_password']));
				$emp_status   = $row['emp_status'];
			}
		}
	}
	if (isset ($_POST['save_emp'])) {
		$emp_id       = $_POST['emp_id'];
		$emp_name     = $_POST['emp_name'];
		$emp_mobile   = $_POST['emp_mobile'];
		$emp_phone    = $_POST['emp_phone'];
		$emp_address  = $_POST['emp_address'];
		$emp_site     = $_POST['emp_site'];
		$emp_email    = strtolower($_POST['emp_email']);
		$emp_password = base64_encode($_POST['emp_password']);
		$emp_status   = $_POST['emp_status'];
		if ($employer->update_employee($emp_id, $emp_name, $emp_mobile, $emp_phone, $emp_address, $emp_site, $emp_email, $emp_password, $emp_status)) {
			$message = show_success_msg("Data Updated Successfully", "employer_profile.php");
		} else {
			$message = show_error_msg("Error Occured. Please Try Again");
		}
	}
	if (isset ($_POST['save_pic'])) {
		$emp_id         = $_POST['emp_id'];
		$emp_prev_pic   = $_POST['emp_prev_pic'];
		$emp_pic        = $_FILES['emp_pic']['name'];
		$emp_pic_upload = $_FILES['emp_pic']['tmp_name'];
		$emp_pic_type   = pathinfo($emp_pic, PATHINFO_EXTENSION);
		if ($emp_pic_type !== "jpeg" && $emp_pic_type !== "JPEG" && $emp_pic_type !== "png" && $emp_pic_type !== "PNG" && $emp_pic_type !== "png" && $emp_pic_type !== "jpg" && $emp_pic_type !== "JPG") {
			$message = show_error_msg("Please upload only jpg/jpeg/png/gif");
		} else {
			if ($employer->update_employer_pic($emp_id, $emp_prev_pic, $emp_pic_upload, $emp_pic_type)) {
				$message = show_success_msg("Data Updated Successfully", "employer_profile.php");
			} else {
				$message = show_error_msg("Error Occured. Please Try Again");
			}
		}
	}
	if (isset ($_POST['save_trade'])) {
		$emp_id           = $_POST['emp_id'];
		$emp_prev_trade   = $_POST['emp_prev_trade'];
		$emp_trade        = $_FILES['emp_trade']['name'];
		$emp_trade_upload = $_FILES['emp_trade']['tmp_name'];
		$emp_trade_type   = pathinfo($emp_trade, PATHINFO_EXTENSION);
		if ($emp_trade_type !== "doc" && $emp_trade_type !== "DOC" && $emp_trade_type !== "docx" && $emp_trade_type !== "DOCX" && $emp_trade_type !== "pdf" && $emp_trade_type !== "PDF") {
			$message = show_error_msg("Please upload only doc/docx/pdf");
		} else {
			if ($employer->update_employer_trade($emp_id, $emp_prev_trade, $emp_trade_upload, $emp_trade_type)) {
				$message = show_success_msg("Data Updated Successfully", "employer_profile.php");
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
		<?php
		$title = "Edit Employer";
		include_once("head_file.php");
		?>
	</head>
	<body class="sidebar_main_open">
	<!-- main header -->
	<?php require_once("includes/employer_header.php"); ?>
	<!-- main header end -->

	<!-- main sidebar -->
	<?php require_once("includes/employer_sidebar.php"); ?>
	<!-- main sidebar end -->

	<div id="page_content">
		<div id="page_content_inner">
			<h3 class="heading_b uk-margin-bottom">Edit Employer Details</h3>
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
									<label for="emp_name"> Name <span class="req">*</span></label>
									<input type="text" name="emp_name" value="<?php echo $emp_name; ?>" required
										   class="md-input"/>
								</div>
								<div class="uk-form-row">
									<label for="emp_mobile"> Mobile# <span class="req">*</span></label>
									<input type="text" name="emp_mobile" value="<?php echo $emp_mobile; ?>" required
										   class="md-input" data-parsley-type="number"/>
								</div>
								<div class="uk-form-row">
									<label for="emp_phone"> Telephone# <span class="req">*</span></label>
									<input type="text" name="emp_phone" value="<?php echo $emp_phone; ?>" required
										   class="md-input" data-parsley-type="number"/>
								</div>
								<div class="uk-form-row">
									<label for="emp_address"> Address <span class="req">*</span></label>
									<textarea name="emp_address" required
											  class="md-input"/><?php echo $emp_address; ?></textarea>
								</div>
								<div class="uk-form-row">
									<label for="emp_site"> Website <span class="req">*</span></label>
									<input name="emp_site" value="<?php echo $emp_site; ?>" required class="md-input"/>
								</div>
								<div class="uk-form-row">
									<label for="emp_email"> Email <span class="req">*</span></label>
									<input type="email" name="emp_email" value="<?php echo $emp_email; ?>" required
										   class="md-input" readonly/>
								</div>
								<div class="uk-form-row">
									<label for="emp_password"> Password <span class="req">*</span></label>
									<input type="password" name="emp_password" required
										   value="<?php echo $emp_password; ?>" class="md-input"
										   data-parsley-minlength="6"/>
								</div>
								<div class="uk-form-row">
									<input type="hidden" name="emp_id" value="<?php echo $id; ?>">
									<input type="hidden" name="emp_status" value="<?php echo $emp_status; ?>">
									<button type="submit" name="save_emp" value="save_emp"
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
									if ($emp_prev_pic != '') { ?>
										<img src="<?php echo $emp_prev_pic; ?>" height="200px" width="200px"/>
										<?php
									} else { ?>
										<img src="assets/img/logo_main.png" height="200px" width="200px"/>
									<?php } ?>

								</div>
								<div class="uk-form-row">
									<input type="file" name="emp_pic" required
										   style="display:block; margin-top: 15px;"/>
								</div>
								<div class="uk-form-row">
									<input type="hidden" name="emp_id" value="<?php echo $id; ?>">
									<input type="hidden" name="emp_prev_pic" value="<?php echo $emp_prev_pic; ?>">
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
									<label for="emp_trade"> Upload Trade License (doc/docx/pdf) <span
											class="req">*</span></label>
									<input type="file" name="emp_trade" required
										   style="display:block; margin-top: 15px;"/>
								</div>
								<div class="uk-form-row">
									<input type="hidden" name="emp_id" value="<?php echo $id; ?>">
									<input type="hidden" name="emp_prev_trade" value="<?php echo $emp_prev_trade; ?>">
									<button type="submit" name="save_trade" value="save_trade"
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

	</body>
	</html>
	<?php
}
?>