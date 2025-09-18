<?php
require_once("contend/includes/classes/advise.class.php");
require_once("contend/includes/classes/block.class.php");
require_once("contend/includes/classes/contact.class.php");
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
$advise  = new Advise();
$message = "";
if (isset($_POST['save_advise'])) {
	$advise_author_name = $_POST['advise_author_name'];
	$advise_email       = strtolower($_POST['advise_email']);
	$advise_topic       = $_POST['advise_topic'];
	$advise_content     = $_POST['advise_content'];
	$result             = $advise->add_new_advise($advise_author_name, $advise_email, $advise_topic, $advise_content);
	if ($result !== true) {
		echo '<script>alert("Error Occured Advise not save. Please try again.");</script>';
	} else {
		echo '<script>alert("Advise add successfully");
		window.location.assign("home.php")</script>';
	}
}
$contact     = new Contact();
$result      = $contact->get_all_contact();
$profile_doc = $result[0]['contact_dowload_profile'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no"/>
	<title>Post Advise - ServU Manpower</title>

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
						<li><a href="contend/<?php echo $profile_doc; ?>" class="waves-effect waves-royal-blue"
							   target="_blank">Download Profile</a></li>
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
						<li><a class="waves-effect waves-royal-blue" href="contend/<?php echo $profile_doc; ?>"
							   target="_blank">Download Profile</a></li>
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
				<h1 class="ftexb">Post Advise</h1>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col s12 m6">
			<div class="row">
				<form id="form_validation" role="form" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>"
					  style="margin-left: -16px;" enctype="multipart/form-data" class="col s12">
					<div class="row">
						<div class="input-field col s12">
							<input name="advise_author_name" id="advise_author_name" type="text" class="validate"
								   required>
							<label for="advise_author_name"> Name</label>
						</div>

						<div class="input-field col s12">
							<input name="advise_email" id="advise_email" type="text" class="validate" required>
							<label for="advise_email">Email Address</label>
						</div>

						<div class="input-field col s12">
							<input name="advise_topic" id="advise_topic" type="text" class="validate" required>
							<label for="advise_topic">Advise Topic</label>
						</div>

						<div class="input-field col s12">
							<textarea name="advise_content" id="textarea1" class="materialize-textarea"
									  required></textarea>
							<label for="textarea1">Content</label>
						</div>


						<div class="input-field col s12 right-align">
							<button class="btn-large waves-effect waves-royal-blue waves-light" type="submit"
									name="save_advise">Submit &nbsp; <i class="material-icons right">send</i>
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
