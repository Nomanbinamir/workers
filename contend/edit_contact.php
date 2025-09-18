<?php
require_once("includes/classes/contact.class.php");
if ($_SESSION['contant_id']) {
	$contact                 = new Contact();
	$message                 = "";
	$contact_address         = "";
	$contact_tel             = "";
	$contact_fax             = "";
	$contact_tollfree        = "";
	$contact_email           = "";
	$contact_trade_no        = '';
	$contact_trade_upload    = '';
	$contact_company_profile = '';
	$contact_web             = "";
	$id                      = (isset ($_GET['contact_id']) ? $_GET['contact_id'] : "");
	if ($id !== "") {
		$result = $contact->get_contact_by_id($id);
		if ($result !== false) {
			foreach ($result as $key => $row) {
				$contact_id       = $row['contact_id'];
				$contact_address  = $row['contact_address'];
				$contact_bank     = $row['contact_bank'];
				$contact_tel      = $row['contact_tel'];
				$contact_fax      = $row['contact_fax'];
				$contact_tollfree = $row['contact_tollfree'];
				$contact_email    = $row['contact_email'];
				$contact_web      = $row['contact_web'];
				$contact_trade_no        = $row['contact_trade_no'];
				$contact_trade_upload    = $row['contact_trade_upload'];
				$contact_company_profile = $row['contact_dowload_profile'];
			}
		}
	}
	if (isset ($_POST['save_contact'])) {
		$contact_id       = $_POST['contact_id'];
		$contact_address  = $_POST['contact_address'];
		$contact_bank     = $_POST['contact_bank'];
		$contact_tel      = $_POST['contact_tel'];
		$contact_fax      = $_POST['contact_fax'];
		$contact_tollfree = $_POST['contact_tollfree'];
		$contact_email    = $_POST['contact_email'];
		$contact_web      = $_POST['contact_web'];
		$contact_trade_no = $_POST['contact_trade_no'];
		$result = $contact->update_contact($contact_id, $contact_address, $contact_tel, $contact_fax, $contact_tollfree, $contact_email, $contact_web, $contact_bank, $contact_trade_no);
		if ($result !== true) {
			$message = show_error_msg("Error Occured. Please try again.");
		} else {
			$message = show_success_msg("Data Update Successfully");
		}
	}
	if (isset ($_POST['save_trade_file'])) {
		$id         = 1;
		$prev_pic   = $_POST['prev_trade_file'];
		$pic        = $_FILES['contact_trade_upload']['name'];
		$pic_upload = $_FILES['contact_trade_upload']['tmp_name'];
		$pic_type   = pathinfo($pic, PATHINFO_EXTENSION);
		if ($pic_type !== "jpeg" && $pic_type !== "JPEG" && $pic_type !== "png" && $pic_type !== "PNG" && $pic_type !== "png" && $pic_type !== "jpg" && $pic_type !== "JPG" && $pic_type !== "PDF" && $pic_type !== "pdf") {
			$message = show_error_msg("Please upload only doc/docx/pdf");
		} else {
			if ($contact->update_trade_license($id, $prev_pic, $pic_upload, $pic_type)) {
				$message = show_success_msg("Data Updated Successfully", "view_contact.php");
			} else {
				$message = show_error_msg("Error Occured. Please Try Again");
			}
		}
	}
	if (isset ($_POST['save_profile_file'])) {
		$id         = 1;
		$prev_pic   = $_POST['prev_profile_file'];
		$pic        = $_FILES['contact_profile_upload']['name'];
		$pic_upload = $_FILES['contact_profile_upload']['tmp_name'];
		$pic_type   = pathinfo($pic, PATHINFO_EXTENSION);
		if ($pic_type !== "jpeg" && $pic_type !== "JPEG" && $pic_type !== "png" && $pic_type !== "PNG" && $pic_type !== "png" && $pic_type !== "jpg" && $pic_type !== "JPG" && $pic_type !== "PDF" && $pic_type !== "pdf") {
			$message = show_error_msg("Please upload only doc/docx/pdf");
		} else {
			if ($contact->update_company_profile($id, $prev_pic, $pic_upload, $pic_type)) {
				$message = show_success_msg("Data Updated Successfully", "view_contact.php");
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
		$title = "Edit Contact";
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
			<h3 class="heading_b uk-margin-bottom">Edit contact</h3>
			<div class="uk-grid" data-uk-grid-margin="">
				<div class="uk-width-medium-1-1">
					<!-- Messages -->
					<?php echo $message; ?>
					<!-- Messages -->
					<div class="md-card">
						<div class="md-card-content">
							<form id="form_validation" name="" action="<?php echo PHP_SELF; ?>" method="POST"
								  enctype="multipart/form-data">
								<div class="uk-form-row">
									<label for="contact_web">Website<span class="req">*</span></label>
									<input type="text" name="contact_web" required autofocus
										   value="<?php echo $contact_web; ?>" class="md-input"/>
								</div>
								<div class="uk-form-row">
									<label for="contact_email">Email<span class="req">*</span></label>
									<input type="email" name="contact_email" value="<?php echo $contact_email; ?>"
										   required autofocus class="md-input"/>
								</div>
								<div class="uk-form-row">
									<label for="contact_tollfree">Toll free<span class="req">*</span></label>
									<input type="tel" name="contact_tollfree" value="<?php echo $contact_tollfree; ?>"
										   required autofocus class="md-input"/>
								</div>
								<div class="uk-form-row">
									<label for="contact_fax">Fax<span class="req">*</span></label>
									<input type="tel" value="<?php echo $contact_fax; ?>" name="contact_fax" required
										   autofocus class="md-input"/>
								</div>
								<div class="uk-form-row">
									<label for="contact_tel">Tel<span class="req">*</span></label>
									<input type="tel" name="contact_tel" required autofocus
										   value="<?php echo $contact_tel; ?>" class="md-input"/>
								</div>
								<div class="uk-form-row">
									<label for="contact_trade">Trade License No.<span class="req">*</span></label>
									<input type="tel" name="contact_trade_no" required autofocus
										   value="<?php echo $contact_trade_no; ?>" class="md-input"/></div>
								<div class="uk-form-row">
									<label for="contact_address"> Address <span class="req">*</span></label>
									<textarea class="ckeditor" name="contact_address" required class="md-input"/>
									<?php echo $contact_address; ?></textarea>
								</div>

								<div class="uk-form-row">
									<label for="contact_address"> Bank Detail <span class="req">*</span></label>
									<textarea class="ckeditor" name="contact_bank" required class="md-input"/>
									<?php echo $contact_bank; ?></textarea>
								</div>

								<div class="uk-form-row">
									<input type="hidden" name="contact_id" value="<?php echo $contact_id; ?>"
										   class="form-control">
									<button type="submit" name="save_contact" value="save_contact"
											class="md-btn md-btn-primary">Save
									</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>

			<h3 class="heading_b uk-margin-bottom">Edit Trade License</h3>
			<div class="uk-grid" data-uk-grid-margin="">
				<div class="uk-width-medium-1-1">
					<!-- Messages -->
					<?php echo $message; ?>
					<!-- Messages -->
					<div class="md-card">
						<div class="md-card-content">
							<form id="form_validation" name="" action="<?php echo PHP_SELF; ?>" method="POST"
								  enctype="multipart/form-data">

								<div class="uk-form-row">
									<label for="contact_trade_upload">Trade License Upload<span
											class="req">*</span></label>

								</div>
								<div class="uk-form-row">
									<input type="file" name="contact_trade_upload"/>
									<input type="hidden" name="prev_trade_file"
										   value="<?php echo $contact_trade_upload; ?>"/>
								</div>
								<div class="uk-form-row">
									<button type="submit" name="save_trade_file" value="save_trade_file"
											class="md-btn md-btn-primary">Save
									</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>

			<h3 class="heading_b uk-margin-bottom">Edit Company Profile</h3>
			<div class="uk-grid" data-uk-grid-margin="">
				<div class="uk-width-medium-1-1">
					<!-- Messages -->
					<?php echo $message; ?>
					<!-- Messages -->
					<div class="md-card">
						<div class="md-card-content">
							<form id="form_validation" name="" action="<?php echo PHP_SELF; ?>" method="POST"
								  enctype="multipart/form-data">

								<div class="uk-form-row">
									<label for="contact_profile_upload">Company Profile Upload<span class="req">*</span></label>

								</div>
								<div class="uk-form-row">
									<input type="file" name="contact_profile_upload"/>
									<input type="hidden" name="prev_profile_file"
										   value="<?php echo $contact_company_profile; ?>"/>
								</div>
								<div class="uk-form-row">
									<button type="submit" name="save_profile_file" value="save_profile_file"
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
	<script type="text/javascript" src="ckeditor/ckeditor.js"></script>
	</body>
	</html>
	<?php
} else {
	header("location: index.php");
}
?>