<?php
require_once("includes/classes/candidate.class.php");
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
    $candidate = new Candidate();
    $message   = "";
    $id        = (isset ($_GET['cand_id']) ? $_GET['cand_id'] : "");
    if ($id !== "")
    {
        $result = $candidate->get_cand_by_id ($id);
        if ($result !== false)
        {
            foreach ($result as $key => $row)
            {
                $cand_id      = $row['cand_id'];
                $cand_prev_cv = $row['cand_cv_upload'];
                $cand_prev_pic = $row['cand_pic_upload'];
            }
        }
    }
    if (isset ($_POST['save_cv']))
    {
        $cand_id        = $_POST['cand_id'];
        $cand_prev_cv   = $_POST['cand_prev_cv'];
        $cand_cv        = $_FILES['cand_cv']['name'];
        $cand_cv_upload = $_FILES['cand_cv']['tmp_name'];
        $cv_type        = pathinfo ($cand_cv, PATHINFO_EXTENSION);
        if ($cv_type !== "doc" && $cv_type !== "DOC" && $cv_type !== "docx" && $cv_type !== "DOCX" && $cv_type !== "pdf" && $cv_type !== "PDF")
        {
            $message = show_error_msg ("Please upload only doc/docx/pdf");
        }
        else
        {
            if ($candidate->update_candidate_cv ($cand_id, $cand_prev_cv, $cand_cv_upload, $cv_type))
            {
                $message = show_success_msg ("Data Updated Successfully", "view_candidate.php");
            }
            else
            {
                $message = show_error_msg ("Error Occured. Please Try Again");
            }
        }
    }
    
    if (isset ($_POST['save_pic']))
    {
        $cand_id        = $_POST['cand_id'];
        $cand_prev_pic   = $_POST['cand_prev_pic'];
        $cand_pic        = $_FILES['cand_pic']['name'];
        $cand_pic_upload = $_FILES['cand_pic']['tmp_name'];
        $pic_type        = pathinfo ($cand_pic, PATHINFO_EXTENSION);
        if ($pic_type !== "jpeg" && $pic_type !== "JPEG" && $pic_type !== "png" && $pic_type !== "PNG" && $pic_type !== "png" && $pic_type !== "jpg" && $pic_type !== "JPG")
        {
            $message = show_error_msg ("Please upload only doc/docx/pdf");
        }
        else
        {
            if ($candidate->update_candidate_pic ($cand_id, $cand_prev_pic, $cand_pic_upload, $pic_type))
            {
                $message = show_success_msg ("Data Updated Successfully", "view_candidate.php");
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
            $title = "Update Candidate CV";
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
                    <h3 class="heading_b uk-margin-bottom">Update Candidate CV</h3>
                    <div class="uk-grid" data-uk-grid-margin>
                        <div class="uk-width-medium-1-2">
                            <!-- Messages -->
    <?php echo $message;?>
                            <!-- Messages -->
                            <div class="md-card">
                                <div class="md-card-content">
                                    <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF;?>" method="POST" enctype="multipart/form-data">
                                        <div class="uk-form-row">
                                            <label for="cand_cv"> Upload CV (doc/docx/pdf) <span class="req">*</span></label>
                                            <input type="file" name="cand_cv" required style="display:block; margin-top: 15px;" />
                                        </div>
                                        <div class="uk-form-row">
                                            <input type="hidden" name="cand_id" value="<?php echo $id;?>">
                                            <input type="hidden" name="cand_prev_cv" value="<?php echo $cand_prev_cv;?>">
                                            <button type="submit" name="save_cv" value="save_cv" class="md-btn md-btn-primary">Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
<!--                            <div class="md-card">
                                <div class="md-card-content">
                                    <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF;?>"
                                          method="POST" enctype="multipart/form-data">
                                        <div class="uk-form-row">
                                            <label for="cand_pic"> Upload Profile picture (gif/jpeg/png) <span class="req">*</span></label>
                                        </div>
                                        <div class="uk-form-row">
                                            <img src="<?php echo $cand_prev_pic;?>" height="100px" width="100px" />
                                        </div>
                                        <div class="uk-form-row">
                                            <input type="file" name="cand_pic" required style="display:block; margin-top: 15px;" />
                                        </div>
                                        <div class="uk-form-row">
                                            <input type="hidden" name="cand_id" value="<?php echo $id;?>">
                                            <input type="hidden" name="cand_prev_pic" value="<?php echo $cand_prev_pic;?>">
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