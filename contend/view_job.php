<?php
require_once("../admin/includes/classes/job.class.php");
require_once("../admin/includes/classes/category.class.php");
if ($_SESSION['contant_id']) {
	$job     = new Job();
	$message = "";
	$data    = "";
	$result  = $job->get_all_jobs();
	if ($result !== false) {
		foreach ($result as $key => $row) {
			$data .= '<tr>
		<td>' . $row['job_id'] . '</td>';
			$data .= '<td>';
			if ($row['job_hot'] == 1) {
				$data .= '<a href="javascript:;" onClick="return hot_job_by_id(' . $row['job_id'] . ', 0);" title="active/suspend"><i class="material-icons md-24 uk-text-success">&#xE8E5;</i></a>';
			} else {
				$data .= '<a href="javascript:;" onClick="return hot_job_by_id(' . $row['job_id'] . ', 1);" title="active/suspend"><i class="material-icons md-24 uk-text-danger">&#xE8E3;</i></a>';
			}
			$current_timestamp = strtotime(date('Y-m-d', time()));
			if ($row['job_hot'] == 1 && strtotime($row['job_expiry_date']) >= $current_timestamp) {
				$data .= '<td><span class="uk-badge uk-badge-success">Active</span></td>';
			} elseif ($row['job_hot'] == 0 && strtotime($row['job_expiry_date']) >= $current_timestamp) {
				$data .= '<td><span class="uk-badge uk-badge-warning">InActive</span></td>';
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
			$data .= '<td>' . $row['job_type'] . '</td>
		<td>' . $row['emp_name'] . '</td>
		<td>' . $row['job_title'] . '</td>
		<td>' . $row['job_location'] . '</td>
		<td>' . date("d-m-Y", strtotime($row['job_post_date'])) . '</td>
		<td>' . date("d-m-Y", strtotime($row['job_expiry_date'])) . '</td>';
			$data .= '</tr>';
		}
	}
	if (isset($_GET['job_id'])) {
		$job_id = $_GET['job_id'];
		$hot_id = $_GET['hot_id'];
		if ($job->hot_job_by_id($job_id, $hot_id)) {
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
		$title = "View Hot Job";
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
					<h3 class="heading_b uk-margin-bottom">View Hot Jobs Details</h3>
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
											<th>Hot Jobs</th>
											<th>Status</th>
											<th>Industry</th>
											<th>Job Type</th>
											<th>Employer Name</th>
											<th>Title</th>
											<th>Location</th>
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
		function hot_job_by_id(id, hot) {
			var answer;
			if (hot == 0) {
				answer = confirm("Do you really want to Suspend this hot job?");
			}
			if (hot == 1) {
				answer = confirm("Do you really want to make hot job of this job?");
			}
			if (answer) {
				window.location = "<?php echo PHP_SELF; ?>?job_id=" + id + "&hot_id=" + hot;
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