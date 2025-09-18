<?php
require_once("includes/classes/job.class.php");
require_once("includes/classes/regd_applicant.class.php");
require_once("includes/classes/interview.class.php");
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
    
	$data       = "";
	$job        = new Job();
	$total_cand = new RegisteredApplicant();
	$total_int  = new Interview();
        $emp_id = $_POST['emp_id'];
	$result     = $job->get_all_jobs_by_employer_id($emp_id);
	if ($result !== false) {
            foreach ($result as $key => $row) {
                $data .= '<tr>
                <td>' . $row['job_id'] . '</td>
                <td>' . $row['job_title'] . '</td>
                <td>' . date("d-m-Y", strtotime($row['job_post_date'])) . '</td>
                <td>' . $total_cand->get_total_candidates_applied($row['job_id']) . '</td>
                <td>' . $total_int->get_total_interviews_conducted($row['job_id']) . '</td>
                <td>' . $total_int->get_total_selected_candidates($row['job_id']) . '</td>
                <td>' . $total_int->get_total_rejected_candidates($row['job_id']) . '</td>';
                $data .= '</tr>';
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
		$title = "Job Candidate Reports";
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
					<h3 class="heading_b uk-margin-bottom">Job Candidates Reports</h3>
					<div class="uk-grid" data-uk-grid-margin>
						<div class="uk-width-1-1">
							<div class="md-card uk-margin-medium-bottom">
								<div class="md-card-content">
									<table id="dt_tableTools" class="uk-table" cellspacing="0" width="100%">
										<thead>
										<tr>
											<th>#</th>
											<th>Title</th>
											<th>Posting Date</th>
											<th>Candidates Applied</th>
											<th>Interviews Conducted</th>
											<th>Selected Candidates</th>
											<th>Rejected Candidates</th>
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
		$.fn.dataTable.TableTools.defaults.aButtons = ["pdf","xls"];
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
else
{
    header ("location: index.php");
}
?>