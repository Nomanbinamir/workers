<?php
include_once("includes/classes/job.class.php");
if($_SESSION['session_employee_id'] == "")
{
	header('location:emp_login.php');
}
else 
{
$data = "";
$job_id = (isset($_GET['job_id']) ? base64_decode($_GET['job_id']) : "");
if($job_id !== "") {
	
	$job = new Job();
	$result = $job->get_job_by_id_for_view($job_id);
	foreach($result as $key => $row) {
		
		$data .= '<tr>
					<td colspan="4" style="font-size: 16px; font-weight: bold; text-align:center; background-color: #1976d2; color: #fff;"><strong>Job Details</strong></td>
				</tr>
				<tr>
					<td><strong>Job position</strong></td>
					<td>'.$row['job_title'].'</td>
					<td><strong>Designation</strong></td>
					<td>'.$row['job_desig'].'</td>
				</tr>
				<tr>
					
					<td><strong>Location</strong></td>
					<td>'.$row['job_location'].'</td>
				
					<td><strong>Experience</strong></td>
					<td>'.$row['job_exp_req'].'</td>
					
				</tr>
				<tr>
					<td><strong>Salary</strong></td>
					<td>'.$row['job_salary'].'</td>
					<td><strong>Details</strong></td>
					<td>'.$row['job_details'].'</td>
				</tr>';
				if($row['job_emp_detail'])
				{
				$data .= '<tr>
					<td colspan="4" style="font-size: 16px; font-weight: bold; text-align:center; background-color: #1976d2; color: #fff;"><strong>Employer Details</strong></td>
				</tr>
				<tr>
					<td><strong>Name</strong></td>
					<td>'.$row['emp_name'].'</td>
					<td><strong>Mobile</strong></td>
					<td>'.$row['emp_mobile'].'</td>
				</tr>
				<tr>
					<td><strong>Telephone#</strong></td>
					<td>'.$row['emp_phone'].'</td>
					<td><strong>Email</strong></td>
					<td>'.$row['emp_email'].'</td>
				</tr>
				<tr>
					<td><strong>website</strong></td>
					<td>'.$row['emp_site'].'</td>
					<td><strong>Address</strong></td>
					<td>'.$row['emp_address'].'</td>
				</tr>';
				}
//				<td><strong>Total Positions</strong></td>
//					<td>'.$row['job_tot_pos'].'</td>
//                                <td><strong>Timing</strong></td>
//					<td>'.$row['job_timing'].'</td>
		
	}
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "Job Applied Details";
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
			<h3 class="heading_b uk-margin-bottom">Job Applied Details</h3>
				<div class="uk-grid" data-uk-grid-margin="">
					<div class="uk-width-medium-1-1">
						<div class="md-card uk-margin-medium-bottom">
							<div class="md-card-content">
								<div class="uk-overflow-container">
									<table class="uk-table uk-table-hover">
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

    <?php include_once("footer_script.php"); ?>
	
</body>
</html>
<?php
}
?>