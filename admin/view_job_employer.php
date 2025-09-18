<?php
require_once("includes/classes/job.class.php");
require_once("includes/classes/category.class.php");
if ($_SESSION['session_emp_id'] == "") {
	header('location:employer_login.php');
} else {
	$job     = new Job();
	$message = "";
	$data    = "";
	$id      = $_SESSION['session_emp_id'];
	$result  = $job->get_all_jobs_by_employer_id($id);
	if ($result !== false) {
		foreach ($result as $key => $row) {
			$data .= '<tr>
		<td>' . $row['job_id'] . '</td>';
			$data .= '<td>
		<a href="employer_edit_job.php?job_id=' . htmlentities(base64_encode($row['job_id'])) . '" class="edit_val" title="edit"><i class="material-icons md-24 uk-text-primary">&#xE3C9;</i></a>
		';
			$current_timestamp = strtotime(date('Y-m-d', time()));
			if ($row['job_status'] == 1 && strtotime($row['job_expiry_date']) >= $current_timestamp) {
				$data .= '<td><span class="uk-badge uk-badge-success">Active</span></td>';
			} elseif ($row['job_status'] == 0 && strtotime($row['job_expiry_date']) >= $current_timestamp) {
				$data .= '<td><span class="uk-badge uk-badge-danger">InActive</span></td>';
			} elseif (strtotime($row['job_expiry_date']) < $current_timestamp) {
				$data .= '<td><span class="uk-badge uk-badge-danger">Expired</span></td>';
			} else {
				$data .= '<td></td>';
			}
			$data .= '</td>';
			$category = new Category();
			$result1  = $category->get_all_category();
			if ($result1 !== false) {
				foreach ($result1 as $key => $row1) {
					if ($row1['cat_id'] == $row['job_ind']) {
						$data .= '<td>' . $row1['cat_name'] . '</td>';
					}
				}
			}
//<td>'.$row['job_type'].'</td>
//<td>'.$row['job_timing'].'</td>
//<td>'.$row['job_tot_pos'].'</td>
			$data .= '
		<td>' . $row['job_title'] . '</td>
		<td>' . $row['job_desig'] . '</td>';
			$data .= '
		<td>' . $row['job_location'] . '</td>
		<td>' . $row['job_exp_req'] . '</td>
		
		<td>' . $row['job_salary'] . '</td>
		<td><div style="width: 500px; white-space: normal; word-wrap: break-word;">' . $row['job_details'] . '</div></td>
		<td>' . date("d-m-Y", strtotime($row['job_post_date'])) . '</td>
		<td>' . date("d-m-Y", strtotime($row['job_expiry_date'])) . '</td>';
			$data .= '</tr>';
		}
	}
	if (isset($_GET['job_id'])) {
		$job_id = $_GET['job_id'];
		$sus_id = $_GET['sus_id'];
		if ($job->suspend_job($job_id, $sus_id)) {
			$message = show_success_msg("Data Updated Successfully", PHP_SELF);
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
		$title = "View Job";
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
					<h3 class="heading_b uk-margin-bottom">View Jobs Details</h3>
					<!-- Messages -->
					<?php echo $message; ?>
					<!-- Messages -->
					<div class="uk-grid" data-uk-grid-margin>
						<div class="uk-width-1-1">
							<div class="md-card uk-margin-medium-bottom">
								<div class="md-card-content">
									<table id="dt_individual_search" class="uk-table" cellspacing="0" width="100%">
										<thead>
										<tr>
											<th>#</th>
											<th>Action</th>
											<th>Status</th>
											<th>Industry</th>
											<!--											<th>Job Type</th>-->
											<th>position</th>
											<th>Competencies</th>
											<!--											<th>Total Positions</th>-->
											<th>Location</th>
											<th>Experience</th>
											<!--											<th>Timing</th>-->
											<th>Package Range</th>
											<th>Details</th>
											<th>Post Date</th>
											<th>Expiry Date</th>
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
		function suspend_job(id, sus) {
			var answer;
			if (sus == 0) {
				answer = confirm("Do you really want to Suspend this job?");
			}
			if (sus == 1) {
				answer = confirm("Do you really want to Activate this job?");
			}
			if (answer) {
				window.location = "<?php echo PHP_SELF; ?>?job_id=" + id + "&sus_id=" + sus;
			}
		}
	</script>
	</body>
	</html>
	<?php
}
?>