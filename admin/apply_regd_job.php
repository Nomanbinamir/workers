<?php
include_once("includes/classes/job.class.php");
require_once("includes/classes/regd_applicant.class.php");
if (!isset($_SESSION['session_employee_id'])) {
	$_SESSION['redirect_url'] = basename($_SERVER['REQUEST_URI']);
	$job_id                   = (isset($_GET['job_id']) ? base64_decode($_GET['job_id']) : "");
	if ($job_id !== "") {
		$job    = new Job();
		$result = $job->get_job_by_id_for_view($job_id);
		$_SESSION['job_applied'] =  $result[0]['job_title'];
	}
	header('location:emp_login.php');
} else {
	$data    = "";
	$message = "";
	$id      = $_SESSION['session_employee_id'];
	$job_id  = (isset($_GET['job_id']) ? base64_decode($_GET['job_id']) : "");
	if ($job_id !== "") {
		$job    = new Job();
		$result = $job->get_job_by_id_for_view($job_id);
		foreach ($result as $key => $row) {
			$data .= '<tr>
					<td colspan="4" style="font-size: 16px; font-weight: bold; text-align:center; background-color: #1976d2; color: #fff;"><strong>Job Details</strong></td>
				</tr>
				<tr>
					<td><strong>Title</strong></td>
					<td>' . $row['job_title'] . '</td>
					<td><strong>Designation</strong></td>
					<td>' . $row['job_desig'] . '</td>
				</tr>
				<tr>
					<td><strong>Total Positions</strong></td>
					<td>' . $row['job_tot_pos'] . '</td>
					<td><strong>Location</strong></td>
					<td>' . $row['job_location'] . '</td>
				</tr>
				<tr>
					<td><strong>Experience</strong></td>
					<td>' . $row['job_exp_req'] . '</td>
					<td><strong>Timing</strong></td>
					<td>' . $row['job_timing'] . '</td>
				</tr>
				<tr>
					<td><strong>Salary</strong></td>
					<td>' . $row['job_salary'] . '</td>
					<td><strong>Details</strong></td>
					<td>' . $row['job_details'] . '</td>
				</tr>';
			if ($row['job_emp_detail']) {
				$data .= '<tr>
					<td colspan="4" style="font-size: 16px; font-weight: bold; text-align:center; background-color: #1976d2; color: #fff;"><strong>Employer Details</strong></td>
				</tr>
				<tr>
					<td><strong>Name</strong></td>
					<td>' . $row['emp_name'] . '</td>
					<td><strong>Mobile</strong></td>
					<td>' . $row['emp_mobile'] . '</td>
				</tr>
				<tr>
					<td><strong>Telephone#</strong></td>
					<td>' . $row['emp_phone'] . '</td>
					<td><strong>Email</strong></td>
					<td>' . $row['emp_email'] . '</td>
				</tr>
				<tr>
					<td><strong>website</strong></td>
					<td>' . $row['emp_site'] . '</td>
					<td><strong>Address</strong></td>
					<td>' . $row['emp_address'] . '</td>
				</tr>';
			}
			$data .= '<tr>
					<td colspan="4">&nbsp;</td>
				</tr>
				<tr>
					<td colspan="4" align="center">
					<input type="hidden" name="job_id" value="' . htmlentities(base64_encode($job_id)) . '">
					<input type="hidden" name="cand_id" value="' . htmlentities(base64_encode($id)) . '">
					<button type="submit" name="add_cand" class="md-btn md-btn-primary">Click Here To Apply</button>
					</td>
				</tr>';
		}
	}
	$regd_applicant = new RegisteredApplicant();
	if (isset($_POST['add_cand'])) {
		$job_id  = base64_decode($_POST['job_id']);
		$cand_id = base64_decode($_POST['cand_id']);
		$result  = $regd_applicant->add_new_regd_applicant($job_id, $cand_id);
		if ($result !== true) {
			if ($result == "error_applied") {
				$message = '<div class="uk-alert uk-alert-danger" data-uk-alert="">You Have Already Applied For This Job. Please Check Your Account For Further Process</div>';
				$data .= '<tr>
						<td colspan="2" align="right">
						<a href="../home.php" class="md-btn md-btn-primary">Goto Jobs Page</a>
						</td>
						<td colspan="2" align="left">
						<a href="emp_profile.php" class="md-btn md-btn-primary">Goto Dashboard</a>
						</td>
					</tr>';
			} else {
				$message = show_error_msg("Error Occured. Please Try Again", PHP_SELF . "?job_id=" . $_POST['job_id']);
			}
		} else {
			$message = '<div class="uk-alert uk-alert-success" data-uk-alert="">Job Applied Successfully. Keep Checking Your Account For Further Application Details.</div>';
			$data .= '<tr>
						<td colspan="2" align="right">
						<a href="../home.php" class="md-btn md-btn-primary">Goto Jobs Page</a>
						</td>
						<td colspan="2" align="left">
						<a href="emp_profile.php" class="md-btn md-btn-primary">Goto Dashboard</a>
						</td>
					</tr>';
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
		$title = "Job Applied Details";
		include_once("head_file.php");
		?>
		<style>
			.sidebar_main_open #header_main, .sidebar_main_open #page_content, .sidebar_main_open #top_bar {
				margin-left: 0px !important;
			}

			.uk-overflow-container {
				padding-left: 16px;
			}
		</style>
	</head>
	<body class="sidebar_main_open">
	<!-- main header -->
	<header id="header_main">
		<div class="header_main_content">
			<nav class="uk-navbar">
				<!-- secondary sidebar switch -->
				<a href="#" id="sidebar_secondary_toggle" class="sSwitch sSwitch_right sidebar_secondary_check">
					<span class="sSwitchIcon"></span>
				</a>
				<div class="uk-navbar-flip">
					<ul class="uk-navbar-nav user_actions">
						<li data-uk-dropdown="{mode:'click'}">
							<a href="#" class="user_action_image"><img class="md-user-image"
																	   src="assets/img/logo_main1.png" alt=""/></a>
							<div class="uk-dropdown uk-dropdown-small uk-dropdown-flip">
								<ul class="uk-nav js-uk-prevent">
									<li><a href="emp_profile.php">Profile</a></li>
									<li><a href="emp_logout.php">Logout</a></li>
								</ul>
							</div>
						</li>
					</ul>
				</div>
			</nav>
		</div>
		<div class="header_main_search_form">
			<i class="md-icon header_main_search_close material-icons">&#xE5CD;</i>
			<form class="uk-form">
				<input type="text" class="header_main_search_input"/>
				<button class="header_main_search_btn uk-button-link"><i class="md-icon material-icons">&#xE8B6;</i>
				</button>
			</form>
		</div>
	</header><!-- main header end -->
	<!-- main header end -->

	<div id="page_content">
		<div id="page_content_inner">
			<h3 class="heading_b uk-margin-bottom">Apply For Job</h3>
			<div class="uk-grid" data-uk-grid-margin="">
				<div class="uk-width-medium-1-1">
					<div class="md-card uk-margin-medium-bottom">
						<div class="md-card-content">
							<!-- Message -->
							<?php echo $message; ?>
							<!-- Message -->
							<div class="uk-overflow-container">
								<form class="form-horizontal" role="form" method="post"
									  action="<?php echo $_SERVER['PHP_SELF']; ?>" style="margin-left: -16px;"
									  enctype="multipart/form-data">
									<table class="uk-table uk-table-hover">
										<tbody>
										<?php echo $data; ?>
										</tbody>
									</table>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<?php include_once("footer_script.php"); ?>
	</body>
	</html>
	<?php
}
?>