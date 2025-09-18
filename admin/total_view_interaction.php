<?php
require_once("includes/classes/interaction.class.php");
require_once("includes/classes/login.class.php");
if($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
$login = new Login();
$interaction = new Interaction();
$message = "";
$data = "";
$result = $interaction->get_all_interaction_by_admin();
if($result !== false)
{
	foreach($result as $key => $row)
	{
		$data .= '<tr>
		<td>'.$row['interaction_id'].'</td>';
		$result1 = $login->get_user_by_id($row['bdo_id']);
		foreach($result1 as $key1 => $row1)
		{
		$data .= '<td>'.$row1['person_name'].'</td>';	
		}
		$data .= '<td>'.$row['interaction_company_name'].'</td>
		<td>'.$row['interaction_person_name'].'</td>
		<td>'.$row['interaction_person_designation'].'</td>
		<td>'.$row['interaction_medium'].'</td>
		<td>'.date("d-m-Y", strtotime($row['interaction_date'])).'</td> 
		<td>'.date("h:i A", strtotime($row['interaction_time'])).'</td>';
		$data .= '</tr>';
	}
}

?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "View interaction";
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
					<h3 class="heading_b uk-margin-bottom">View Call Details</h3>
					<!-- Messages -->
					<div class="uk-grid" data-uk-grid-margin>
                        <div class="uk-width-1-1">
							<div class="md-card uk-margin-medium-bottom">
								<div class="md-card-content">
									<table id="dt_tableTools" class="uk-table" cellspacing="0" width="100%">
										<thead>
										<tr>
											<th>#</th>
											<th>BDO Name</th>
											<th>Company Name</th>
											<th>Person Called</th>
											<th>Designation</th>
											<th>Communicated Through</th>
											<th>Date</th>
											<th>Time</th>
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
	$.fn.dataTable.TableTools.defaults.aButtons = [ "pdf", "xls" ];
 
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