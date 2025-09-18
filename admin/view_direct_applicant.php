<?php
require_once("includes/classes/direct_applicant.class.php");
require_once("includes/classes/interview.class.php");
if($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
$direct_applicant = new DirectApplicant();
$interview = new Interview();
$message = "";
$data = "";
$result = $direct_applicant->get_all_direct_applicants();
if($result !== false)
{
	foreach($result as $key => $row)
	{
		$data .= '<tr>
		<td>'.$row['dir_app_id'].'</td>';
		
		if($interview->check_application_by_id($row['dir_app_id'], 'misc')){
			$data .= '<td><span class="uk-badge uk-badge-success">Scheduled</span></td>';
		}
		else
		{
			$data .= '<td><a href="add_interview.php?app_type=misc&app_id='.$row['dir_app_id'].'&app_name='.$row['dir_app_name'].'&cand_id='.$row['dir_app_id'].'&job_id='.$row['job_id'].'&emp_id='.$row['emp_id'].'"><span class="uk-badge uk-badge-danger">Schedule Interview</span></a></td>';
		}
		
		$data .= '<td><a href="'.$row['dir_app_cv'].'" target="_blank"><strong>View CV</strong></a></td>
		<td>'.$row['job_title'].'</td>
		<td>'.$row['emp_name'].'</td>
		<td>'.$row['dir_app_name'].'</td>
		<td>'.$row['dir_app_mobile'].'</td>
		<td>'.$row['dir_app_email'].'</td>
		<td>'.$row['cat_name'].'</td>
		<td>'.$row['dir_app_jobtype'].'</td>
		</tr>';
	}
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "View Direct Job Applications";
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
					<h3 class="heading_b uk-margin-bottom">View Direct Application Details</h3>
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
											<th>CV</th>
											<th>Job Title</th>
											<th>Employer Name</th>
											<th>Applicant Name</th>
											<th>Mobile#</th>
											<th>Email</th>
											<th>Industry</th>
											<th>Job Type</th>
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
else
{
	header("location: index.php");
}
?>