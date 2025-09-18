<?php
require_once("includes/classes/direct_applicant.class.php");
if($_SESSION['session_emp_id'] == "")
{
	header('location:employer_login.php');
}
else 
{
$direct_applicant = new DirectApplicant();
$message = "";
$data = "";
$id = $_SESSION['session_emp_id'];
$result = $direct_applicant->get_specific_id_record($id);
if($result !== false)
{
	foreach($result as $key => $row)
	{
		$data .= '<tr>
		<td>'.$row['dir_app_id'].'</td>
		<td>'.$row['job_title'].'</td>
		<td>'.$row['dir_app_name'].'</td>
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
    <?php require_once("includes/employer_header.php"); ?>
	<!-- main header end -->

    <!-- main sidebar -->
    <?php require_once("includes/employer_sidebar.php"); ?>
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
											<!--<th>Action</th>-->
											<th>Job Title</th>
											<th>Applicant Name</th>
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
	
	<script>
	function suspend_cand(id, sus)
	{
		var answer;
		if(sus == 0) {
			answer = confirm("Do you really want to Suspend this Candidate?");
		}
		if(sus == 1) {
			answer = confirm("Do you really want to Activate this Candidate?");
		}
		if(answer)
		{
			window.location="<?php echo PHP_SELF; ?>?cand_id="+id+"&sus_id="+sus;
		}
	}
	</script>
</body>
</html>
<?php
	}
?>