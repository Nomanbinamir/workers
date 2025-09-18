<?php
require_once("includes/classes/invoice.class.php");
require_once("includes/classes/item.class.php");
require_once("includes/classes/employer.class.php");
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin") {
    $employer = new Employer();
    $invoices = new Invoices();
    $item = new Item();
    $emp_data = "";
    $item_data = "";
    $invoices_id = "";
    $invoices_emp_id = "";
    $invoices_date = "";
    $invoices_due_date = "";
    $invoices_paid_amount = "";
    $invoices_total_amount = "";
    $invoices_comment = "";
    $invoices_status = "";
    $message = "";
    $id = (isset($_GET['invoices_id']) ? $_GET['invoices_id'] : "");
    if ($id !== "") {
        $result = $invoices->get_invoices_by_id_for_view($id);
        if ($result !== false) {
            foreach ($result as $key => $row) {
                $invoices_id = $row['invoices_id'];
                $invoices_emp_id = $row['invoices_emp_id'];
                $invoices_date = date("d-m-Y", strtotime($row['invoices_date']));
                $invoices_due_date = date("d-m-Y", strtotime($row['invoices_due_date']));
                $invoices_due_amount = $row['invoices_due_amount'];
                $invoices_paid_amount = $row['invoices_paid_amount'];
                $invoices_total_amount = $row['invoices_total_amount'];
                $invoices_comment = $row['invoices_comment'];
                $invoices_status = $row['invoices_status'];
            }
        }
    }
//emplyeres data show
    $result = $employer->get_all_employers();
    if ($result !== false) {
        foreach ($result as $key => $row2) {
            if ($row2['emp_id'] == $invoices_emp_id) {
                $emp_data .= '<option value="' . $row2['emp_id'] . '" selected>' . $row2['emp_name'] . '</option>';
            } else {
                $emp_data .= '<option value="' . $row2['emp_id'] . '">' . $row2['emp_name'] . '</option>';
            }
        }
    }
    if ($invoices_id !== "") {
        $result = $item->get_item_by_id($invoices_id);
        if ($result !== false) {
            $i = 1;
            foreach ($result as $key => $row1) {
            $post_content  = str_replace('<br />',"",$row1['item_detail'] );
                $item_data .= '<tr>';
                $item_data .= '<td><input class="icheckbox_md case" type="checkbox" disabled/></td>';
                //$item_data .= '<td><input type="text" data-type="productName" value="' . $row1['item_name'] . '" name="itemName[]" id="itemName_' . $i . '" class="md-input autocomplete_txt" autocomplete="off" required></td>';
                $item_data .= '<td><textarea data-type="item_detail" " name="item_detail[]" id="item_detail_' . $i . '" class="md-input autocomplete_txt" autocomplete="off" required>' . $post_content . '</textarea></td>';
                $item_data .= '<td><input type="number" name="quantity[]" value="' . $row1['item_qty'] . '" id="price_' . $i . '" class="md-input changesNo" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" required></td>';
                $item_data .= '<td><input type="number" name="price[]" value="' . $row1['item_price'] . '" id="quantity_' . $i . '" class="md-input changesNo" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" required></td>';
                $item_data .= '<td><input type="text" name="total[]" value="' . ($row1['item_price'] * $row1['item_qty']) . '"  id="total_' . $i . '" class="md-input totalLinePrice" autocomplete="off" onkeypress="return IsNumeric(event);" ondrop="return false;" onpaste="return false;" readonly></td>';
                $item_data .= '<input type="hidden" name="item_id[]" value="' . $row1['item_id'] . '"></tr>';
                $i++;
            }
        }
    }
    if (isset($_POST['save_invoices'])) {
        $invoices_id = $_POST['invoices_id'];
        $invoices_emp = $_POST['invoices_emp'];
        $invoices_date = date("Y-m-d", strtotime($_POST['invoices_date']));
        $invoices_due_date = date("Y-m-d", strtotime($_POST['invoices_due_date']));
        $invoices_due_amount = $_POST['invoices_due_amount'];
        $invoices_paid_amount = $_POST['invoices_paid_amount'];
        $invoices_total_amount = $_POST['invoices_total_amount'];
        $invoices_comment = $_POST['invoices_comment'];
       // $itemName = $_POST['itemName'];
          $itemName = "";
        $quantity = $_POST['quantity'];
        $price = $_POST['price'];
        $item_detail = $_POST['item_detail'];
        $item_id = $_POST['item_id'];

        if ($invoices->update_invoices($invoices_emp, $invoices_date, $invoices_due_date, $invoices_due_amount, $invoices_paid_amount, $invoices_total_amount, $invoices_comment, $invoices_id)) {
            $error_flag = 0;
            for ($i = 0; $i < count($quantity); $i++) {
                if ($item_id[$i] !== "") {
                    if (!$item->update_item($itemName, $quantity[$i], $price[$i], nl2br($item_detail[$i]), $invoices_id, $item_id[$i])) {
                        $error_flag = 1;
                        break;
                    }
                } else {
                    if (!$item->add_new_item($itemName, $quantity[$i], $price[$i], nl2br($item_detail[$i]), $invoices_id)) {
                        $error_flag = 1;
                        break;
                    }
                }
            }
            if ($error_flag !== 0) {
                $message = show_error_msg("Error Occured. Please try again.", PHP_SELF . "?invoices_id=" . $_POST['invoices_id']);
            } else {
                $message = show_success_msg("Data Updated Successfully", "view_invoices.php");
            }
        } else {
            $message = show_error_msg("Error Occured. Please try again.", PHP_SELF . "?invoices_id=" . $_POST['invoices_id']);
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
        $title = "Edit Invoice Details";
        include_once("head_file.php");
        ?>

        <!-- Time picker -->
        <link rel="stylesheet" href="assets/css/jquery.timepicker.css">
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
            <h3 class="heading_b uk-margin-bottom">Edit Invoice Details</h3>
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
                            </div>
                            <div class="uk-width-medium-1-2">
                                <div class="uk-form-row">
                                    <div class="uk-input-group">
                                        <label for="invoices_date">Invoice Date<span class="req">*</span></label>
                                        <input class="md-input" type="text" value="<?php echo $invoices_date ?>"
                                               id="invoices_date" name="invoices_date"
                                               data-uk-datepicker="{format:'DD-MM-YYYY', minDate: 0}" required/>
                                        <span class="uk-input-group-addon"><i
                                                class="uk-input-group-icon uk-icon-calendar"></i></span>
                                    </div>
                                </div>
                                <div class="uk-form-row">
                                    <div class="uk-input-group">
                                        <label for="invoices_due_date">Due Date<span class="req">*</span></label>
                                        <input class="md-input" type="text" value="<?php echo $invoices_due_date; ?>"
                                               id="invoices_due_date" name="invoices_due_date"
                                               data-uk-datepicker="{format:'DD-MM-YYYY', minDate: 0}" required/>
                                        <span class="uk-input-group-addon"><i
                                                class="uk-input-group-icon uk-icon-calendar"></i></span>
                                    </div>
                                </div>
                                <div class="uk-form-row">
                                    <div class="uk-input-group">
                                        <span class="uk-input-group-addon">Amount Due</span>
                                        <input type="text" class="md-input amountDue"
                                               value="<?php echo $invoices_due_amount; ?>" id="amountDueTop"
                                               placeholder="Amount Due" readonly>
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
                                            <!--<th>Item Title</th>-->
                                            <th >Detail</th>
                                            <th style="width: 100px;">Quantity</th>
                                            <th style="width: 100px;">Price</th>
                                            <th style="width: 100px;">Total</th>

                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php echo $item_data; ?>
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
                                    <input type="text" class="md-input" value="<?php echo $invoices_total_amount; ?>"
                                           id="totalAftertax" name="invoices_total_amount"
                                           onkeypress="return IsNumeric(event);" ondrop="return false;"
                                           onpaste="return false;" readonly>
                                </div>
                                <div class="uk-input-group">
                                    <span class="uk-input-group-addon">Amount Paid</span>
                                    <input type="number" class="md-input" value="<?php echo $invoices_paid_amount; ?>"
                                           id="amountPaid" name="invoices_paid_amount" placeholder="Amount Paid"
                                           onkeypress="return IsNumeric(event);" ondrop="return false;"
                                           onpaste="return false;">
                                </div>
                                <div class="uk-input-group">
                                    <span class="uk-input-group-addon">Amount Due</span>
                                    <input type="text" value="<?php echo $invoices_due_amount; ?>"
                                           class="md-input amountDue" id="amountDue" name="invoices_due_amount"
                                           placeholder="Amount Due" onkeypress="return IsNumeric(event);"
                                           ondrop="return false;" onpaste="return false;" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="uk-grid" data-uk-grid-margin>
                            <div class="uk-width-1-1">
                                <div class="uk-form-row">
                                    <label>Comments</label>
                                    <textarea cols="30" rows="4" name="invoices_comment"
                                              class="md-input"><?php echo $invoices_comment; ?></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="uk-grid" data-uk-grid-margin>
                            <div class="uk-width-1-1">
                                <input type="hidden" name="invoices_id" value="<?php echo $invoices_id; ?>">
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