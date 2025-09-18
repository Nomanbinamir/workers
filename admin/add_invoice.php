<?php
require_once("includes/classes/invoice.class.php");
require_once("includes/classes/item.class.php");
require_once("includes/classes/employer.class.php");
require_once("includes/classes/email.php");
require_once("includes/classes/contact.class.php");
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin") {
	$employer = new Employer();
	$emp_data = "";
	$result   = $employer->get_all_active_employers();
	if ($result !== false) {
		foreach ($result as $key => $row) {
			$emp_data .= '<option value="' . $row['emp_id'] . '">' . $row['emp_name'] . '</option>';
		}
	}
	$invoices = new Invoices();
	$item     = new Item();
	$message  = "";
	if (isset($_POST['save_invoices'])) {
		$result = $invoices->get_last_date_invoices();
		if ($result !== false) {
			foreach ($result as $key => $row) {
				$date_last_invoice_month = date("m", strtotime($row['invoices_date']));

				$invoice_sr = $row['invoice_sr'];
			}
		}
		$current_date_month = date("m");
		if ($current_date_month == $date_last_invoice_month) {
			 $invoice_sr = $invoice_sr + 1;
		} else {
			$invoice_sr = 1;
		}
		$invoices_emp          = $_POST['invoices_emp'];
		$invoices_project      = $_POST['invoices_project'];
		$emp_emails            = $employer->get_emp_by_id($invoices_emp);
		$contact               = new Contact();
		$contact_email         = $contact->get_all_contact();
		$contact_email         = $contact_email[0]['contact_email'];
		$emp_email             = $emp_emails[0]['emp_email'];
		$emp_name              = $emp_emails[0]['emp_name'];
		$invoices_date         = date("Y-m-d", strtotime($_POST['invoices_date']));
		$invoices_due_date     = date("Y-m-d", strtotime($_POST['invoices_due_date']));
		$invoices_due_amount   = $_POST['invoices_due_amount'];
		$invoices_paid_amount  = (isset($_POST['invoices_paid_amount']) ? $_POST['invoices_paid_amount'] : 0);
		$invoices_total_amount = $_POST['invoices_total_amount'];
		$invoices_comment      = $_POST['invoices_comment'];
		//$itemName = $_POST['itemName'];
		$itemName    = "";
		$quantity    = $_POST['quantity'];
		$price       = $_POST['price'];
		$item_detail = $_POST['item_detail'];
		if ($invoice_id = $invoices->add_new_invoices($invoices_emp, $invoices_project, $invoices_date, $invoices_due_date, $invoices_due_amount, $invoices_paid_amount, $invoices_total_amount, $invoices_comment, $invoice_sr)) {
			$send_email         = new Email();
			$email_status_admin = $send_email->invoice($invoices_total_amount, $emp_email, $emp_name, $_POST['invoices_date'], $invoices_project);
			$email_status_emp   = $send_email->invoice_admin($invoices_total_amount, $emp_name, $contact_email, $_POST['invoices_date']);
			if ($email_status_admin && $email_status_emp)
				$msg = 'Email Sent';
			else
				$msg = 'Email Sending Failed';
			for ($i = 0; $i < count($quantity); $i++) {
				if ($item->add_new_item($itemName, $quantity[$i], $price[$i], nl2br($item_detail[$i]), $invoice_id)) {
					$message = show_success_msg("Data Inserted Successfully, " . $msg);
				} else {
					$message = show_error_msg("Error Occured. Please try again.");
				}
			}
		} else {
			$message = show_error_msg("Error Occured. Please try again.");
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
		$title = "Add New Invoice";
		include_once("head_file.php");
		?>
		<style>
			.icheckbox_md {
				margin-top: 12px;
			}
		</style>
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
			<h3 class="heading_b uk-margin-bottom">Add New Invoice</h3>
			<div class="md-card">
				<div class="md-card-content">
					<!-- Message -->
					<?php echo $message; ?>
					<!-- Message -->
					<form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>"
						  method="POST">
						<div class="uk-grid" data-uk-grid-margin>
							<div class="uk-width-medium-1-2">
								<div class="uk-form-row">
									<label for="invoices_emp"> Employer Name <span class="req">*</span></label>
									<select name="invoices_emp" class="select_custom" required>
										<option value="">--Select--</option>
										<?php echo $emp_data; ?>
									</select>
								</div>
								<div class="uk-form-row">
									<label for="invoices_emp"> Project Name <span class="req">*</span></label>
									<input class="md-input" type="text" name="invoices_project" required/>
								</div>
							</div>
							<div class="uk-width-medium-1-2">
								<div class="uk-form-row">
									<div class="uk-input-group">
										<label for="invoices_date">Invoice Date<span class="req">*</span></label>
										<input class="md-input" type="text" id="invoices_date" name="invoices_date"
											   data-uk-datepicker="{format:'DD-MM-YYYY', minDate: 0}" required/>
                                        <span class="uk-input-group-addon"><i
												class="uk-input-group-icon uk-icon-calendar"></i></span>
									</div>
								</div>
								<div class="uk-form-row">
									<div class="uk-input-group">
										<label for="invoices_due_date">Due Date<span class="req">*</span></label>
										<input class="md-input" type="text" id="invoices_due_date"
											   name="invoices_due_date"
											   data-uk-datepicker="{format:'DD-MM-YYYY', minDate: 0}" required/>
                                        <span class="uk-input-group-addon"><i
												class="uk-input-group-icon uk-icon-calendar"></i></span>
									</div>
								</div>
								<div class="uk-form-row">
									<div class="uk-input-group">
										<span class="uk-input-group-addon">Amount Due</span>
										<input type="text" class="md-input amountDue" id="amountDueTop" readonly>
									</div>
								</div>
							</div>
						</div>
						<div class="uk-grid" data-uk-grid-margin>
							<div class="uk-width-medium-1-1">
								<div class="uk-overflow-container">
									<table class="uk-table">
										<thead>
										<tr>
											<th style="width: 15px;">#</th>
											<!-- <th>Item Title</th>-->
											<th>Detail</th>
											<th style="width: 100px;">Quantity</th>
											<th style="width: 100px;">Price</th>
											<th style="width: 100px;">Total</th>

										</tr>
										</thead>
										<tbody>
										<tr>
											<td><input class="icheckbox_md case" type="checkbox" disabled/></td>
											<!-- <td><input type="text" data-type="productName" name="itemName[]"
														id="itemName_1" class="md-input autocomplete_txt"
														autocomplete="off" required></td>-->
											<td><textarea data-type="item_detail" name="item_detail[]"
														  id="item_detail_1" class="md-input autocomplete_txt"
														  autocomplete="off" rows="1" required></textarea>
											</td>
											<td><input type="number" name="quantity[]" id="price_1"
													   class="md-input changesNo" autocomplete="off"
													   onkeypress="return IsNumeric(event);" ondrop="return false;"
													   onpaste="return false;" required></td>
											<td><input type="number" name="price[]" id="quantity_1"
													   class="md-input changesNo" autocomplete="off"
													   onkeypress="return IsNumeric(event);" ondrop="return false;"
													   onpaste="return false;" required></td>
											<td><input type="text" name="total[]" id="total_1"
													   class="md-input totalLinePrice" autocomplete="off"
													   onkeypress="return IsNumeric(event);" ondrop="return false;"
													   onpaste="return false;" readonly></td>
										</tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>
						<div class="uk-grid" data-uk-grid-margin>
							<div class='uk-width-medium-2-3'>
								<button class="md-btn md-btn-success addmore" type="button">+ Add More</button>
								<button class="md-btn md-btn-danger delete" type="button">- Delete</button>
							</div>
							<div class='uk-width-medium-1-3'>
								<div class="uk-input-group">
									<span class="uk-input-group-addon">Total Amount</span>
									<input type="text" class="md-input" id="totalAftertax" name="invoices_total_amount"
										   onkeypress="return IsNumeric(event);" ondrop="return false;"
										   onpaste="return false;" readonly required>
								</div>
								<div class="uk-input-group">
									<span class="uk-input-group-addon">Amount Paid</span>
									<input type="number" class="md-input" id="amountPaid" name="invoices_paid_amount"
										   onkeypress="return IsNumeric(event);" ondrop="return false;"
										   onpaste="return false;">
								</div>
								<div class="uk-input-group">
									<span class="uk-input-group-addon">Amount Due</span>
									<input type="text" class="md-input amountDue" id="amountDue"
										   name="invoices_due_amount" onkeypress="return IsNumeric(event);"
										   ondrop="return false;" onpaste="return false;" readonly required>
								</div>
							</div>
						</div>
						<div class="uk-grid" data-uk-grid-margin>
							<div class="uk-width-1-1">
								<div class="uk-form-row">
									<label>Comments</label>
                                    <textarea cols="30" rows="3" name="invoices_comment" class="md-input"
											  required></textarea>
								</div>
							</div>
						</div>
						<div class="uk-grid" data-uk-grid-margin>
							<div class="uk-width-1-1">
								<button type="submit" name="save_invoices" id="save_invoices" value="save"
										class="md-btn md-btn-primary">Save
								</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<?php include_once("footer_script.php"); ?>

	<!-- page specific plugins -->
	<!-- parsley (validation) -->
	<script>
		// load parsley config (altair_admin_common.js)
		altair_forms.parsley_validation_config();
	</script>
	<script src="bower_components/parsleyjs/dist/parsley.min.js"></script>

	<!--  forms_validation functions -->
	<script src="assets/js/pages/forms_validation.min.js"></script>

	<!-- page specific plugins -->
	<script src="assets/js/ajax.js"></script>
	</body>
	</html>
	<?php
} else {
	header("location: index.php");
}
?>