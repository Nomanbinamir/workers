<?php
require_once("includes/classes/employer.class.php");
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
    $employer           = new Employer();
    $message            = "";
    $emp_id             = "";
    $emp_name           = "";
    $emp_contact_person = "";
    $emp_mobile         = "";
    $emp_phone          = "";
    $emp_address        = "";
    $emp_site           = "";
    $emp_email          = "";
    $emp_password       = "";
    $emp_status         = "";
    $id                 = (isset ($_GET['emp_id']) ? $_GET['emp_id'] : "");
    if ($id !== "")
    {
        $result = $employer->get_emp_by_id ($id);
        if ($result !== false)
        {
            foreach ($result as $key => $row)
            {
                $emp_id             = $row['emp_id'];
                $emp_name           = $row['emp_name'];
                $emp_contact_person = $row['emp_contact_person'];
                $emp_invoice_info   = $row['emp_invoice_info'];
                $emp_mobile         = $row['emp_mobile'];
                $emp_phone          = $row['emp_phone'];
                $emp_address        = $row['emp_address'];
                $emp_site           = $row['emp_site'];
                $emp_email          = $row['emp_email'];
                $emp_password       = htmlentities (base64_decode ($row['emp_password']));
                $emp_status         = $row['emp_status'];
            }
        }
    }
    if (isset ($_POST['save_emp']))
    {
        $emp_id             = $_POST['emp_id'];
        $emp_name           = $_POST['emp_name'];
        $emp_contact_person = $_POST['emp_contact_person'];
        $emp_invoice_info   = $_POST['emp_invoice_info'];
        $emp_mobile         = $_POST['emp_mobile'];
        $emp_phone          = $_POST['emp_phone'];
        $emp_address        = $_POST['emp_address'];
        $emp_site           = $_POST['emp_site'];
        $emp_email          = strtolower ($_POST['emp_email']);
        $emp_password       = base64_encode ($_POST['emp_password']);
        $emp_status         = $_POST['emp_status'];

        if ($employer->update_employer ($emp_id, $emp_name, $emp_contact_person, $emp_mobile, $emp_phone, $emp_address, $emp_site, $emp_email, $emp_password, $emp_status,$emp_invoice_info))
        {
            $message = show_success_msg ("Data Updated Successfully", "view_employer.php");
        }
        else
        {
            $message = show_error_msg ("Error Occured. Please Try Again");
        }
    }
    ?>
    <!doctype html>
    <!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
    <!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
        <head>
            <?php
            $title = "Edit Employer";
            include_once("head_file.php");
            ?>
        </head>
        <body class="sidebar_main_open">
            <!-- main header -->
            <?php require_once("includes/header.php");?>
            <!-- main header end -->

            <!-- main sidebar -->
            <?php require_once("includes/sidebar.php");?>
            <!-- main sidebar end -->

            <div id="page_content">
                <div id="page_content_inner">
                    <h3 class="heading_b uk-margin-bottom">Edit Employer Details</h3>
                    <div class="uk-grid" data-uk-grid-margin>
                        <div class="uk-width-medium-1-2">
                            <!-- Messages -->
                            <?php echo $message;?>
                            <!-- Messages -->
                            <div class="md-card">
                                <div class="md-card-content">
                                    <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF;?>" method="POST">
                                        <div class="uk-form-row">
                                            <label for="emp_name"> Name <span class="req">*</span></label>
                                            <input type="text" name="emp_name" value="<?php echo $emp_name;?>" required class="md-input" />
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_contact_person">Contact Person <span class="req">*</span></label>
                                            <input type="text" name="emp_contact_person" value="<?php echo $emp_contact_person;?>" required class="md-input" />
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_mobile"> Mobile# <span class="req">*</span></label>
                                            <input type="text" name="emp_mobile" value="<?php echo $emp_mobile;?>" required class="md-input" data-parsley-type="number" />
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_phone"> Telephone# <span class="req">*</span></label>
                                            <input type="text" name="emp_phone" value="<?php echo $emp_phone;?>" required class="md-input" data-parsley-type="number" />
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_address"> Address <span class="req">*</span></label>
                                            <textarea name="emp_address" required class="md-input" /><?php echo $emp_address;?></textarea>
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_site"> Website <span class="req">*</span></label>
                                            <input  name="emp_site" value="<?php echo $emp_site;?>" required class="md-input" />
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_site"> Invoice Info <span class="req">*</span></label>
                                            <textarea  name="emp_invoice_info" required class="md-input" 
                                                       /><?php echo  str_replace('<br />', '', $emp_invoice_info);?></textarea>
                                        </div>			<div class="uk-form-row">
                                            <label for="emp_email"> Email <span class="req">*</span></label>
                                            <input type="email" name="emp_email" value="<?php echo $emp_email;?>"
                                                   required class="md-input" readonly />
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_password"> Password <span class="req">*</span></label>
                                            <input type="text" name="emp_password" required value="<?php echo $emp_password;?>"
                                                   class="md-input" data-parsley-minlength="6" />
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_status"> Login Status <span class="req">*</span></label>
                                            <select name="emp_status" class="select_custom" required>
                                                <option value="">--Select--</option>
                                                <option value="1" <?php echo ($emp_status == 1) ? "selected" : "";?>>Active</option>
                                                <option value="0" <?php echo ($emp_status == 0) ? "selected" : "";?>>Inactive</option>
                                            </select>
                                        </div>
                                        <div class="uk-form-row">
                                            <input type="hidden" name="emp_id" value="<?php echo $emp_id;?>">
                                            <button type="submit" name="save_emp" value="save_emp" class="md-btn md-btn-primary">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <?php include_once("footer_script.php");?>

            <!-- page specific plugins -->
            <!-- parsley (validation) -->
            <script>
                // load parsley config (altair_admin_common.js)
                altair_forms.parsley_validation_config();
            </script>
            <script src="bower_components/parsleyjs/dist/parsley.min.js"></script>

            <!--  forms_validation functions -->
            <script src="assets/js/pages/forms_validation.min.js"></script>

        </body>
    </html>
    <?php
}
else
{
    header ("location: index.php");
}
?>