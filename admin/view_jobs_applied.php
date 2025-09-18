<?php
	require_once("includes/classes/regd_applicant.class.php");
	
	if ($_SESSION['session_employee_id'] == "") {
		header('location:emp_login.php');
	} else {
		$regd_applicant = new RegisteredApplicant();
		$message        = "";
		$data           = "";
		$id             = $_SESSION['session_employee_id'];
		$result         = $regd_applicant->get_registered_applicants_by_canditate_id($id);
		if ($result !== false) {
			$count = 1;
			foreach ($result as $key => $row) {
				$data .= '<tr>
		<td>' . $count . '</td>
		<td><a href="view_job_details.php?job_id=' . htmlentities(base64_encode($row['app_job_id'])) . '"><strong>View Detail</strong></td>
		<td>' . $row['job_title'] . '</td>
		<!-- <td>' . $row['emp_name'] . '</td> -->
		<td>' . date("d-m-Y h:i A", strtotime($row['reg_app_add_datetime'])) . '</td>
		</tr>';
				$count++;
			}
		}
		if (isset($_GET['del_id'])) {
			$job_id = $_GET['del_id'];
			$status = $_GET['status'];
			$reason = $_GET['reason'];
			if ($regd_applicant->set_applicant_status($job_id, $status, $reason)) {
				$message = show_success_msg("Data Deleted Successfully", PHP_SELF);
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
				$title = "Jobs Applied";
				include_once("head_file.php");
			?>
		</head>
		<body class="sidebar_main_open">
		<!-- main header -->
		<?php require_once("includes/emp_header.php"); ?>
		<!-- main header end -->

		<!-- main sidebar -->
		<?php require_once("includes/emp_sidebar.php"); ?>
		<!-- main sidebar end -->

		<div id="page_content">
			<div id="page_content_inner">

				<div class="md-card">
					<div class="md-card-content">
						<h3 class="heading_b uk-margin-bottom">View Applied Jobs Detail</h3>
						<!-- Messages -->
						<?php echo $message; ?>
						<!-- Messages -->
						<div class="uk-grid" data-uk-grid-margin>
							<div class="uk-width-1-1">
								<div class="md-card uk-margin-medium-bottom">
									<div class="md-card-content">
										<table id="dt_default" class="uk-table" cellspacing="0" width="100%">
											<thead>
											<tr>
												<th>#</th>
												<th>Action</th>
												<th>Job Title</th>
												<!--<th>Employer Name</th>-->
												<th>Applied Date / Time</th>
											</tr>
											</thead>
											<tbody>
											<?php echo $data; ?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

			</div>
		</div>

		<?php include_once("footer_script.php"); ?>

		<!-- page specific plugins -->
		<!-- datatables -->
		<script src="bower_components/datatables/media/js/jquery.dataTables.min.js"></script>
		<!-- datatables custom integration -->
		<script src="assets/js/custom/datatables_uikit.min.js"></script>
		<!--  datatables functions -->
		<script src="assets/js/pages/plugins_datatables.min.js"></script>
		<script>
			function delete_val(id) {
				var answer = confirm("Do you want to continue!");
				if (answer) {
					window.location = "<?php echo PHP_SELF; ?>?del_id=" + id + "&status=deleted&reason=deleted by candidate";
				}
			}
		</script>
		</body>
		</html>
		<?php
	}
?>