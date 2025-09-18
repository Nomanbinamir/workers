<?php
require_once("includes/classes/invoice.class.php");
if($_SESSION['session_emp_id'] == ""){
	header('location:employer_login.php');
}
else 
{
$invoices = new Invoices();
$message = "";
$data = "";
$id = $_SESSION['session_emp_id'];
$result = $invoices->get_all_invoices_by_employer_id($id);
if($result !== false)
{
	foreach($result as $key => $row)
	{
		$data .= '<tr>
		<td>'.$row['invoices_id'].'</td>';
		$data .= '<td>
		<a href="single_view_invoice_employer.php?invoices_id='.htmlentities(base64_encode($row['invoices_id'])).'"  target="_blank" class="edit_val" title="View / Print Invoice"><i class="material-icons md-24 uk-text-primary">&#xE8ad;</i></a>';
		
		if($row['invoices_status'] == 1) {
			$data .= '<td><span class="uk-badge uk-badge-success">PAID</span></td>';
		}
		else {
			if(date("d-m-Y", strtotime($row['invoices_due_date'])) < date("d-m-Y"))
			{
				$data .= '<td><span class="uk-badge uk-badge-danger">OVERDUE</span></td>';
			}
			else
			{
				$data .= '<td><span class="uk-badge uk-badge-danger">UNPAID</span></td>';
			}
		}
		$data .= '</td>
		<td>'.date("d-m-Y", strtotime($row['invoices_date'])).'</td>
		<td>'.date("d-m-Y", strtotime($row['invoices_due_date'])).'</td>';
		
		$data .= '<td>'.$row['invoices_total_amount'].'</td>
		<td>'.$row['invoices_paid_amount'].'</td>
		<td>'.$row['invoices_due_amount'].'</td>
		<td>'.$row['invoices_comment'].'</td>';
		$data .= '</tr>';
	}
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "View Invoice";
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
					<h3 class="heading_b uk-margin-bottom">View Invoices Details</h3>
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
											<th>Status</th>
											<th>Invoice Date</th>
											<th>Invoice Due Date</th>
											<th>Total Amount</th>
											<th>Amount paid</th>
											<th>Amount Due</th>
											<th>Invoice comments</th>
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