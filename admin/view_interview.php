<?php
require_once("includes/classes/interview.class.php");
require_once("includes/classes/regd_applicant.class.php");
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin") {
	$interview      = new Interview();
	$regd_applicant = new RegisteredApplicant();
	$message        = "";
	$data_view      = "";
	$result         = $interview->get_all_interviews();
	if ($result !== false) {
		foreach ($result as $key => $row) {
			$data = '<tr>
		<td>' . $row['interview_id'] . '</td>
		<td>';
			if ($_SESSION['interview_schedule']['module_add_edit'] == 'yes') {
				if ($row['interview_status'] == 0) {
					$data .= '<a href="edit_interview.php?int_id=' . $row['interview_id'] . '" class="edit_val" title="edit"><i class="material-icons md-24 uk-text-primary">&#xE3C9;</i></a>
			&nbsp;|&nbsp;
			<a href="javascript:;" onClick="return delete_val(' . $row['interview_id'] . ');" title="delete"><i class="material-icons md-24 uk-text-danger">&#xE872;</i></a>';
				} else {
					$data .= '<i class="material-icons md-24 uk-text-primary">&#xE3C9;</i>
			&nbsp;|&nbsp;
			<a href="javascript:;" onClick="return delete_val(' . $row['interview_id'] . ');" title="delete"><i class="material-icons md-24 uk-text-danger">&#xE872;</i></a>';
				}
			}
			$data .= '</td>
		<td>' . (($row['interview_status'] == 0) ? "<span class='uk-badge uk-badge-danger'>Pending</span>" : "<span class='uk-badge uk-badge-success'>Conducted</span>") . '</td>';
			if ($row['application_type'] == "regd") {
				$result_regd = $regd_applicant->get_registered_applicants_by_id($row['candidate_id'], $row['job_applied_id']);
				if (empty($result_regd)) {
					$data = '';
					continue;
				}
				foreach ($result_regd as $key => $row_regd) {
					$data .= '<td>' . $row_regd['cand_name'] . ' ' . $row_regd['cand_name_last'] . '</td>
				<td>' . $row_regd['job_title'] . '</td>
				<td>' . $row_regd['emp_name'] . '</td>';
				}
			}
			if ($row['application_type'] == "regd") {
				$data .= '<td>Registered</td>';
			}
			$data .= '<td>' . ucwords($row['interview_pers_name']) . '</td>
		<td>' . date("d-m-Y", strtotime($row['interview_date'])) . '</td>
		<td>' . date("h:i A", strtotime($row['interview_start_time'])) . '</td>
		<td>' . date("h:i A", strtotime($row['interview_end_time'])) . '</td>
		</tr>';
			$data_view .= $data;
		}
	}
	if (isset($_GET['del_id'])) {
		$int_id = $_GET['del_id'];
		if ($interview->delete_interview($int_id)) {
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
		$title = "View Interview Schedules";
		include_once("head_file.php");
		?>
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

			<div class="md-card">
				<div class="md-card-content">
					<h3 class="heading_b uk-margin-bottom">View Interview Schedule Details</h3>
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
											<?php
											if ($_SESSION['interview_schedule']['module_add_edit'] == 'yes') {
												?>
												<th>Action</th>
												<?php
											}
											?>
											<th>Status</th>
											<th>Applicant Name</th>
											<th>Job Title</th>
											<th>Employer</th>
											<th>Application Type</th>
											<th>Interviewer Name</th>
											<th>Interview Date</th>
											<th>Start Time</th>
											<th>End Time</th>
										</tr>
										</thead>

										<tbody>
										<?php echo $data_view; ?>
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
				window.location = "<?php echo PHP_SELF; ?>?del_id=" + id;
			}
		}
	</script>
	</body>
	</html>
	<?php
} else {
	header("location: index.php");
}
?>