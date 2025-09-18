<?php
	require_once("includes/classes/invoice.class.php");
	require_once("includes/classes/email.php");
	if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin") {
		$invoices = new Invoices();
		$message  = "";
		$data     = "";
		$result   = $invoices->get_all_invoices();
		if ($result !== false) {
			foreach ($result as $key => $row) {
				$data .= '<tr>
		<td>' . $row['invoices_id'] . '</td>';
				if ($_SESSION['payment_invoice']['module_add_edit'] == 'yes') {
					$data .= '<td>';
					if ($row['invoices_status'] == 1) {
						$data .= '<i class="material-icons md-24 uk-text-danger">&#xE3C9;</i>';
					} else {
						$data .= '<a href="edit_invoices.php?invoices_id=' . $row['invoices_id'] . '" class="edit_val" title="Edit Invoice"><i class="material-icons md-24 uk-text-primary">&#xE3C9;</i></a>';
					}
					$data .= '&nbsp;|&nbsp;
		<a href="single_view_invoice.php?invoices_id=' . $row['invoices_id'] . '"  target="_blank" class="edit_val" title="Print Invoice"><i class="material-icons md-24 uk-text-primary">&#xE8ad;</i></a>&nbsp;|&nbsp
			<a href="javascript:;" onClick="return delete_val(' . $row['invoices_id'] . ');" title="delete"><i class="material-icons md-24 uk-text-danger">&#xE872;</i></a>&nbsp;|&nbsp';
					if ($row['invoices_status'] == 1) {
						$data .= '<a href="javascript:;" onClick="return suspend_invoices(' . $row['invoices_id'] . ',0,' . $row['invoices_paid_amount'] . ',\'' . $row['emp_email'] . '\');" title="PAID"><i class="material-icons md-24 uk-text-success">&#xE85D;</i></a>';
					} else {
						$data .= '<a href="javascript:;" onClick="return suspend_invoices(' . $row['invoices_id'] . ',1,' . $row['invoices_paid_amount'] . ',\'' . $row['emp_email'] . '\');" title="UNPAID"><i class="material-icons md-24 uk-text-danger">&#xE85D;</i></a>';
					}
				}
				if ($row['invoices_status'] == 1) {
					$data .= '<td><span class="uk-badge uk-badge-success">PAID</span></td>';
				} else {
					if (date("dmY", strtotime($row['invoices_due_date'])) < date("dmY", time())) {
						$data .= '<td><span class="uk-badge uk-badge-danger">OVERDUE</span></td>';
					} else {
						$data .= '<td><span class="uk-badge uk-badge-danger">UNPAID</span></td>';
					}
				}
				$data .= '</td>
		<td>' . $row['emp_name'] . '</td>
		<td>' . date("d-m-Y", strtotime($row['invoices_date'])) . '</td>
		<td>' . date("d-m-Y", strtotime($row['invoices_due_date'])) . '</td>';

				$data .= '<td>' . $row['invoices_total_amount'] . '</td>
		<td>' . $row['invoices_paid_amount'] . '</td>
		<td>' . $row['invoices_due_amount'] . '</td>
		<td>' . $row['invoices_comment'] . '</td>';
				$data .= '</tr>';
			}
		}
		if (isset($_GET['invoices_id'])) {
			$invoices_id = $_GET['invoices_id'];
			$sus_id      = $_GET['sus_id'];
			$paid        = $_GET['paid'];
			$email       = $_GET['email'];

			if ($invoices->suspend_invoices($invoices_id, $sus_id)) {
				$send_email = new Email();
				if ($email_status = $send_email->invoice_payment_received($paid, $email))
					$msg = 'Email Sent';
				else
					$msg = 'Email Sending Failed';


				$message = show_success_msg("Data Updated Successfully, " . $msg, PHP_SELF);
			} else {
				$message = show_error_msg("Error Occured. Please Try Again, " . $msg);
			}
		}
		if (isset($_GET['del_id'])) {
			$invoice_id = $_GET['del_id'];
			if ($invoices->delete_invoice($invoice_id)) {
				$message = show_success_msg("Data Deleted Successfully", PHP_SELF);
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
				$title = "View Invoice";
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
												<?php
													if ($_SESSION['payment_invoice']['module_add_edit'] == 'yes') {
														?>
														<th>Action</th>
														<?php
													}
												?>
												<th>Status</th>
												<th>Employer Name</th>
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

		<script>
			function suspend_invoices(id, sus, paid, email) {
				var answer;
				if (sus == 0) {
					answer = confirm("Do you really want to change Invoice to UNPAID?");
				}
				if (sus == 1) {
					answer = confirm("Do you want to change Invoice to PAID?");
				}
				if (answer) {
					window.location = "<?php echo PHP_SELF; ?>?invoices_id=" + id + "&sus_id=" + sus + "&paid=" + paid + "&email=" + email;
				}
			}
			function delete_val(id) {
				var answer = confirm("Do you want to continue!");
				if (answer) {
					window.location = "<?php echo PHP_SELF; ?>?del_id=" + id;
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