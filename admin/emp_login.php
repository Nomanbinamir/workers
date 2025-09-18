<?php
require_once("includes/classes/emp_class_login.php");
require_once("includes/classes/candidate.class.php");
require_once("includes/classes/email.php");
require_once("includes/classes/contact.class.php");
if (isset($_SESSION['session_employee_id'])) {
	header('location:emp_profile.php');
} else {
	$error_msg      = "";
	$login_redirect = "";
	if (isset($_SESSION['redirect_url'])) {
		$error_msg = '<div class="uk-alert uk-alert-danger" data-uk-alert="">
				Please Login To Continue Apply For This Job Or Apply Directly <a class="uk-align-right" style="color: white;" href="?login_only=true">Click Here For Login Only</a>
			</div>';
	}
	$login   = new Login();
	$message = "";
	if (isset($_POST['login_user'])) {
		$login_username = $_POST['login_username'];
		$login_password = base64_encode($_POST['login_password']);
		if ($login->check_if_login_employee($login_username, $login_password)) {
			$redirect_url = 'emp_profile.php';
			if (isset($_SESSION['redirect_url'])) {
				$redirect_url = $_SESSION['redirect_url'];
				unset($_SESSION['redirect_url']);
				unset($_SESSION['job_applied']);
			}
			$error_msg = "";
			$message   = show_success_msg("Login Successfull. Redirecting...", $redirect_url);
		} else {
			$message = show_error_msg("Error Occured. Please Try Again");
		}
	}
	if (isset($_GET['login_only']) && $_GET['login_only'] == 'true') {
		unset($_SESSION['redirect_url']);
		unset($_SESSION['job_applied']);
		$url = strtok("http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]", '?');
		header("Location: " . $url);
	}
	$candidate = new Candidate();
	if (isset($_POST['reset_password'])) {
		$login_email_reset = $_POST['login_email_reset'];
		if ($candidate->check_if_login_candidate_forget($login_email_reset)) {
			$message = show_success_msg("Email send sccessfully Please check");
		} else {
			$message = show_error_msg("Your email is not correct");
		}
	}
	if (isset($_POST['direct_apply'])) {
		$app_fullname       = $_POST['app_fullname'];
		$app_job_position   = $_POST['app_job_position'];
		$app_cv_upload      = $_FILES['app_cv_upload']['name'];
		$app_cv_upload_file = $_FILES['app_cv_upload']['tmp_name'];
		$app_cv_file_type   = pathinfo($app_cv_upload, PATHINFO_EXTENSION);
		$allowed_types      = array('doc', 'docx', 'pdf');
		if (in_array($app_cv_file_type, $allowed_types)) {
			$send_email = new Email();
			$contact    = new Contact();
			$contact    = $contact->get_all_contact();
			$message    = '<p>Dear Administrator,<br>
				<p>We have received new CV.</p>
				<p>Details are as follows:</p>
				<table border="1">
				<tr>
				<td>Name:</td><td>' . $app_fullname . '</td>
				</tr>
				<tr>
				<td>Position Applied:</td><td>' . $app_job_position . '</td>
				</tr>
				</table>
				<p>Check the attached file for CV.</p>';
			if ($send_email->apply_direct_job($app_cv_upload, $app_cv_upload_file, $message, trim(strtolower($contact[0]['contact_email'])))) {
				$error_msg = "";
				$message   = show_success_msg("You have Successfully Applied For This Job.", '../home.php');
				unset($_SESSION['redirect_url']);
				unset($_SESSION['job_applied']);
			} else {
				$message = show_error_msg("Error Occured While Applying. Please Try Again.");
			}
		} else {
			$message = show_error_msg("Upload doc/docx/pdf Only");
		}
	}
	?>
	<!doctype html>
	<!--[if lte IE 9]>
	<html class="lte-ie9" lang="en"> <![endif]-->
	<!--[if gt IE 9]><!-->
	<html lang="en"> <!--<![endif]-->
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="initial-scale=1.0,maximum-scale=1.0,user-scalable=no">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">

		<link rel="icon" type="image/png" href="assets/img/favicon-16x16.png" sizes="16x16">
		<link rel="icon" type="image/png" href="assets/img/favicon-32x32.png" sizes="32x32">

		<title>Applicant Login Page</title>

		<link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500' rel='stylesheet' type='text/css'>

		<!-- uikit -->
		<link rel="stylesheet" href="bower_components/uikit/css/uikit.almost-flat.min.css"/>

		<!-- altair admin login page -->
		<link rel="stylesheet" href="assets/css/login_page.min.css"/>

	</head>
	<body class="login_page">

	<div class="login_page_wrapper" style="<?php if (isset($_SESSION['redirect_url'])) echo "width: 80%;"; ?>">
		<!-- Messages -->
		<?php echo $message; ?>
		<!-- Messages -->
		<!-- Messages -->
		<?php //echo $error_msg; ?>
		<!-- Messages -->
		<div class="md-card">

			<div class="md-card-content large-padding">
				<div class="login_heading">
					<img src="assets/img/logo_main.png"/>
				</div>

				<div class="uk-grid" data-uk-grid-margin>
					<div class="uk-width-medium-1-2"
						 style="<?php if (isset($_SESSION['redirect_url'])) echo 'display: block; margin-bottom: 20px;'; else echo 'display: none;'; ?>">
						<h3 class="heading_a uk-margin-bottom" style="text-align: center;color: #2196f3;font-weight: 600;">Apply Only</h3>
						<form id="form_direct_apply" name="form_direct_apply"
							  action="<?php echo $_SERVER['PHP_SELF']; ?>"
							  method="POST" enctype="multipart/form-data">
							<div class="uk-form-row">
								<label>Full Name*</label>
								<input type="text" class="md-input" name="app_fullname" required/>
							</div>
							<div class="uk-form-row">
								<label>Job Position*</label>
								<input type="text" class="md-input"
									   value="<?php if (isset($_SESSION['job_applied'])) echo $_SESSION['job_applied']; ?>"
									   name="app_job_position" required
									   readonly/>
							</div>
							<div class="uk-form-row">
								<p>Upload CV* <i>(doc/docx/pdf only)</i></p>
								<div class="uk-form-file md-btn md-btn-primary">
									Select
									<input id="cv_upload" name="app_cv_upload" type="file" required>
								</div>
								<span id="uploaded_file">No file chosen</span>
								<div class="uk-margin-bottom"></div>
							</div>
							<div class="uk-margin-top">
								<button class="md-btn md-btn-primary md-btn-block md-btn-large" type="submit"
										name="direct_apply"
										value="direct_apply">Apply
								</button>
							</div>
						</form>
					</div>
					<div
						class="uk-width-medium-<?php if (isset($_SESSION['redirect_url'])) echo '1-2'; else echo '2-2'; ?>"
						id="login_card">
						<div id="login_form">
							<?php if (isset($_SESSION['redirect_url'])) echo '<h3 class="heading_a uk-margin-bottom" style="text-align: center;color: #2196f3;font-weight: 600;">Login & Apply</h3>'; ?>
							<form id="form_validation" name="form_login" action="<?php echo $_SERVER['PHP_SELF']; ?>"
								  method="POST">
								<div class="uk-form-row">
									<label for="login_username">Email Address</label>
									<input class="md-input" type="email" id="login_username" name="login_username"
										   required
										   autofocus/>
								</div>
								<div class="uk-form-row">
									<label for="login_username">Password</label>
									<input class="md-input" type="password" id="login_password" name="login_password"
										   required/>
								</div>
								<div class="uk-margin-medium-top" style="<?php if (isset($_SESSION['redirect_url'])) echo 'margin-top: 128px !important'; ?>">
									<button class="md-btn md-btn-primary md-btn-block md-btn-large" type="submit"
											name="login_user"
											value="login">Log In
									</button>
								</div>
							</form>
							<div class="uk-margin-top uk-align-left">Not a member?
								<a href="../employee-registration.php">Join now</a>
							</div>
							<?php if (isset($_SESSION['redirect_url'])) { ?>
								<div class="uk-margin-top uk-align-right">Login only?
									<a href="?login_only=true">Click here</a>
								</div>
							<?php } ?>
						</div>
						<div id="login_password_reset" style="display: none">
							<h2 class="heading_a uk-margin-bottom">Reset password</h2>
							<form id="form_reset_password" name="form_login"
								  action="<?php echo $_SERVER['PHP_SELF']; ?>"
								  method="POST">
								<div class="uk-form-row">
									<label for="login_email_reset">Your email address</label>
									<input class="md-input" type="email" id="login_email_reset"
										   name="login_email_reset" required/>
								</div>
								<div class="uk-margin-medium-top">
									<input value="Reset password" type="submit"
										   class="md-btn md-btn-primary md-btn-block"
										   name="reset_password"/>
								</div>
							</form>
						</div>
					</div>

				</div>
			</div>

		</div>
		<div class="uk-margin-top uk-align-right">
			<a href="#" id="login_password_reset_show">reset your password</a>
		</div>
	</div>


	<!-- common functions -->
	<script src="assets/js/common.min.js"></script>
	<!-- altair core functions -->
	<script src="assets/js/altair_admin_common.min.js"></script>

	<!-- parsley (validation) -->
	<script>
		// load parsley config (altair_admin_common.js)
		altair_forms.parsley_validation_config();
	</script>
	<script src="bower_components/parsleyjs/dist/parsley.min.js"></script>
	<!--  forms_validation functions -->
	<script src="assets/js/pages/forms_validation_emp_login.min.js"></script>
	<script src="assets/js/altair_admin_common.min.js"></script>
	<script src="assets/js/pages/login_page.min.js"></script>
	<script>
		$('#cv_upload').change(function (e) {
			if ($(this).val() != '') {
				var fileName = e.target.files[0].name;
				$('#uploaded_file').html(fileName);
			}
			else
				$('#uploaded_file').html('No file chosen');
		});
	</script>
	</body>
	</html>
	<?php
}
?>