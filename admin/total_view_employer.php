<?php
require_once("includes/classes/employer.class.php");
if($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
$employer = new Employer();
$message = "";
$data = "";
if($_GET['record'] == 1)
{
	$result = $employer->get_all_employers();
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			
				$data .= '<tr>
				<td>'.$row['emp_id'].'</td>';
				
				$data .= '<td>'.$row['emp_name'].'</td>
				<td>'.$row['emp_mobile'].'</td>
				<td>'.$row['emp_phone'].'</td>';
				
				$data .= '<td>'.$row['emp_email'].'</td>
				<td>'.$row['emp_site'].'</td>
				<td>'.$row['emp_address'].'</td>';
				$data .= '</tr>';
			
		}
	}
}
if($_GET['record'] == 2)
{
	$result = $employer->get_all_employers();
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			if($row['emp_status'] == 1) 
			{
				$data .= '<tr>
				<td>'.$row['emp_id'].'</td>';
				
				$data .= '<td>'.$row['emp_name'].'</td>
				<td>'.$row['emp_mobile'].'</td>
				<td>'.$row['emp_phone'].'</td>';
				
				$data .= '<td>'.$row['emp_email'].'</td>
				<td>'.$row['emp_site'].'</td>
				<td>'.$row['emp_address'].'</td>';
				$data .= '</tr>';
			}
		}
	}
}
if($_GET['record'] == 2)
{
	$result = $employer->get_all_employers();
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			if($row['emp_status'] != 1) 
			{
				$data .= '<tr>
				<td>'.$row['emp_id'].'</td>';
				
				$data .= '<td>'.$row['emp_name'].'</td>
				<td>'.$row['emp_mobile'].'</td>
				<td>'.$row['emp_phone'].'</td>';
				
				$data .= '<td>'.$row['emp_email'].'</td>
				<td>'.$row['emp_site'].'</td>
				<td>'.$row['emp_address'].'</td>';
				$data .= '</tr>';
			}
		}
	}
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "View Employer";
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
					<h3 class="heading_b uk-margin-bottom">View Employer Details</h3>
					<!-- Messages -->
					<div class="uk-grid" data-uk-grid-margin>
                        <div class="uk-width-1-1">
							<div class="md-card uk-margin-medium-bottom">
								<div class="md-card-content">
									<table id="dt_tableTools" class="uk-table" cellspacing="0" width="100%">
										<thead>
										<tr>
											<th>#</th>
											<th>Name</th>
											<th>Mobile#</th>
											<th>Telephone#</th>
											<th>Email</th>
											<th>Website</th>
											<th>Address</th>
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
	$.fn.dataTable.TableTools.defaults.aButtons = [ "pdf","xls" ];
 
		$(document).ready(function() {
			$('#example').DataTable( {
				dom: 'T<"clear">lfrtip'
			} );
		} );
	</script>
	
</body>
</html>
<?php
}
else
{
	header("location: index.php");
}
?>