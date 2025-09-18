<?php
require_once("includes/classes/job.class.php");
if ($_SESSION['session_emp_id'] == "") {
	header('location:employer_login.php');
} else {
	$data = "";
	if (isset($_GET['record']) && $_GET['record'] == 1) {
		$job       = new Job();
		$stat_date = date("Y-m-d", strtotime($_POST['start_date']));
		$end_date  = date("Y-m-d", strtotime($_POST['end_date']));
		$result    = $job->get_all_jobs_by_employer_id_and_daterange($_SESSION['session_emp_id'], $stat_date, $end_date);
		if ($result !== false) {
			foreach ($result as $key => $row) {
				$data .= '<tr>
			<td>' . $row['job_id'] . '</td>';
				$data .= '
			<td>' . $row['job_title'] . '</td>
			<td>' . $row['job_desig'] . '</td>';
				$data .= '<td>' . $row['job_location'] . '</td>
			<td>' . $row['job_exp_req'] . '</td>
			<td>' . $row['job_salary'] . '</td>
			<td>' . date("d-m-Y", strtotime($row['job_post_date'])) . '</td>
			<td>' . date("d-m-Y", strtotime($row['job_expiry_date'])) . '</td>';
				$data .= '</tr>';
			}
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
		$title = "Job Reports";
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
			<h3 class="heading_b uk-margin-bottom">Jobs Reports</h3>
			<div class="md-card" id="login_card">
				<div class="md-card-content large-padding" id="login_form">
					<div class="login_heading">
						<div class="user_avatar"></div>
					</div>
					<div class="uk-margin-medium-top">
						<form id="form_validation" class="uk-form-stacked" name=""
							  action="<?php echo PHP_SELF; ?>?record=1"
							  method="POST">
							<h3>Job's Date range</h3>
							<div class="uk-grid" data-uk-grid-margin>
								<div class="uk-width-medium-1-3">
									<div class="uk-form-row">
										<label for="start_date"> Start Date <span class="req">*</span></label>
										<input class="md-input" type="text" id="invoices_date" name="start_date"
											   data-uk-datepicker="{format:'DD-MM-YYYY'}"
											   value="<?php if (isset($_POST['start_date'])) echo $_POST['start_date']; ?>"
											   required/>
									</div>
								</div>
								<div class="uk-width-medium-1-3">
									<div class="uk-form-row">
										<label for="end_date"> End date <span class="req">*</span></label>
										<input class="md-input" type="text" id="invoices_date" name="end_date"
											   data-uk-datepicker="{format:'DD-MM-YYYY'}"
											   value="<?php if (isset($_POST['end_date'])) echo $_POST['end_date']; ?>"
											   required/>
									</div>
								</div>
								<div class="uk-width-medium-1-3">
									<button type="submit" value="search" class="md-btn md-btn-primary">search</button>
								</div>
							</div>
						</form>
					</div>
					<br>
				</div>
			</div>

			<div class="md-card"
				 style="<?php if (isset($_GET['record'])) echo 'display: block;'; else echo 'display: none;'; ?>">
				<div class="md-card-content">
					<h3 class="heading_b uk-margin-bottom">View Jobs Report</h3>
					<div class="uk-grid" data-uk-grid-margin>
						<div class="uk-width-1-1">
							<div class="md-card uk-margin-medium-bottom">
								<div class="md-card-content">
									<table id="dt_tableTools" class="uk-table" cellspacing="0" width="100%">
										<thead>
										<tr>
											<th>#</th>
											<th>Title</th>
											<th>Competencies</th>
											<th>Location</th>
											<th>Experience</th>
											<th>Salary</th>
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
	<!-- parsley (validation) -->
	<script>
		// load parsley config (altair_admin_common.js)
		altair_forms.parsley_validation_config();
	</script>
	<script src="bower_components/parsleyjs/dist/parsley.min.js"></script>
	<!--  forms_validation functions -->
	<script src="assets/js/pages/forms_validation.min.js"></script>
	<!-- datatables -->
	<script src="bower_components/datatables/media/js/jquery.dataTables.min.js"></script>
	<!-- datatables custom integration -->
	<script src="assets/js/custom/datatables_uikit.min.js"></script>
	<!--  datatables functions -->
	<script src="assets/js/pages/plugins_datatables.min.js"></script>
	<!-- datatables tableTools-->
	<script src="bower_components/datatables-tabletools/js/dataTables.tableTools.js"></script>
	<!-- datatables custom integration -->
	<script src="assets/js/custom/datatables_uikit.min.js"></script>
	<script>
		$.fn.dataTable.TableTools.defaults.aButtons = ["pdf", "csv", "xls"];
		$(document).ready(function () {
			$('#example').DataTable({
				dom: 'T<"clear">lfrtip'
			});
		});
	</script>
	</body>
	</html>
	<?php
}
?>