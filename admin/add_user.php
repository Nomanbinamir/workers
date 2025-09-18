<?php
	require_once("includes/classes/login.class.php");
	if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin") {
		$login   = new Login();
		$message = "";
		if (isset($_POST['save_user'])) {
			$pers_name     = $_POST['pers_name'];
			$username      = $_POST['username'];
			$user_password = base64_encode($_POST['user_password']);
			$admin_email   = strtolower($_POST['admin_email']);
			$user_type     = $_POST['user_type'];
			$result        = $login->add_new_login($pers_name, $username, $user_password, $admin_email, $user_type);
			if ($result == "username_error" || $result == false) {
				if ($result == "username_error") {
					$message = show_error_msg("Error Occured. Username Already Exists.");
				} else {
					$message = show_error_msg("Error Occured. Please Try Again");
				}
			} else {
				$login->add_new_user_role($result, $_POST['role_module'], $_POST['role_add_edit'], $_POST['role_view']);
				$message = show_success_msg("Data Inserted Successfully");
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
				$title = "Add User";
				include_once("head_file.php");
			?>
			<style>
				.uk-grid-marT0 {
					margin-top: 0px !important;
				}
			</style>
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
				<h3 class="heading_b uk-margin-bottom">Add New User</h3>
				<div class="uk-grid" data-uk-grid-margin="">
					<form id="form_validation" class="uk-width-medium-5-5" name=""
						  action="<?php echo PHP_SELF; ?>" method="POST">
						<div class="uk-width-medium-3-5">
							<!-- Messages -->
							<?php echo $message; ?>
							<!-- Messages -->
							<div class="md-card">
								<div class="md-card-content">
									<div class="uk-form-row">
										<label for="pers_name">Person Name<span class="req">*</span></label>
										<input type="text" name="pers_name" required autofocus maxlength="50"
											   class="md-input"/>
									</div>
									<div class="uk-form-row">
										<label for="username">Username<span class="req">*</span></label>
										<input type="text" name="username" required minlength="6" class="md-input"/>
									</div>
									<div class="uk-form-row">
										<label for="user_password">Password<span class="req">*</span></label>
										<input type="text" name="user_password" required class="md-input"/>
									</div>
									<div class="uk-form-row">
										<label for="admin_email"> Email <span class="req">*</span></label>
										<input type="email" name="admin_email" id="admin_email" required
											   class="md-input"/>
									</div>
									<div class="uk-form-row">
										<label for="user_type"> Login Type <span class="req">*</span></label>
										<select name="user_type" class="select_custom" required>
											<option value="">--Select--</option>
											<option value="super_admin">Super Admin</option>
											<option value="admin">Admin</option>
											<option value="bdo">BDO</option>
										</select>
									</div>
								</div>
							</div>
							<div class="md-card">
								<div class="md-card-content">
									<h2 class="heading_a">User Roles</h2>
									<div class="uk-grid">
										<div class="uk-width-medium-2-5">
											<h5>Category</h5>
										</div>
										<div class="uk-width-medium-3-5">
                                    <span class="icheck-inline">
										<input type="hidden" name="role_add_edit[0]" value="no">
                                        <input type="checkbox" name="role_add_edit[0]" id="cat-add-edit"
											   data-md-icheck value="yes"/>
                                        <label for="cat-add-edit" class="inline-label">Add / Edit</label>
                                    </span>
                                    <span class="icheck-inline">
										<input type="hidden" name="role_view[0]" value="no">
                                        <input type="checkbox" name="role_view[0]" id="cat-view"
											   data-md-icheck value="yes"/>
                                        <label for="cat-view" class="inline-label">View</label>
                                    </span>
										</div>
										<input type="hidden" name="role_module[]" value="category">
									</div>
									<div class="uk-grid uk-grid-marT0">
										<div class="uk-width-medium-2-5">
											<h5>Employer</h5>
										</div>
										<div class="uk-width-medium-3-5">
                                    <span class="icheck-inline">
										<input type="hidden" name="role_add_edit[1]" value="no">
                                        <input type="checkbox" name="role_add_edit[1]" id="emp-add-edit"
											   data-md-icheck value="yes"/>
                                        <label for="emp-add-edit" class="inline-label">Add / Edit</label>
                                    </span>
                                    <span class="icheck-inline">
										<input type="hidden" name="role_view[1]" value="no">
                                        <input type="checkbox" name="role_view[1]" id="emp-view"
											   data-md-icheck value="yes"/>
                                        <label for="emp-view" class="inline-label">View</label>
                                    </span>
										</div>
										<input type="hidden" name="role_module[]" value="employer">
									</div>
									<div class="uk-grid uk-grid-marT0">
										<div class="uk-width-medium-2-5">
											<h5>Candidate</h5>
										</div>
										<div class="uk-width-medium-3-5">
                                    <span class="icheck-inline">
										<input type="hidden" name="role_add_edit[2]" value="no">
                                        <input type="checkbox" name="role_add_edit[2]" id="cand-add-edit"
											   data-md-icheck value="yes"/>
                                        <label for="cand-add-edit" class="inline-label">Add / Edit</label>
                                    </span>
                                    <span class="icheck-inline">
										<input type="hidden" name="role_view[2]" value="no">
                                        <input type="checkbox" name="role_view[2]" id="cand-view"
											   data-md-icheck value="yes"/>
                                        <label for="cand-view" class="inline-label">View</label>
                                    </span>
										</div>
										<input type="hidden" name="role_module[]" value="candidate">
									</div>
									<div class="uk-grid uk-grid-marT0">
										<div class="uk-width-medium-2-5">
											<h5>Job</h5>
										</div>
										<div class="uk-width-medium-3-5">
                                    <span class="icheck-inline">
										<input type="hidden" name="role_add_edit[3]" value="no">
                                        <input type="checkbox" name="role_add_edit[3]" id="job-add-edit"
											   data-md-icheck value="yes"/>
                                        <label for="job-add-edit" class="inline-label">Add / Edit</label>
                                    </span>
                                    <span class="icheck-inline">
										<input type="hidden" name="role_view[3]" value="no">
                                        <input type="checkbox" name="role_view[3]" id="job-view"
											   data-md-icheck value="yes"/>
                                        <label for="job-view" class="inline-label">View</label>
                                    </span>
										</div>
										<input type="hidden" name="role_module[]" value="job">
									</div>
									<div class="uk-grid uk-grid-marT0">
										<div class="uk-width-medium-2-5">
											<h5>Job Application</h5>
										</div>
										<div class="uk-width-medium-3-5">
                                    <span class="icheck-inline">
										<input type="hidden" name="role_add_edit[4]" value="no">
                                        <input type="checkbox" name="role_add_edit[4]" id="job-app-add-edit"
											   data-md-icheck value="yes"/>
                                        <label for="job-app-add-edit" class="inline-label">Add / Edit</label>
                                    </span>
                                    <span class="icheck-inline">
										<input type="hidden" name="role_view[4]" value="no">
                                        <input type="checkbox" name="role_view[4]" id="job-app-view"
											   data-md-icheck value="yes" disabled/>
                                        <label for="job-app-view" class="inline-label">View</label>
                                    </span>
										</div>
										<input type="hidden" name="role_module[]" value="job_application">
									</div>
									<div class="uk-grid uk-grid-marT0">
										<div class="uk-width-medium-2-5">
											<h5>Interview Schedule</h5>
										</div>
										<div class="uk-width-medium-3-5">
                                    <span class="icheck-inline">
										<input type="hidden" name="role_add_edit[5]" value="no">
                                        <input type="checkbox" name="role_add_edit[5]" id="inter-add-edit"
											   data-md-icheck value="yes"/>
                                        <label for="inter-add-edit" class="inline-label">Add / Edit</label>
                                    </span>
                                    <span class="icheck-inline">
										<input type="hidden" name="role_view[5]" value="no">
                                        <input type="checkbox" name="role_view[5]" id="inter-view"
											   data-md-icheck value="yes" disabled/>
                                        <label for="inter-view" class="inline-label">View</label>
                                    </span>
										</div>
										<input type="hidden" name="role_module[]" value="interview_schedule">
									</div>
									<div class="uk-grid uk-grid-marT0">
										<div class="uk-width-medium-2-5">
											<h5>Selected Candidate</h5>
										</div>
										<div class="uk-width-medium-3-5">
                                    <span class="icheck-inline">
										<input type="hidden" name="role_add_edit[6]" value="no">
                                        <input type="checkbox" name="role_add_edit[6]" id="sel-cand-add-edit"
											   data-md-icheck value="yes"/>
                                        <label for="sel-cand-add-edit" class="inline-label">Add / Edit</label>
                                    </span>
                                    <span class="icheck-inline">
										<input type="hidden" name="role_view[6]" value="no">
                                        <input type="checkbox" name="role_view[6]" id="sel-cand-view"
											   data-md-icheck value="yes" disabled/>
                                        <label for="sel-cand-view" class="inline-label">View</label>
                                    </span>
										</div>
										<input type="hidden" name="role_module[]" value="selected_candidate">
									</div>
									<div class="uk-grid uk-grid-marT0">
										<div class="uk-width-medium-2-5">
											<h5>Rejected Candidate</h5>
										</div>
										<div class="uk-width-medium-3-5">
                                    <span class="icheck-inline">
										<input type="hidden" name="role_add_edit[7]" value="no">
                                        <input type="checkbox" name="role_add_edit[7]" id="rej-cand-add-edit"
											   data-md-icheck value="yes"/>
                                        <label for="rej-cand-add-edit" class="inline-label">Add / Edit</label>
                                    </span>
                                    <span class="icheck-inline">
										<input type="hidden" name="role_view[7]" value="no">
                                        <input type="checkbox" name="role_view[7]" id="rej-cand-view"
											   data-md-icheck value="yes" disabled/>
                                        <label for="rej-cand-view" class="inline-label">View</label>
                                    </span>
										</div>
										<input type="hidden" name="role_module[]" value="rejected_candidate">
									</div>
									<div class="uk-grid uk-grid-marT0">
										<div class="uk-width-medium-2-5">
											<h5>Payment Invoice</h5>
										</div>
										<div class="uk-width-medium-3-5">
                                    <span class="icheck-inline">
										<input type="hidden" name="role_add_edit[8]" value="no">
                                        <input type="checkbox" name="role_add_edit[8]" id="pay-inv-add-edit"
											   data-md-icheck value="yes"/>
                                        <label for="pay-inv-add-edit" class="inline-label">Add / Edit</label>
                                    </span>
                                    <span class="icheck-inline">
										<input type="hidden" name="role_view[8]" value="no">
                                        <input type="checkbox" name="role_view[8]" id="pay-inv-view"
											   data-md-icheck value="yes"/>
                                        <label for="pay-inv-view" class="inline-label">View</label>
                                    </span>
										</div>
										<input type="hidden" name="role_module[]" value="payment_invoice">
									</div>
									<div class="uk-grid uk-grid-marT0">
										<div class="uk-width-medium-2-5">
											<h5>User</h5>
										</div>
										<div class="uk-width-medium-3-5">
                                    <span class="icheck-inline">
										<input type="hidden" name="role_add_edit[9]" value="no">
                                        <input type="checkbox" name="role_add_edit[9]" id="user-add-edit"
											   data-md-icheck value="yes"/>
                                        <label for="user-add-edit" class="inline-label">Add / Edit</label>
                                    </span>
                                    <span class="icheck-inline">
										<input type="hidden" name="role_view[9]" value="no">
                                        <input type="checkbox" name="role_view[9]" id="user-view"
											   data-md-icheck value="yes"/>
                                        <label for="user-view" class="inline-label">View</label>
                                    </span>
										</div>
										<input type="hidden" name="role_module[]" value="user">
									</div>
									<div class="uk-form-row">
										<button type="submit" name="save_user" value="save_user"
												class="md-btn md-btn-primary">Save
										</button>
									</div>
								</div>
							</div>
						</div>
					</form>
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
	} else {
		header("location: index.php");
	}
?>