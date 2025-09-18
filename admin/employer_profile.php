<?php
require_once("includes/classes/employer.class.php");
if ($_SESSION['session_emp_id'] == "") {
	header('location:employer_login.php');
} else {
	$employer = new Employer();
	$message  = "";
	$data     = "";
	$id       = $_SESSION['session_emp_id'];
	$result   = $employer->get_emp_by_id($id);
	if ($result !== false) {
		foreach ($result as $key => $row) {
			?>

			<!doctype html>
			<!--[if lte IE 9]>
			<html class="lte-ie9" lang="en"> <![endif]-->
			<!--[if gt IE 9]><!-->
			<html lang="en"> <!--<![endif]-->
			<head>
				<?php
				$title = "Employer Profile";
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

					<div class="uk-grid" data-uk-grid-margin>
						<div class="uk-width-large-7-10">
							<div class="md-card">
								<div class="user_heading" data-uk-sticky="{ top: 48, media: 960 }">
									<div class="user_heading_content">
										<h2 class="heading_b"><span class="uk-text-truncate"
																	id="user_edit_uname"><?php echo $row['emp_name']; ?></span>
									</div>
									<a href="edit_employer_profile.php" title="Edit Profile"
									   class="md-fab md-fab-small md-fab-success"> <i
											class="material-icons">mode_edit</i></a>
								</div>
								<div class="user_content">
									<ul id="user_edit_tabs" class="uk-tab"
										data-uk-tab="{connect:'#user_edit_tabs_content'}">
										<li class="uk-active"><a href="#">ABOUT</a></li>
									</ul>
									<div class="uk-grid uk-margin-medium-top uk-margin-large-bottom"
										 data-uk-grid-margin>
										<div class="uk-width-large-1-2">

											<ul class="md-list md-list-addon">
												<li>
													<div class="md-list-addon-element">
														<i class="material-icons">face</i>
													</div>
													<div class="md-list-content">
														<span
															class="md-list-heading"><?php echo $row['emp_name']; ?></span>
														<span class="uk-text-small uk-text-muted">Name</span>
													</div>
												</li>
												<li>
													<div class="md-list-addon-element">
														<i class="md-list-addon-icon material-icons">phone</i>
													</div>
													<div class="md-list-content">
														<span
															class="md-list-heading"><?php echo $row['emp_phone']; ?></span>
														<span class="uk-text-small uk-text-muted">Phone Number</span>
													</div>
												</li>
												<li>
													<div class="md-list-addon-element">
														<i class="material-icons">web</i>
													</div>
													<div class="md-list-content">
														<span
															class="md-list-heading"><?php echo $row['emp_site']; ?></span>
														<span class="uk-text-small uk-text-muted">Website</span>
													</div>
												</li>
											</ul>
										</div>
										<div class="uk-width-large-1-2">

											<ul class="md-list md-list-addon">
												<li>
													<div class="md-list-addon-element">
														<i class="md-list-addon-icon material-icons">smartphone</i>
													</div>
													<div class="md-list-content">
														<span
															class="md-list-heading"><?php echo $row['emp_mobile']; ?></span>
														<span class="uk-text-small uk-text-muted">Mobile</span>
													</div>
												</li>
												<li>
													<div class="md-list-addon-element">
														<i class="material-icons">home</i>
													</div>
													<div class="md-list-content">
														<span
															class="md-list-heading"><?php echo $row['emp_address']; ?></span>
														<span class="uk-text-small uk-text-muted">Address</span>
													</div>
												</li>
												<li>
													<div class="md-list-addon-element">
														<i class="material-icons">email</i>
													</div>
													<div class="md-list-content">
														<span
															class="md-list-heading"><?php echo $row['emp_email']; ?></span>
														<span class="uk-text-small uk-text-muted">Email</span>
													</div>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="uk-width-large-3-10">
							<div class="md-card">
								<div class="md-card-content">
									<div class="uk-margin-medium-bottom">
										<h3 class="heading_c uk-margin-bottom">Login Details</h3>
										<ul class="md-list md-list-addon">
											<li>
												<div class="md-list-addon-element">
													<i class="md-list-addon-icon material-icons material-icons uk-text-danger"></i>
												</div>
												<div class="md-list-content">
													<div
														class="md-input-wrapper md-input-wrapper-disabled md-input-filled">
														<input type="password" class="md-input"
															   value="<?php echo base64_decode($row['emp_password']); ?>"
															   disabled=""
															   style="border-bottom: none; margin-bottom: -15px; font-weight: 500; margin-top: -10px; margin-left: -5px;"><a
															href="" class="uk-form-password-toggle"
															data-uk-form-password="">Show</a><span
															class="md-input-bar"></span></div>
													<span class="uk-text-small uk-text-muted">Password</span>
												</div>
											</li>
											<li>
												<div class="md-list-addon-element">
													<i class="md-list-addon-icon material-icons uk-text-warning">person</i>
												</div>
												<div class="md-list-content">
													<span class="md-list-heading">Employer</span>
													<span class="uk-text-small uk-text-muted uk-text-truncate">Login Type</span>
												</div>
											</li>
										</ul>
									</div>
								</div>
							</div>

							<div class="md-card">
								<div class="md-card-content">
									<div class="uk-margin-medium-bottom">
										<h3 class="heading_c uk-margin-bottom">Company Logo</h3>
										<div class="md-input-wrapper md-input-wrapper-disabled md-input-filled"
											 align="center">


											<?php
											if ($row['emp_pic_upload'] != '') {
												?>
												<img src="<?php echo $row['emp_pic_upload']; ?>" height="200px"
													 width="200px"/>
												<?php
											} else {
												?>
												<img src="assets/img/logo_main.png" height="200px" width="200px"/>
											<?php } ?>
										</div>

									</div>

									<div class="uk-margin-bottom">
										<div class="md-input-wrapper md-input-wrapper-disabled md-input-filled"
											 align="center">
											<?php
											if ($row['emp_trade_upload'] != '') {
												?>
												<a class="md-btn md-btn-primary" href="https://docs.google.com/viewer?url=http://<?php echo $_SERVER['HTTP_HOST'] . '/admin/' . $row['emp_trade_upload']; ?>" height="200px" width="200px" target="_blank">View Trade License</a>
												<?php
											} else {
												?>
												Not Available
											<?php } ?>
										</div>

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
	}
}
?>