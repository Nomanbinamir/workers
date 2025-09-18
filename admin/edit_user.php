<?php
	require_once("includes/classes/login.class.php");
	if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin") {
		$login       = new Login();
		$message     = "";
		$user_id     = "";
		$person_name = "";
		$user_name   = "";
		$password    = "";
		$admin_email = "";
		$user_type   = "";
		$role        = array();
		$id          = (isset($_GET['user_id']) ? $_GET['user_id'] : "");
		if ($id !== "") {
			$result = $login->get_user_by_id($id);
			if ($result !== false) {
				foreach ($result as $key => $row) {
					$user_id     = $row['id'];
					$person_name = $row['person_name'];
					$user_name   = $row['user_name'];
					$password    = htmlentities(base64_decode($row['password']));
					$admin_email = strtolower($row['admin_email']);
					$user_type   = $row['admin_type'];
				}
				$result_roles = $login->get_user_roles_by_id($id);
				foreach ($result_roles as $key => $roles) {
					$role[$roles['module_name']]['module_add_edit'] = $roles['module_add_edit'];
					$role[$roles['module_name']]['module_view']     = $roles['module_view'];
				}
			}
		}
		if (isset($_POST['save_user'])) {
			$user_id       = $_POST['user_id'];
			$person_name   = $_POST['person_name'];
			$username      = $_POST['username'];
			$user_password = base64_encode($_POST['user_password']);
			$admin_email   = strtolower($_POST['admin_email']);
			$user_type     = $_POST['user_type'];
			if ($login->update_user($user_id, $person_name, $username, $user_password, $admin_email, $user_type)) {
				if ($login->delete_user_role($user_id)) {
					$login->add_new_user_role($user_id, $_POST['role_module'], $_POST['role_add_edit'], $_POST['role_view']);
				}
				$message = show_success_msg("Data Updated Successfully", "view_user.php");
			} else {
				$message = show_error_msg("Error Occured. Please Try Again");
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
				$title = "Edit User";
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
				<h3 class="heading_b uk-margin-bottom">Edit User Details</h3>
				<div class="uk-grid" data-uk-grid-margin>
					<form id="form_validation" class="uk-width-medium-5-5" name=""
						  action="<?php echo PHP_SELF; ?>" method="POST">
						<div class="uk-width-medium-3-5">
							<!-- Messages -->
							<?php echo $message; ?>
							<!-- Messages -->
							<div class="md-card">
								<div class="md-card-content">

									<div class="uk-form-row">
										<label for="person_name">Person Name<span class="req">*</span></label>
										<input type="text" name="person_name" required maxlength="50"
											   value="<?php echo $person_name; ?>" class="md-input"/>
									</div>
									<div class="uk-form-row">
										<label for="username">Username<span class="req">*</span></label>
										<input type="text" name="username" required minlength="6"
											   value="<?php echo $user_name; ?>" class="md-input"/>
									</div>
									<div class="uk-form-row">
										<label for="user_password">Password<span class="req">*</span></label>
										<input type="text" name="user_password" required
											   value="<?php echo $password; ?>" class="md-input"/>
									</div>
									<div class="uk-form-row">
										<label for="admin_email"> Email <span class="req">*</span></label>
										<input type="email" value="<?php echo $admin_email; ?>" name="admin_email"
											   id="admin_email" required class="md-input"/>
									</div>
									<div class="uk-form-row">
										<label for="user_type"> Login Type <span class="req">*</span></label>
										<select name="user_type" class="select_custom" required>
											<option value="">--Select--</option>
											<option
												value="super_admin" <?php echo(($user_type == "super_admin") ? "selected" : ""); ?>>
												Super Admin
											</option>
											<option
												value="admin" <?php echo(($user_type == "admin") ? "selected" : ""); ?>>
												Admin
											</option>
											<option value="bdo" <?php echo(($user_type == "bdo") ? "selected" : ""); ?>>
												BDO
											</option>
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
											   data-md-icheck
											   value="yes" <?php echo ($role['category']['module_add_edit'] == 'yes') ? 'checked' : ''; ?> />
                                        <label for="cat-add-edit" class="inline-label">Add / Edit</label>
                                    </span>
                                    <span class="icheck-inline">
										<input type="hidden" name="role_view[0]" value="no">
                                        <input type="checkbox" name="role_view[0]" id="cat-view"
											   data-md-icheck
											   value="yes" <?php echo ($role['category']['module_view'] == 'yes') ? 'checked' : ''; ?> />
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
											   data-md-icheck
											   value="yes" <?php echo ($role['employer']['module_add_edit'] == 'yes') ? 'checked' : ''; ?> />
                                        <label for="emp-add-edit" class="inline-label">Add / Edit</label>
                                    </span>
                                    <span class="icheck-inline">
										<input type="hidden" name="role_view[1]" value="no">
                                        <input type="checkbox" name="role_view[1]" id="emp-view"
											   data-md-icheck
											   value="yes" <?php echo ($role['employer']['module_view'] == 'yes') ? 'checked' : ''; ?> />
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
											   data-md-icheck
											   value="yes" <?php echo ($role['candidate']['module_add_edit'] == 'yes') ? 'checked' : ''; ?> />
                                        <label for="cand-add-edit" class="inline-label">Add / Edit</label>
                                    </span>
                                    <span class="icheck-inline">
										<input type="hidden" name="role_view[2]" value="no">
                                        <input type="checkbox" name="role_view[2]" id="cand-view"
											   data-md-icheck
											   value="yes" <?php echo ($role['candidate']['module_view'] == 'yes') ? 'checked' : ''; ?> />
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
											   data-md-icheck
											   value="yes" <?php echo ($role['job']['module_add_edit'] == 'yes') ? 'checked' : ''; ?> />
                                        <label for="job-add-edit" class="inline-label">Add / Edit</label>
                                    </span>
                                    <span class="icheck-inline">
										<input type="hidden" name="role_view[3]" value="no">
                                        <input type="checkbox" name="role_view[3]" id="job-view"
											   data-md-icheck
											   value="yes" <?php echo ($role['job']['module_view'] == 'yes') ? 'checked' : ''; ?> />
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
											   data-md-icheck
											   value="yes" <?php echo ($role['job_application']['module_add_edit'] == 'yes') ? 'checked' : ''; ?> />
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
											   data-md-icheck
											   value="yes" <?php echo ($role['interview_schedule']['module_add_edit'] == 'yes') ? 'checked' : ''; ?> />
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
											   data-md-icheck
											   value="yes" <?php echo ($role['selected_candidate']['module_add_edit'] == 'yes') ? 'checked' : ''; ?> />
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
											   data-md-icheck
											   value="yes" <?php echo ($role['rejected_candidate']['module_add_edit'] == 'yes') ? 'checked' : ''; ?> />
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
											   data-md-icheck
											   value="yes" <?php echo ($role['payment_invoice']['module_add_edit'] == 'yes') ? 'checked' : ''; ?> />
                                        <label for="pay-inv-add-edit" class="inline-label">Add / Edit</label>
                                    </span>
                                    <span class="icheck-inline">
										<input type="hidden" name="role_view[8]" value="no">
                                        <input type="checkbox" name="role_view[8]" id="pay-inv-view"
											   data-md-icheck
											   value="yes" <?php echo ($role['payment_invoice']['module_view'] == 'yes') ? 'checked' : ''; ?> />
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
											   data-md-icheck
											   value="yes" <?php echo ($role['user']['module_add_edit'] == 'yes') ? 'checked' : ''; ?> />
                                        <label for="user-add-edit" class="inline-label">Add / Edit</label>
                                    </span>
                                    <span class="icheck-inline">
										<input type="hidden" name="role_view[9]" value="no">
                                        <input type="checkbox" name="role_view[9]" id="user-view"
											   data-md-icheck
											   value="yes" <?php echo ($role['user']['module_view'] == 'yes') ? 'checked' : ''; ?> />
                                        <label for="user-view" class="inline-label">View</label>
                                    </span>
										</div>
										<input type="hidden" name="role_module[]" value="user">
									</div>
									<div class="uk-form-row">
										<input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
										<button type="submit" name="save_user" value="save_user"
												class="md-btn md-btn-primary">Save
										</button>
									</div>
								</div>
							</div>
						</div>
					</form>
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

		</body>
		</html>
		<?php
	} else {
		header("location: index.php");
	}
?>