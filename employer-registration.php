<?php
require_once("admin/includes/classes/employer.class.php");
require_once("admin/includes/classes/block.class.php");
require_once("admin/includes/classes/contact.class.php");
$block       = new Block();
$result1     = $block->get_all_block();
$data_social = "";
if ($result1 !== false) {
	foreach ($result1 as $key => $row1) {
		if ($row1['block_name'] == "social icon") {
			$data_social .= $row1['block_detail'];
		}
	}
}
$employer = new Employer();
$message  = "";
if (isset ($_POST['save_emp'])) {
	$emp_name              = $_POST['emp_name'];
	$emp_contact_person    = $_POST['emp_contact_person'];
	$emp_mobile            = $_POST['emp_mobile'];
	$emp_phone             = $_POST['emp_phone'];
	$emp_address           = $_POST['emp_address'];
	$emp_site              = $_POST['emp_website'];
	$emp_email             = strtolower($_POST['emp_email']);
	$emp_password          = base64_encode($_POST['emp_password']);
	$emp_status            = 1;
	$emp_trade_upload_path = "admin/";
	$emp_trade             = $_FILES['emp_trade']['name'];
	$emp_trade_upload      = $_FILES['emp_trade']['tmp_name'];
	$emp_trade_type        = pathinfo($emp_trade, PATHINFO_EXTENSION);
	$emp_pic               = $_FILES['emp_pic']['name'];
	$emp_pic_upload        = $_FILES['emp_pic']['tmp_name'];
	$emp_pic_type          = pathinfo($emp_pic, PATHINFO_EXTENSION);
	$emp_invoice_info      = '';
	if ($emp_trade_type !== "doc" && $emp_trade_type !== "DOC" && $emp_trade_type !== "docx" && $emp_trade_type !== "DOCX" && $emp_trade_type !== "pdf" && $emp_trade_type !== "PDF") {
		$message = show_error_msg("Please upload only doc/docx/pdf");
	} else if ($emp_pic_type !== "jpeg" && $emp_pic_type !== "JPEG" && $emp_pic_type !== "png" && $emp_pic_type !== "PNG" && $emp_pic_type !== "png" && $emp_pic_type !== "jpg" && $emp_pic_type !== "JPG") {
		$message = show_error_msg("Please upload only jpg/jpeg/png/gif");
	} else {
		$contact       = new Contact();
		$contact_email = $contact->get_all_contact();
		$contact_email = $contact_email[0]['contact_email'];
		$result        = $employer->add_new_emp($emp_name, $emp_contact_person, $emp_mobile, $emp_phone, $emp_address, $emp_site, $emp_email, $emp_password, $emp_status, $emp_trade_upload_path, $emp_trade_type, $emp_trade_upload, $emp_pic_type, $emp_pic_upload, $emp_invoice_info, $contact_email);
		if ($result !== true) {
			if ($result == "email_error") {
				$message = show_error_msg("Error Occured. Email already exists. Please enter another email id");
			} else {
				$message = show_error_msg("Error Occured. Please try again.");
			}
		} else {
			$message = show_success_msg("Data Inserted Successfully ", "home.php");
		}
	}
}
$contact     = new Contact();
$result      = $contact->get_all_contact();
$profile_doc = $result[0]['contact_dowload_profile'];
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no"/>
	<title>Employer Registration - ServU Manpower</title>

	<!-- CSS  -->
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
	<link href="css/materialize-orig.css" type="text/css" rel="stylesheet" media="screen,projection"/>
	<link href="css/style.css" type="text/css" rel="stylesheet" media="screen,projection"/>
	<style>
		.parsley-required, .parsley-errors-list {
			color: red;
		}
	</style>
</head>
<body class="inner-page-w">
<div class="navbar-fixed">
	<nav>
		<div class="nav-wrapper">
			<div class="row">
				<div class="col s12 m2">
					<a href="#" data-activates="mobile-demo" class="button-collapse"><i class="material-icons">menu</i></a>

					<a href="home.php" class="brand-logo">
						<img src="img/servu-small.jpg" class="responsive-img">
					</a>
				</div>

				<div class="col s12 m10 offset-m2">
					<ul class="left hide-on-med-and-down topmenu">
						<li><a href="home.php" class="waves-effect waves-royal-blue">Home</a></li>
						<li><a class="dropdown-button waves-effect waves-royal-blue" href="#"
							   data-activates="dropdown1">About Us<i
									class="material-icons right">arrow_drop_down</i></a></li>
						<li><a href="jobs.php" class="waves-effect waves-royal-blue">Jobs</a></li>
						<li><a href="employee-registration.php" class="waves-effect waves-royal-blue">Upload CV</a></li>
						<li><a href="clients.php" class="waves-effect waves-royal-blue">Clients</a></li>
						<li><a href="contact.php" class="waves-effect waves-royal-blue">Contact</a></li>
						<li><a href="contend/<?php echo $profile_doc; ?>" class="waves-effect waves-royal-blue">Download
								Profile</a></li>
						<?php echo $data_social; ?>
					</ul>

					<ul id="dropdown1" class="dropdown-content">
						<li><a class="waves-effect waves-royal-blue" href="about.php">About</a></li>
						<li><a class="waves-effect waves-royal-blue" href="vision.php">Vision</a></li>
						<li><a class="waves-effect waves-royal-blue" href="mission.php">Mission</a></li>
						<li><a class="waves-effect waves-royal-blue" href="promise.php">Promise</a></li>
						<li><a class="waves-effect waves-royal-blue" href="services.php">Services</a></li>
						<li><a class="waves-effect waves-royal-blue" href="leader.php">Leader</a></li>
						<li><a class="waves-effect waves-royal-blue" href="team.php">Team</a></li>
					</ul>

					<ul class="side-nav" id="mobile-demo">
						<li><a class="waves-effect waves-royal-blue" href="index.php">Home</a></li>
						<li><a class="waves-effect waves-royal-blue" href="about.php">About</a></li>
						<li><a class="waves-effect waves-royal-blue" href="jobs.php">Jobs</a></li>
						<li><a class="waves-effect waves-royal-blue" href="employee-registration.php">Upload CV</a></li>
						<li><a class="waves-effect waves-royal-blue" href="vision.php">Vision</a></li>
						<li><a class="waves-effect waves-royal-blue" href="mission.php">Mission</a></li>
						<li><a class="waves-effect waves-royal-blue" href="promise.php">Promise</a></li>
						<li><a class="waves-effect waves-royal-blue" href="services.php">Services</a></li>
						<li><a class="waves-effect waves-royal-blue" href="leader.php">Leader</a></li>
						<li><a class="waves-effect waves-royal-blue" href="team.php">Team</a></li>
						<li><a class="waves-effect waves-royal-blue" href="clients.php">Clients</a></li>
						<li><a class="waves-effect waves-royal-blue" href="contact.php">Contact</a></li>
						<li><a class="waves-effect waves-royal-blue" href="contend/<?php echo $profile_doc; ?>">Download
								Profile</a></li>
						<?php echo $data_social; ?>
					</ul>
				</div>

			</div>

		</div>
	</nav>

</div>

<div class="page-content-w">
	<div class="row">
		<div class="col s12">
			<div class="padding20">
				<h1 class="ftexb">Register as Employer</h1>
			</div>
		</div>
	</div>
	<div style="color: red;"> <?php echo $message; ?></div>
	<div class="row">
		<div class="col s12 m6">
			<div class="row">
				<form id="form_validation" role="form" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>"
					  style="margin-left: -16px;" enctype="multipart/form-data" class="col s12">
					<div class="row">
						<div class="input-field col s12">
							<input id="emp_name" name="emp_name" type="text" class="validate" required>
							<label for="emp_name">Company Name</label>
						</div>
						<div class="input-field col s12">
							<input id="emp_contact_person" name="emp_contact_person" type="text" class="validate" required>
							<label for="emp_contact_person">Contact Person</label>
						</div>

						<div class="input-field col s12">
							<input id="emp_mobile" name="emp_mobile" type="tel" class="validate" required>
							<label for="emp_mobile">Company Mobile Number</label>
						</div>

						<div class="input-field col s12">
							<input id="emp_phone" name="emp_phone" type="tel" class="validate" required>
							<label for="emp_phone">Company Phone Number</label>
						</div>

						<div class="input-field col s12">
							<textarea name="emp_address" id="textarea1" class="materialize-textarea"
									  required></textarea>
							<label for="textarea1">Company Address</label>
						</div>

						<div class="input-field col s12">
							<input name="emp_website" id="emp_website" type="text" class="validate" required>
							<label for="emp_website">http://</label>
						</div>

						<div class="input-field col s12">
							<input id="emp_email" name="emp_email" type="email" class="validate" required>
							<label for="emp_email">Company Email Address</label>
						</div>

						<div class="input-field col s12">
							<input id="emp_password" name="emp_password" type="password" class="validate"
								   placeholder="Min. Six Digits Password (xxxxxx)" required>
							<label for="emp_password">Password</label>
						</div>
						<div class="input-field col s12">
							<div class="file-field input-field">
								<div class="btn">
									<span>Upload Trade License</span>
									<input name="emp_trade" type="file" required>
								</div>
								<div class="file-path-wrapper">
									<input class="file-path validate" type="text">
								</div>
							</div>
						</div>

						<div class="input-field col s12">
							<div class="file-field input-field">
								<div class="btn">
									<span>Upload Company Logo</span>
									<input name="emp_pic" type="file" required>
								</div>
								<div class="file-path-wrapper">
									<input class="file-path validate" type="text">
								</div>
							</div>
						</div>

						<div class="input-field col s12 right-align">
							<button class="btn-large waves-effect waves-royal-blue waves-light"
									type="submit" name="save_emp">Apply &nbsp;
								<i class="material-icons right">send</i>
							</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>

</div>

<!--  Scripts-->
<script src="https://code.jquery.com/jquery-2.1.1.min.js"></script>
<script src="js/materialize.js"></script>
<script src="js/ticker.js"></script>
<script src="js/init.js"></script>
<!-- page specific plugins -->
<script src="admin/bower_components/parsleyjs/dist/parsley.min.js"></script>

<!--  forms_validation functions -->
<script src="admin/assets/js/pages/forms_validation.min.js"></script>
</body>
</html>
