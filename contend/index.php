<?php
require_once("includes/classes/login.class.php");
if(isset($_SESSION['contant_id']))
{
	header("location:dashboard.php");
}
else
{
	$login = new Login();
	$message = "";
	if(isset($_POST['login_user']))
	{
		$login_username = $_POST['login_username'];
		$login_password =$_POST['login_password'];
		$result = $login->check_if_login_user($login_username, $login_password);
		if($result !== false)
		{
			foreach($result as $key => $row){
				session_regenerate_id(TRUE);
				$_SESSION['contant_id'] = $row['login_id'];
			}
			$message = show_success_msg("Login Successfull. Redirecting...", "index.php");
		}
		else
		{
			$message = show_error_msg("Error Occured. Please Try Again");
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

    <title>Contend Login Page</title>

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
                        <label for="login_username">Username</label>
                        <input class="md-input" type="text" id="login_username" name="login_username" required autofocus />
                    </div>
                    <div class="uk-form-row">
                        <label for="login_username">Password</label>
                        <input class="md-input" type="password" id="login_password" name="login_password" required />
                    </div>
                    <div class="uk-margin-medium-top">
                        <button class="md-btn md-btn-primary md-btn-block md-btn-large" type="submit" name="login_user" value="login">Log In</button>
                    </div>
                </form>
            </div>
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
	
</body>
</html>
<?php
}
?>