<?php
require_once("includes/classes/employer.class.php");
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
    $employer = new Employer();
    $message  = "";
    $id       = (isset ($_GET['emp_id']) ? $_GET['emp_id'] : "");
    if ($id !== "")
    {
        $result = $employer->get_emp_by_id ($id);
        if ($result !== false)
        {
            foreach ($result as $key => $row)
            {
                $emp_id         = $row['emp_id'];
                $emp_prev_trade = $row['emp_trade_upload'];
                $emp_prev_pic = $row['emp_pic_upload'];
            }
        }
    }
    
    if (isset ($_POST['save_pic']))
    {
        $emp_id           = $_POST['emp_id'];
        $emp_prev_pic   = $_POST['emp_prev_pic'];
        $emp_pic        = $_FILES['emp_pic']['name'];
        $emp_pic_upload = $_FILES['emp_pic']['tmp_name'];
        $emp_pic_type   = pathinfo ($emp_pic, PATHINFO_EXTENSION);
        if ($emp_pic_type !== "jpeg" && $emp_pic_type !== "JPEG" && $emp_pic_type !== "png" && $emp_pic_type !== "PNG" && $emp_pic_type !== "png" && $emp_pic_type !== "jpg" && $emp_pic_type !== "JPG")
        {
            $message = show_error_msg ("Please upload only jpg/jpeg/png/gif");
        }
        else
        {
            if ($employer->update_employer_pic ($emp_id, $emp_prev_pic, $emp_pic_upload, $emp_pic_type))
            {
                $message = show_success_msg ("Data Updated Successfully", "view_employer.php");
            }
            else
            {
                $message = show_error_msg ("Error Occured. Please Try Again");
            }
        }
    }
    if (isset ($_POST['save_cv']))
    {
        $emp_id           = $_POST['emp_id'];
        $emp_prev_trade   = $_POST['emp_prev_trade'];
        $emp_trade        = $_FILES['emp_trade']['name'];
        $emp_trade_upload = $_FILES['emp_trade']['tmp_name'];
        $emp_trade_type   = pathinfo ($emp_trade, PATHINFO_EXTENSION);
        if ($emp_trade_type !== "doc" && $emp_trade_type !== "DOC" && $emp_trade_type !== "docx" && $emp_trade_type !== "DOCX" && $emp_trade_type !== "pdf" && $emp_trade_type !== "PDF")
        {
            $message = show_error_msg ("Please upload only doc/docx/pdf");
        }
        else
        {
            if ($employer->update_employer_trade ($emp_id, $emp_prev_trade, $emp_trade_upload, $emp_trade_type))
            {
                $message = show_success_msg ("Data Updated Successfully", "view_employer.php");
            }
            else
            {
                $message = show_error_msg ("Error Occured. Please Try Again");
            }
        }
    }
    ?>
    <!doctype html>
    <!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
    <!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
        <head>
            <?php
            $title = "Update employer CV";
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
                    <h3 class="heading_b uk-margin-bottom">Update Employer Trade License</h3>
                    <div class="uk-grid" data-uk-grid-margin>
                        <div class="uk-width-medium-1-2">
                            <!-- Messages -->
                            <?php echo $message;?>
                            <!-- Messages -->
                            <div class="md-card">
                                <div class="md-card-content">
                                    <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF;?>" method="POST" enctype="multipart/form-data">
                                        <div class="uk-form-row">
                                            <label for="emp_trade"> Upload Trade License (doc/docx/pdf) <span class="req">*</span></label>
                                            <input type="file" name="emp_trade" required style="display:block; margin-top: 15px;" />
                                        </div>
                                        <div class="uk-form-row">
                                            <input type="hidden" name="emp_id" value="<?php echo $id;?>">
                                            <input type="hidden" name="emp_prev_trade" value="<?php echo $emp_prev_trade;?>">
                                            <button type="submit" name="save_cv" value="save_cv" class="md-btn md-btn-primary">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            
<!--                             <div class="md-card">
                                <div class="md-card-content">
                                    <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF;?>"
                                          method="POST" enctype="multipart/form-data">
                                        <div class="uk-form-row">
                                            <label for="emp_trade"> Upload Profile picture (gif/jpeg/png) <span class="req">*</span></label>
                                        </div>
                                        <div class="uk-form-row">
                                            <img src="<?php echo $emp_prev_pic;?>" height="100px" width="100px" />
                                        </div>
                                        <div class="uk-form-row">
                                            <input type="file" name="emp_pic" required style="display:block; margin-top: 15px;" />
                                        </div>
                                        <div class="uk-form-row">
                                            <input type="hidden" name="emp_id" value="<?php echo $id;?>">
                                            <input type="hidden" name="emp_prev_pic" value="<?php echo $emp_prev_pic;?>">
                                            <button type="submit" name="save_pic" value="save_pic" class="md-btn md-btn-primary">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>-->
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