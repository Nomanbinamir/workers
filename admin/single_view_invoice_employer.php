<?php
require_once("includes/classes/invoice.class.php");
require_once("includes/classes/employer.class.php");
require_once("includes/classes/item.class.php");
require_once("includes/classes/contact.class.php");
if ($_SESSION['session_emp_id'] == "") {
	header('location:employer_login.php');
} else {
	$contact = new Contact();
	$result  = $contact->get_contact_by_id(1);
	$bank    = $result[0]['contact_bank'];
	$invoices          = new Invoices();
	$item              = new Item();
	$invoices_id       = "";
	$invoices_emp_id   = "";
	$invoices_date     = "";
	$invoices_due      = "";
	$invoices_services = "";
	$invoices_charges  = "";
	$invoices_comment  = "";
	$invoices_status   = "";
	$id                = (isset($_GET['invoices_id']) ? base64_decode($_GET['invoices_id']) : "");
	if ($id !== "") {
		$result = $invoices->get_invoices_by_id_for_view($id);
		if ($result !== false) {
			foreach ($result as $key => $row) {
				$invoices_id           = $row['invoices_id'];
				$emp_name              = $row['emp_name'];
				$emp_phone             = $row['emp_phone'];
				$emp_address           = $row['emp_address'];
				$emp_email             = $row['emp_email'];
				$invoices_date         = date("d-m-Y", strtotime($row['invoices_date']));
				$invoices_due          = date("d-m-Y", strtotime($row['invoices_due_date']));
				$invoices_due_amount   = $row['invoices_due_amount'];
				$invoices_paid_amount  = $row['invoices_paid_amount'];
				$invoices_total_amount = $row['invoices_total_amount'];
				$invoices_comment      = $row['invoices_comment'];
				$invoices_status       = $row['invoices_status'];
				$emp_invoice_info      = $row['emp_invoice_info'];
				$invoices_project      = $row['invoices_project'];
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
		$title = "View / Print Invoice";
		include_once("head_file.php");
		?>
		<style>

			@media print {
				#invoice_print {
					display: none;
				}

				tr.uk-text-upper {
					background-color: #0096da !important;
					-webkit-print-color-adjust: exact;
				}

				#login_card {
					margin: -30px 0px 10px 0px;
				}

				.head {
					color: white;
					background: #0096da !important;
					-webkit-print-color-adjust: exact;
				}

				#project {
					color: #fff !important;
					background: #0096da !important;
					-webkit-print-color-adjust: exact;
				}

				.invoice {
					color: #0096da !important;

				}

				.uk-table th {
					color: black !important;
				}

				.textarea-border {
					border: none !important;
					box-shadow: none !important;
					outline: none !important;
				}

				#total_div {
					margin-left: 106px !important;
				}

				#balance_due {
					margin-left: 106px !important;
				}

				#text_overdue {
					color: red !important;
				}
			}

			th {
				color: white !important;
				font-size: 20px;
			}

			.DTTT_Print #page_content {
				width: 800px;
				margin: 0 auto !important;
			}

			.uk-table td {
				border-color: transparent !important;
			}

			table {
				border-collapse: collapse;
			}

			table td {
				border-right: 1px solid #0096da;
				font-size: 16px;
				min-width: 60px;
			}

			table td:last-child {
				border-right: none;
			}

			table th:last-child {
				border-right: none;
			}

			.md-card .md-card-toolbar {
				border-bottom: none !important;
			}

			#total_div {
				margin-left: 100px;
			}

			#balance_due {
				margin-left: 100px;
			}
		</style>
	</head>
	<body class="DTTT_Print" style="height: auto;">

	<div id="page_content">

		<div id="page_content_inner">
			<div class="uk-width-medium-1-1">
				<div class="md-card" id="login_card">

					<div class="md-card-toolbar" style="padding:60px 10px 10px 10px;">
						<i class="md-icon material-icons" id="invoice_print"
						   style="position: absolute; right: 344px; top: 18px;">&#xE8ad;</i>
						<img src="assets/img/logo_main.png" alt=""
							 style="width: 170px; position: relative; left: 25px; top: -5px;"
							 class="img img-responsive">
                                <span style="float: right; margin-right: 13px;">
                                    <div class="head" id="project"
										 style="color: white;background: #0096da;	border-radius: 17px;width:87px;text-align: center;
                                         -webkit-print-color-adjust: exact;">Invoice #
									</div><div
										style="text-align: center;border: 1px solid #0096da;">
										<strong><?php echo date('Ym', strtotime($invoices_date)) . "" . str_pad($invoices_id, 3, '0', STR_PAD_LEFT); ?></strong>
									</div>
                                </span>
                                <span style="float: right; margin-right: 0px;">
                                    <div class="head" id="project"
										 style="color: white;background: #0096da;border-radius: 17px;width: 87px;text-align: center;">
										Date
									</div><div
										style="text-align: center;border: 1px solid #0096da;">
										<strong><?php echo date('d/m/Y', strtotime($invoices_date)); ?></strong></div>
                                </span>
					</div>

					<div style="padding: 20px;">
						<div style="padding-left: 22px !important; margin-bottom: 15px; margin-top: 15px;">
							<strong><span class="invoice"
										  style="float: right; margin-right: 44%;font-size: 27px;color: #0096da !important;">
                                            INVOICE
                                        </span> </strong>
						</div>
					</div>

					<div style="padding: 20px;">
						<div style="padding-left: 22px !important; margin-bottom: 15px; margin-top: 0px;">
							<strong>
                                        <span class="invoice" style="font-size: 19px;color: #0096da;">
                                            <span style="color: #113781 !important;">Client:</span>
											<?php echo $emp_name; ?>
                                        </span>
							</strong>
							<span style="float: right; margin-right: 5%;">
								Due Date: <strong><?php echo date('d M, Y', strtotime($invoices_due)); ?></strong>
							</span>
						</div>
						<?php
						if ($invoices_status == 1) {
							echo '<img src="assets/img/paid.png" style="position: absolute;opacity: 0.6;margin-left: 23%;margin-top: 25%;width: 45%;">';
						} else {
							if ($invoices_due < date("d-m-Y")) {
								echo '<span id="text_overdue" style="position: absolute; right: 55px; color: red; font-weight: bold;">OVERDUE</span>';
							} else {
								echo '<img src="assets/img/Unpaid.png" style="position: absolute;opacity: 0.6;margin-left: 15%;margin-top: 20%;width: 60%;height: 25%;">';
							}
						}
						?>
					</div>

					<div class="uk-grid" style="margin-left: 8px; margin-top: -30px; margin-bottom: -70px;">
						<div class="uk-width-1-2">
                                    <textarea cols="30" rows="4" class="md-input textarea-border"><?php
										echo str_replace('<br />', '', $emp_invoice_info);
										?></textarea>
						</div>
					</div>

					<div class="uk-grid" style="">
						<div class="uk-width-3-5">

						</div>
						<div class="uk-width-2-5">
							<div style="margin-left: -13%;">
								<strong><span id="project"
											  style="font-size: 26px;color: #eef1f3; background: #0096da;border-radius: 7px;       padding-left: 35%;padding-right: 32%;">Project</span>
								</strong>
							</div>
							<br>
							<div
								style="margin-top: -24px;margin-left: -14%;border: 1px solid #0096da;text-align: center;  margin-right: 22px;margin-bottom: -44px;">
								<strong><span><?php echo $invoices_project; ?></span> </strong>
							</div>
						</div>
					</div>

					<div class="uk-grid" style="padding:20px 22px 0px">
						<div class="uk-width-1-1">
							<table frame="box"
								   style="width:100%; border: 1px solid #0096da;">
								<thead>
								<tr class="uk-text-upper" style="background-color: #0096da;	color: white;">
									<th>Description</th>
									<th class="uk-text-center">QTY</th>
									<th class="uk-text-center">Rate</th>
									<th class="uk-text-center">Amount</th>
								</tr>
								</thead>
								<tbody>
								<?php
								$result     = $item->get_item_by_id($invoices_id);
								$total_rows = 0;
								if ($result !== false) {
									$total_rows = count($result);
									$i          = 1;
									foreach ($result as $key => $row1) {
										?>
										<tr class="uk-table-middle">
											<td>
                                                <span
													class="uk-text-large"><?php echo $row1['item_detail']; ?></span><br/>
											</td>
											<td class="uk-text-center">
												<?php echo $row1['item_qty']; ?>
											</td>
											<td class="uk-text-center">
												<?php echo $row1['item_price']; ?>
											</td>
											<td class="uk-text-center">
												<?php echo($row1['item_qty'] * $row1['item_price']); ?>
											</td>
										</tr>
										<?php
										$i++;
									}
								}
								if ($total_rows < 10) {
									for ($i = 0; $i < 10 - $total_rows; $i++) {
										?>
										<tr>
											<td>&nbsp;</td>
											<td>&nbsp;</td>
											<td>&nbsp;</td>
											<td>&nbsp;</td>
										</tr>
										<?php
									}
								}
								?>
								</tbody>
							</table>
						</div>
					</div>

					<div class="uk-grid" style="padding: 20px;">
						<div class="uk-width-3-5" style="margin-top: -30px;">
							<p class="uk-margin-top-remove" style="margin-bottom: -15px !important;">
								Please make cheque Payable to:<br>
								<?php echo $bank; ?>
							</p>
						</div>
						<div class="uk-width-2-5">
							<div id="total_div" style="margin-top: -44px; border: 1px solid #0096da; font-size: 16px;">
								<strong><span>Total:</span>
									<span><?php echo $invoices_total_amount; ?></span></strong>
							</div>
							<br>
							<!--<div id="balance_due" style="margin-top: -20px; border: 1px solid #0096da; font-size: 16px;">
								<strong><span>Balance Due:</span>
									<span><?php /*echo $invoices_due_amount; */?></span></strong>
							</div>-->
						</div>
					</div>

					<div class="uk-grid" style="padding: 20px 20px 60px 20px;">
						<div class="uk-width-2-5">
						</div>
						<div class="uk-width-1-5" style="text-align: center;">
							<hr style="border-top: 1px solid #0096da;">
							Accountant
						</div>
						<div class="uk-width-2-5">
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>

	<?php include_once("footer_script.php"); ?>

	<!--  invoices functions -->
	<script src="assets/js/pages/page_invoices.min.js"></script>

	</body>
	</html>
	<?php
}
?>