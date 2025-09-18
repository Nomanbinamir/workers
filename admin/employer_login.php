<?php

require_once("includes/classes/employer.class.login.php");

require_once("includes/classes/employer.class.php");

if(isset($_SESSION['session_emp_id']))
{
	header('location:employer_profile.php');
}
else 
{
$login = new Login();
$message = "";
if(isset($_POST['login_user']))
{
	$login_username = $_POST['login_username'];
	$login_password = base64_encode($_POST['login_password']);
	if($login->check_if_login_employer($login_username, $login_password))
	{
		$message = show_success_msg("Login Successfull. Redirecting...", "employer_profile.php");
	}
	else
	{
		$message = show_error_msg("Error Occured. Please Try Again");
	}
}
$employer = new Employer();
if(isset($_POST['reset_password']))
{
	$login_email_reset = $_POST['login_email_reset'];
	if($employer->check_if_login_employer_forget($login_email_reset))
	{
	$message = show_success_msg("Email send sccessfully Please check");
	}
	else
	{
		$message = show_error_msg("Your email is not correct");
	}
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="initial-scale=1.0,maximum-scale=1.0,user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <link rel="icon" type="image/png" href="assets/img/favicon-16x16.png" sizes="16x16">
    <link rel="icon" type="image/png" href="assets/img/favicon-32x32.png" sizes="32x32">

    <title>Employer Login Page</title>

    <link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500' rel='stylesheet' type='text/css'>

    <!-- uikit -->
    <link rel="stylesheet" href="bower_components/uikit/css/uikit.almost-flat.min.css"/>

    <!-- altair admin login page -->
    <link rel="stylesheet" href="assets/css/login_page.min.css" />

</head>
<body class="login_page">
	    <div class="login_page_wrapper">
        <div class="md-card" id="login_card">
            <div class="md-card-content large-padding" id="login_form">
				<!-- Messages -->
					<?php echo $message; ?>
				<!-- Messages -->
                <div class="login_heading">
                    <img src="assets/img/logo_main.png" />
                </div>
                <form id="form_validation" name="form_login" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                    <div class="uk-form-row">
                        <label for="login_username">Email Address</label>
                        <input class="md-input" type="email" id="login_username" name="login_username" required autofocus />
                    </div>
                    <div class="uk-form-row">
                        <label for="login_username">Password</label>
                        <input class="md-input" type="password" id="login_password" name="login_password" required />
                    </div>
                    <div class="uk-margin-medium-top">
                        <button class="md-btn md-btn-primary md-btn-block md-btn-large" type="submit" name="login_user" value="login">Log In</button>
                    </div>
                </form>
				<div class="uk-margin-top">Not a member? 
            <a href="../employer-registration.php">Join now</a>
            </div>
            </div>
			<div class="md-card-content large-padding" id="login_password_reset" style="display: none">
                <h2 class="heading_a uk-margin-large-bottom">Reset password</h2>
                <form id="form_validation" name="form_login" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                    <div class="uk-form-row">
                        <label for="login_email_reset">Your email address</label>
                        <input class="md-input" type="text" id="login_email_reset" name="login_email_reset" />
                    </div>
                    <div class="uk-margin-medium-top">
                        <input value="Reset password"  type="submit" class="md-btn md-btn-primary md-btn-block" name="reset_password"/>
						</div>
                </form>
            </div>
        </div>
		<div class="uk-margin-top">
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
    <script src="assets/js/pages/forms_validation.min.js"></script>
	<script src="assets/js/altair_admin_common.min.js"></script>
	<script src="assets/js/pages/login_page.min.js"></script>
	
</body>
</html>
<?php
	}
?>