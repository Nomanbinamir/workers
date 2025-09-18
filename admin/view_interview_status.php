<?php
require_once("includes/classes/job.class.php");
require_once("includes/classes/interview.class.php");
if($_SESSION['session_employee_id'] == "")
{
	header('location:emp_login.php');
}
else 
{	
$interview = new Interview();
$job = new Job();
$message = "";
$data = "";
$id = $_SESSION['session_employee_id'];
$result = $interview->get_all_interviews_by_applicant_id($id);
if($result !== false)
{	$count = 1;
	foreach($result as $key => $row)
	{
		$data .= '<tr>
		<td>'.$count.'</td>';
		$result_job = $job->get_job_by_id_for_view($row['job_applied_id']);
		foreach($result_job as $key => $row_job)
		{
			$data .= '<td>'.$row_job['job_title'].'</td>';
		}
		$data .= '<td>'.date("d-m-Y", strtotime($row['interview_date'])).'</td>
		<td>'.date("h:i A", strtotime($row['interview_start_time'])).'</td>
		<td>';
		if($row['applicant_status'] == 'Pending')
		{
			$data .= '<span class="uk-badge uk-badge-primary">Pending</span>';
		}
		else if($row['applicant_status'] == 'accepted')
		{
			$data .= '<span class="uk-badge uk-badge-success">Selected</span>';
		}
		else
		{
			$data .= '<span class="uk-badge uk-badge-danger">Rejected</span>';
		}
		$data .= '</td>
		</tr>';
		$count++;
	}
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "View Interview Schedule / Status";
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
					<h3 class="heading_b uk-margin-bottom">View Interview Schedule / Status</h3>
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
											<th>Job Title</th>
											<!-- <th>Employer Name</th> -->
											<th>Interview Date</th>
											<th>Start Time</th>
											<th>Job Status</th>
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
</body>
</html>
<?php
	}
?>