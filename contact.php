<?php
require_once("contend/includes/classes/contact.class.php");
require_once("contend/includes/classes/block.class.php");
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
$contact = new Contact();
$result  = $contact->get_all_contact();
if ($result !== false) {
	foreach ($result as $key => $row) {
		$contact_address      = $row['contact_address'];
		$contact_modile       = $row['contact_tel'];
		$contact_fax          = $row['contact_fax'];
		$contact_telefone     = $row['contact_tollfree'];
		$contact_email        = $row['contact_email'];
		$contact_web          = $row['contact_web'];
		$contact_trade_no     = $row['contact_trade_no'];
		$contact_trade_upload = $row['contact_trade_upload'];
		//$profile_doc          = $row['contact_dowload_profile'];
	}
}
$msg_name    = "";
$msg_email   = "";
$msg_phone   = "";
$msg_content = "";
$message     = "";
$headers     = "";
$subject     = "";
if (isset($_POST['msg_send'])) {
	if ($_POST['g-recaptcha-response'] == "") {
		echo '<script>alert("Please check the recaptcha field.");</script>';
	} else {
		$captcha   = $_POST['g-recaptcha-response'];
		$secretkey = '6Le-kwgUAAAAAB0IJ5skG8BOTMps9qYMudD_qZ6b';
		$response  = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=" . $secretkey . "&response=" . $captcha . "&remoteip=" . $_SERVER['REMOTE_ADDR']);
		if ($response . success == false) {
			echo '<script>alert("Recaptcha not verified. Please try again.");</script>';
		} else {
			$msg_name    = $_POST['msg_name'];
			$msg_email   = strtolower($_POST['msg_email']);
			$msg_phone   = $_POST['msg_phone'];
			$msg_content = $_POST['msg_content'];
			$subject     = "Contact Form Message";
			$to          = "info@workersworlds.com";
			$message     = '<html>
<head>
<meta name="viewport" content="width=device-width">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Email Template</title>
<style>
/* -------------------------------------
    GLOBAL
------------------------------------- */
* {
  font-family: "Helvetica Neue", "Helvetica", Helvetica, Arial, sans-serif;
  font-size: 100%;
  line-height: 1.6em;
  margin: 0;
  padding: 0;
}

img {
  max-width: 600px;
}

body {
  -webkit-font-smoothing: antialiased;
  height: 100%;
  -webkit-text-size-adjust: none;
  width: 100% !important;
}


/* -------------------------------------
    ELEMENTS
------------------------------------- */
a {
  color: #348eda;
}

.btn-primary {
  Margin-bottom: 10px;
  width: auto !important;
}

.btn-primary td {
  background-color: #348eda; 
  border-radius: 25px;
  font-family: "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif; 
  font-size: 14px; 
  text-align: center;
  vertical-align: top; 
}

.btn-primary td a {
  background-color: #348eda;
  border: solid 1px #348eda;
  border-radius: 25px;
  border-width: 10px 20px;
  display: inline-block;
  color: #ffffff;
  cursor: pointer;
  font-weight: bold;
  line-height: 2;
  text-decoration: none;
}

.last {
  margin-bottom: 0;
}

.first {
  margin-top: 0;
}

.padding {
  padding: 10px 0;
}


/* -------------------------------------
    BODY
------------------------------------- */
table.body-wrap {
  padding: 20px;
  width: 100%;
}

table.body-wrap .container {
  border: 1px solid #f0f0f0;
  border-radius:5px;
}


/* -------------------------------------
    FOOTER
------------------------------------- */
table.footer-wrap {
  clear: both !important;
  width: 100%;  
}

.footer-wrap .container p {
  color: #666666;
  font-size: 12px;
  
}

table.footer-wrap a {
  color: #999999;
}


/* -------------------------------------
    TYPOGRAPHY
------------------------------------- */
h1, 
h2, 
h3 {
  color: #111111;
  font-family: "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif;
  font-weight: 200;
  line-height: 1.2em;
  margin: 40px 0 10px;
}

h1 {
  font-size: 36px;
}
h2 {
  font-size: 28px;
}
h3 {
  font-size: 22px;
  color:#348eda;
}

p, 
ul, 
ol {
  font-size: 14px;
  font-weight: normal;
  margin-bottom: 10px;
}

ul li, 
ol li {
  margin-left: 5px;
  list-style-position: inside;
}
strong {
color:#348eda;
}
.dark {
color:#184a89;
}

/* ---------------------------------------------------
    RESPONSIVENESS
------------------------------------------------------ */

/* Set a max-width, and make it display as block so it will automatically stretch to that width, but will also shrink down on a phone or something */
.container {
  clear: both !important;
  display: block !important;
  Margin: 0 auto !important;
  max-width: 600px !important;
}

/* Set the padding on the td rather than the div for Outlook compatibility */
.body-wrap .container {
  padding: 20px;
}

/* This should also be a block element, so that it will fill 100% of the .container */
.content {
  display: block;
  margin: 0 auto;
  max-width: 600px;
}

/* Lets make sure tables in the content area are 100% wide */
.content table {
  width: 100%;
}

</style>
</head>

<body bgcolor="#f6f6f6">

<!-- body -->
<table class="body-wrap" bgcolor="#f6f6f6">
  <tr>
    <td></td>
    <td class="container" bgcolor="#FFFFFF">

      <!-- content -->
      <div class="content">
      <table>
	  <tr>
          <td>
           <img src="http://servuae.com/img/servu-small.jpg" width="150" height="82" style="margin-left: -16px;" />
          </td>
        </tr>
        <tr>
          <td>
          <p>Dear Administrator,<br>
				<p>We have received new Contact Message.</p>
				<p>Details are as follows:
				<br><br><strong>Name:</strong> ' . $msg_name . '
				  <br><strong>Email:</strong> ' . $msg_email . '
				  <br><strong>Phone:</strong> ' . $msg_phone . '
				   <br><strong>Message:</strong> ' . $msg_content . '
				   <br /><br /></p>
            <p>
<strong>Best Regards</strong>,<br /><br />

<span class="dark">ServU Team<br /><br />

P.O Box 90797<br />
Dubai, UAE</span><br />
<a href="http://www.servuae.com">www.servuae.com</a><br /><br />
 
<strong>T</strong> +971 4 269 3835<br />
<strong>F</strong> +971 4 266 5664</p>
          </td>
        </tr>
      </table>
      </div>
      <!-- /content -->
     
    </td>
    <td></td>
  </tr>
</table>
<!-- /body -->

<!-- footer -->
<table class="footer-wrap">
  <tr>
    <td></td>
    <td class="container">
      
      
      
    </td>
    <td></td>
  </tr>
</table>
<!-- /footer -->

</body>
</html>';
			// To send HTML mail, the Content-type header must be set
			$headers = 'MIME-Version: 1.0' . "\r\n";
			$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
// Additional headers
			$headers .= 'From: ' . $msg_email . '' . "\r\n";
// Mail it
			if (mail($to, $subject, $message, $headers)) {
				echo '<script>alert("Message send successfully");
		window.location.assign("home.php")</script>';
			} else {
				echo '<script>alert("Error Occured message sending. Please try again.");</script>';
			}
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no"/>
	<title>Contact Us - Workers search professionals</title>

	<!-- CSS  -->
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
	<link href="css/materialize-orig.css" type="text/css" rel="stylesheet" media="screen,projection"/>
	<link href="css/style.css" type="text/css" rel="stylesheet" media="screen,projection"/>
	<script src='https://www.google.com/recaptcha/api.js'></script>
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
						<li class="active"><a href="contact.php" class="waves-effect waves-royal-blue">Contact</a></li>
						<!--<li><a href="contend/<?php //echo $profile_doc; ?>" class="waves-effect waves-royal-blue"
							   target="_blank">Download Profile</a></li>-->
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
						<li><a class="waves-effect waves-royal-blue active" href="contact.php">Contact</a></li>
						<!--<li><a class="waves-effect waves-royal-blue" href="contend/<?php //echo $profile_doc; ?>"
							   target="_blank">Download Profile</a></li>-->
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
				<h1 class="ftexb">Contact Us</h1>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col s12 m5 marB40">
			<div class="row marB10">
				<div class="col s12 m12">
					<div class="padding0-20">
						<div class="col s2 m2 center-align">
							<h4 class="contact-h4"><i class="fa fa-map-marker fa-2"></i></h4>
						</div>

						<div class="col s10 m8">
							<?php echo $contact_address; ?>
						</div>
					</div>
				</div>
			</div>


			<div class="row marB10">
				<div class="col s12 m12">
					<div class="padding0-20">
						<div class="col s2 m2 center-align">
							<h4 class="contact-h4"><i class="fa fa-phone fa-2"></i></h4>
						</div>

						<div class="col s10 m8">
							<h4 class="contact-h4"><a
									href="tel:<?php echo $contact_telefone; ?>"><?php echo $contact_telefone; ?></a>
							</h4>
						</div>
					</div>
				</div>
			</div>

			<div class="row marB10">
				<div class="col s12 m12">
					<div class="padding0-20">
						<div class="col s2 m2 center-align">
							<h4 class="contact-h4"><i class="fa fa-fax fa-2"></i></h4>
						</div>

						<div class="col s10 m8">
							<h4 class="contact-h4"><a
									href="fax:<?php echo $contact_fax; ?>"><?php echo $contact_fax; ?></a></h4>
						</div>
					</div>
				</div>
			</div>

			<div class="row marB10">
				<div class="col s12 m12">
					<div class="padding0-20">
						<div class="col s2 m2 center-align">
							<h4 class="contact-h4"><i class="fa fa-mobile-phone fa-2"></i></h4>
						</div>

						<div class="col s10 m8">
							<h4 class="contact-h4"><a
									href="tel:<?php echo $contact_modile; ?>"><?php echo $contact_modile; ?></a></h4>
						</div>
					</div>
				</div>
			</div>

			<div class="row marB10">
				<div class="col s12 m12">
					<div class="padding0-20">
						<div class="col s2 m2 center-align">
							<h4 class="contact-h4"><i class="fa fa-envelope fa-2"></i></h4>
						</div>

						<div class="col s10 m8">
							<h4 class="contact-h4"><a
									href="mailto:<?php echo $contact_email; ?>"><?php echo $contact_email; ?></a></h4>
						</div>
					</div>
				</div>
			</div>


			<div class="row marB10">
				<div class="col s12 m12">
					<div class="padding0-20">
						<div class="col s2 m2 center-align">
							<h4 class="contact-h4"><i class="fa fa-globe fa-2"></i></h4>
						</div>

						<div class="col s10 m8">
							<h4 class="contact-h4"><a target="_black"
													  href="<?php echo "http://" . $contact_web; ?>"><?php echo $contact_web; ?></a>
							</h4>
						</div>
					</div>
				</div>
			</div>

			<div class="row marB10">
				<div class="col s12 m12">
					<div class="padding0-20">
						<div class="col s2 m2 center-align">
							<h4 class="contact-h4"><i class="fa fa-clock-o fa-2"></i></h4>
						</div>

						<div class="col s10 m8">
							<h4 class="contact-h4">8:00 – 17:00</h4>
						</div>
					</div>
				</div>
			</div>

			<div class="row marB10">
				<div class="col s12 m12">
					<div class="padding0-20">
						<div class="col s2 m2 center-align">
							<h4 class="contact-h4"><i class="fa fa-calendar fa-2"></i></h4>
						</div>

						<div class="col s10 m8">
							<h4 class="contact-h4">Saturday to Thursday</h4>
						</div>
					</div>
				</div>
			</div>


			<div class="row marB10">
				<div class="col s12 m12">
					<div class="padding0-20">
						<div class="col s2 m2 center-align">
							<h4 class="contact-h4"></h4>
						</div>

						<div class="col s10 m8 center-left">
							<h4 class="contact-h4">Trade License number</h4>
						</div>
					</div>
				</div>


				<div class="col s12 m12">
					<div class="padding0-20">

						<div class="col s2 m2 center-align">
							<h4 class="contact-h4"></h4>
						</div>
						<div class="col s10 m8 center-left">
							<h4 class="contact-h4"><?php echo $contact_trade_no; ?></h4>
						</div>
					</div>
				</div>

				<div class="col s12 m12">
					<div class="padding0-20">
						<div class="col s2 m2 center-align">
							<h4 class="contact-h4"></h4>
						</div>
						<div class="col s10 m8 center-left">
							<!--<h4 class="contact-h4"><a href="<?php //echo 'contend/' . $contact_trade_upload; ?>"
													  style="font-size: 12px;text-decoration:underline;"
													  target="_blank">Download Trade License </a></h4>-->
						</div>
					</div>
				</div>


			</div>


		</div>

		<div class="col s12 m5">
			<div class="row">
				<form id="form_validation" role="form" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>"
					  style="margin-left: -16px;" enctype="multipart/form-data" class="col s12">
					<div class="row">
						<div class="input-field col s12">
							<i class="material-icons prefix">account_circle</i>
							<input id="msg_name" name="msg_name" type="text" class="validate" required>
							<label for="msg_name">Name</label>
						</div>

						<div class="input-field col s12">
							<i class="material-icons prefix">email</i>
							<input id="msg_email" name="msg_email" type="email" class="validate" required>
							<label for="msg_email">Email</label>
						</div>

						<div class="input-field col s12">
							<i class="material-icons prefix">phone</i>
							<input id="msg_phone" name="msg_phone" type="text" class="validate" required>
							<label for="msg_phone">Phone</label>
						</div>

						<div class="input-field col s12">
							<i class="material-icons prefix">message</i>
							<textarea id="textarea1" class="materialize-textarea" name="msg_content"
									  required></textarea>
							<label for="textarea1">Message</label>
						</div>

						<div class="input-field col s12">
							<div class="g-recaptcha" data-sitekey="6Le-kwgUAAAAAJluPlJkxEoTiS2LzDhx4X9Z8ArD"></div>
						</div>

						<div class="input-field col s12 right-align">
							<i class="material-icons prefix">&nbsp;</i>
							<button class="btn-large waves-effect waves-royal-blue waves-light" type="submit"
									name="msg_send">Send Message &nbsp; <i class="material-icons right">send</i>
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
