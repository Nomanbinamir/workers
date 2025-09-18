<?php
require_once("includes/classes/employer.class.php");
require_once("includes/classes/contact.class.php");
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
    $employer = new Employer();
    $message  = "";
    if (isset ($_POST['save_emp']))
    {
        $emp_name           = $_POST['emp_name'];
        $emp_contact_person = $_POST['emp_contact_person'];
        $emp_mobile         = $_POST['emp_mobile'];
        $emp_phone          = $_POST['emp_phone'];
        $emp_address        = $_POST['emp_address'];
        $emp_site           = $_POST['emp_site'];
        $emp_invoice_info           = $_POST['emp_invoice_info'];
        $emp_email          = strtolower ($_POST['emp_email']);
        $emp_password       = base64_encode ($_POST['emp_password']);
        $emp_status         = $_POST['emp_status'];


        
        $emp_pic        = $_FILES['emp_pic']['name'];
        $emp_pic_upload = $_FILES['emp_pic']['tmp_name'];
        $emp_pic_type   = pathinfo ($emp_pic, PATHINFO_EXTENSION);

        $emp_trade_upload_path = "";

        $emp_trade        = $_FILES['emp_trade']['name'];
        $emp_trade_upload = $_FILES['emp_trade']['tmp_name'];
        $emp_trade_type   = pathinfo ($emp_trade, PATHINFO_EXTENSION);

        if ($emp_trade_type !== "doc" && $emp_trade_type !== "DOC" && $emp_trade_type !== "docx" && $emp_trade_type !== "DOCX" && $emp_trade_type !== "pdf" && $emp_trade_type !== "PDF")
        {
            $message = show_error_msg ("Please upload only doc/docx/pdf");
        }
        else if ($emp_pic_type !== "jpeg" && $emp_pic_type !== "JPEG" && $emp_pic_type !== "png" && $emp_pic_type !== "PNG" && $emp_pic_type !== "png" && $emp_pic_type !== "jpg" && $emp_pic_type !== "JPG")
        {
            $message = show_error_msg ("Please upload only jpg/jpeg/png/gif");
        }
        else
        {
            $contact = new Contact();
            $contact_email = $contact->get_all_contact();
            $contact_email = $contact_email[0]['contact_email'];
            $result = $employer->add_new_emp ($emp_name, $emp_contact_person, $emp_mobile, $emp_phone, $emp_address, $emp_site, $emp_email, $emp_password, $emp_status, $emp_trade_upload_path, $emp_trade_type, $emp_trade_upload, $emp_pic_type, $emp_pic_upload,$emp_invoice_info,$contact_email);
            if ($result !== true)
            {
                if ($result == "email_error")
                {
                    $message = show_error_msg ("Error Occured. Email already exists. Please enter another email id");
                }
                else
                {
                    $message = show_error_msg ("Error Occured. Please try again.");
                }
            }
            else
            {
                $message = show_success_msg ("Data Inserted Successfully ");
            }
        }
    }
    ?>
    <!doctype html>
    <!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
    <!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
        <head>
    <?php
    $title = "Add Employer";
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
                    <h3 class="heading_b uk-margin-bottom">Add New Employer</h3>
                    <div class="uk-grid" data-uk-grid-margin="">
                        <div class="uk-width-medium-1-2">
                            <!-- Messages -->
    <?php echo $message;?>
                            <!-- Messages -->
                            <div class="md-card">
                                <div class="md-card-content">
                                    <form enctype="multipart/form-data" id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF;?>" method="POST">
                                        <div class="uk-form-row">
                                            <label for="emp_name"> Name <span class="req">*</span></label>
                                            <input type="text" name="emp_name" required autofocus class="md-input" />
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_contact_person"> Contact Person <span class="req">*</span></label>
                                            <input type="text" name="emp_contact_person" required autofocus class="md-input"/>
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_mobile"> Mobile# <span class="req">*</span></label>
                                            <input type="text" name="emp_mobile" data-parsley-type="number" required class="md-input" />
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_phone"> Telephone# <span class="req">*</span></label>
                                            <input type="text" name="emp_phone" required class="md-input" data-parsley-type="number" />
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_address"> Address <span class="req">*</span></label>
                                            <textarea name="emp_address" required class="md-input" /></textarea>
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_site"> Website <span class="req">*</span></label>
                                            <input type="url" name="emp_site" required class="md-input" value="http://" />
                                        </div>
                                        
                                        <div class="uk-form-row">
                                            <label for="emp_site"> Invoice Info <span class="req">*</span></label>
                                            <textarea  name="emp_invoice_info" required class="md-input" value="" /></textarea>
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_email"> Email <span class="req">*</span></label>
                                            <input type="email" name="emp_email" id="emp_email" required class="md-input" />
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_password"> Password <span class="req">*</span></label>
                                            <input type="text" name="emp_password" required class="md-input" data-parsley-minlength="6" />
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_trade"> Upload Trade License (doc/docx/pdf) <span class="req">*</span></label>
                                            <input type="file" name="emp_trade" required />
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="emp_trade"> Upload Logo (png/jpeg/gif) <span class="req">*</span></label>
                                            <input type="file" name="emp_pic" required />
                                        </div>
                                       
                                        
                                        <div class="uk-form-row">
                                            <label for="emp_status"> Login Status <span class="req">*</span></label>
                                            <select name="emp_status" class="select_custom" required>
                                                <option value="">--Select--</option>
                                                <option value="1">Active</option>
                                                <option value="0">Suspended</option>
                                            </select>
                                        </div>
                                        <div class="uk-form-row">
                                            <button type="submit" name="save_emp" id="save_emp" value="save" class="md-btn md-btn-primary">Save</button>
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