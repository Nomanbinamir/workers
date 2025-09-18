<?php
require_once("includes/classes/interview.class.php");
require_once("includes/classes/regd_applicant.class.php");
if ($_SESSION['session_emp_id'] == "") {
	header('location:employer_login.php');
} else {
	$id             = $_SESSION['session_emp_id'];
	$interview      = new Interview();
	$regd_applicant = new RegisteredApplicant();
	$message        = "";
	$data_view      = "";
	$result         = $interview->get_all_selected_applicants_by_employer($id);
	if ($result !== false) {
		foreach ($result as $key => $row) {
			$data = '<tr>
		<td>' . $row['interview_id'] . '</td>
		<td>
		<a href="view_interview_details_employer.php?int_id=' . htmlentities(base64_encode($row['interview_id'])) . '" class="edit_val" title="edit"><strong>View Details</strong></a>
		</td>
		<td><span class="uk-badge uk-badge-success">Conducted</span></td>
		<td><span class="uk-badge uk-badge-success">Selected</span></td>';
			if ($row['application_type'] == "regd") {
				$result_regd = $regd_applicant->get_registered_applicants_by_id($row['candidate_id'], $row['job_applied_id']);
				if (empty($result_regd)) {
					$data = '';
					continue;
				}
				foreach ($result_regd as $key => $row_regd) {
					$data .= '<td>' . $row_regd['cand_name'] . ' ' . $row_regd['cand_name_last'] . '</td>
				<td>' . $row_regd['job_title'] . '</td>';
				}
			}
			if ($row['application_type'] == "regd") {
				$data .= '<td>Registered</td>';
			}
			$data .= '</tr>';
			$data_view .= $data;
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
		$title = "View Selected Applicants";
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

			<div class="md-card">
				<div class="md-card-content">
					<h3 class="heading_b uk-margin-bottom">View Selected Applicants Detail</h3>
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
											<th>Interview Status</th>
											<th>Applicant Status</th>
											<th>Applicant Name</th>
											<th>Job Position</th>
											<th>Application Type</th>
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
	</body>
	</html>
	<?php
}
?>