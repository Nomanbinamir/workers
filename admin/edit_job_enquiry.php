<?php
require_once("includes/classes/agency.class.php");
require_once("includes/classes/job_enquiry.class.php");
require_once("includes/classes/employer.class.php");
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
    $message         = "";
    $enquiry         = new Enquiry();
    $enquiry_id      = "";
    $agency_id       = "";
    $job_emp         = "";
    $job_title       = "";
    $job_collar      = "";
    $job_skill       = "";
    $job_expr        = "";
    $job_loc         = "";
    $job_total       = "";
    $job_desig       = "";
    $job_timing      = "";
    $job_salary      = "";
    $job_detail      = "";
    $job_post_date   = "";
    $job_expiry_date = "";
    $job_emp_visa    = "";
    $job_status      = "";
    $id              = (isset ($_GET['enquiry_id']) ? $_GET['enquiry_id'] : "");
    if ($id !== "")
    {
        $result = $enquiry->get_enquiries_by_id ($id);
        if ($result !== false)
        {
            foreach ($result as $key => $row)
            {
                $enquiry_id      = $row['agency_job_id'];
                $agency_id       = $row['job_agency_id'];
                $job_emp         = $row['job_employer'];
                $job_title       = $row['job_title'];
                $job_collar      = $row['job_collar'];
                $job_skill       = $row['job_skill'];
                $job_expr        = $row['job_exp_req'];
                $job_loc         = $row['job_location'];
                $job_total       = $row['job_tot_pos'];
                $job_desig       = $row['job_desig'];
                $job_timing      = $row['job_timing'];
                $job_salary      = $row['job_salary'];
                $job_detail      = $row['job_details'];
                $job_expiry_date = date ("d-m-Y", strtotime ($row['job_expiry_date']));
                $job_emp_visa    = $row['job_emp_visa'];
                $job_status      = $row['job_status'];
            }
        }
    }
    $employer = new Employer();
    $emp_data = "";
    $result   = $employer->get_all_employers ();
    if ($result !== false)
    {
        foreach ($result as $key => $row)
        {
            if ($row['emp_id'] == $job_emp)
            {
                $emp_data .= '<option value="' . $row['emp_id'] . '" selected>' . $row['emp_name'] . '</option>';
            }
            else
            {
                $emp_data .= '<option value="' . $row['emp_id'] . '">' . $row['emp_name'] . '</option>';
            }
        }
    }
    $agency      = new Agency();
    $agency_data = "";
    $result      = $agency->get_all_agencies ();
    if ($result !== false)
    {
        foreach ($result as $key => $row)
        {
            if ($row['agency_id'] == $agency_id)
            {
                $agency_data .= '<option value="' . $row['agency_id'] . '" selected>' . $row['agency_name'] . '</option>';
            }
            else
            {
                $agency_data .= '<option value="' . $row['agency_id'] . '">' . $row['agency_name'] . '</option>';
            }
        }
    }
    if (isset ($_POST['save_job']))
    {
        $enquiry_id = $_POST['enquiry_id'];
        $job_agency = $_POST['job_agency'];
        $job_emp    = $_POST['job_emp'];
        $job_title  = $_POST['job_title'];
        $job_collar = $_POST['job_collar'];
        $job_skill  = (isset ($_POST['job_skill']) ? $_POST['job_skill'] : "");
        $job_expr   = $_POST['job_expr'];
        $job_loc    = $_POST['job_loc'];

        $job_total     = '';
        //$job_total     = $_POST['job_total'];
        $job_desig     = $_POST['job_desig'];
        $job_timing    = '';
//	$job_timing = $_POST['job_timing'];
        $job_salary    = $_POST['job_salary'];
        $job_detail    = $_POST['job_detail'];
        $job_post_date = date ("Y-m-d", time ());
        $job_expiry    = date ("Y-m-d", strtotime ($_POST['job_expiry']));
        $job_emp_visa  = $_POST['job_emp_visa'];
        $job_status    = $_POST['job_status'];

        if ($enquiry->update_enquiry ($enquiry_id, $job_agency, $job_emp, $job_title, $job_collar, $job_skill, $job_expr, $job_loc, $job_total, $job_desig, $job_timing, $job_salary, $job_detail, $job_expiry, $job_emp_visa, $job_status))
        {
            $message = show_success_msg ("Data Updated Successfully", "view_job_enquiry.php");
        }
        else
        {
            $message = show_error_msg ("Error Occured. Please Try Again", PHP_SELF . "?enquiry_id=" . $_POST['enquiry_id']);
        }
    }
    ?>
    <!doctype html>
    <!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
    <!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
        <head>
    <?php
    $title = "Edit Enquiry";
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
                    <h3 class="heading_b uk-margin-bottom">Edit Enquiry Details</h3>
                    <div class="uk-grid" data-uk-grid-margin>
                        <div class="uk-width-medium-1-2">
                            <!-- Messages -->
    <?php echo $message;?>
                            <!-- Messages -->
                            <div class="md-card">
                                <div class="md-card-content">
                                    <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF;?>" method="POST">
                                        <div class="uk-form-row">
                                            <label for="job_agency"> Agency Name <span class="req">*</span></label>
                                            <select name="job_agency" class="select_custom" required>
                                                <option value="">--Select--</option>
    <?php echo $agency_data;?>
                                            </select>
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="job_emp"> Employer Name <span class="req">*</span></label>
                                            <select name="job_emp" class="select_custom" required>
                                                <option value="">--Select--</option>
    <?php echo $emp_data;?>
                                            </select>
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="job_title"> Job Postion <span class="req">*</span></label>
                                            <input type="text" name="job_title" value="<?php echo $job_title;?>" required class="md-input" />
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="job_collar"> Category <span class="req">*</span></label>
                                            <select name="job_collar" id="job_collar" class="select_custom" required>
                                                <option value="">--Select--</option>
                                                <option value="Blue Collar" <?php echo (($job_collar == "Blue Collar") ? "selected" : "");?>>Blue Collar</option>
                                                <option value="White Collar" <?php echo (($job_collar == "White Collar") ? "selected" : "");?>>White Collar</option>
                                            </select>
                                        </div>
                                        <div class="uk-form-row" id="skill_status" style='<?php echo (($job_collar == "Blue Collar") ? "display: block;" : "display: none;");?>'>
                                            <label for="job_skill"> Skill Status <span class="req">*</span></label>
                                            <select name="job_skill" id="job_skill" class="select_custom">
                                                <option value="">--Select--</option>
                                                <option value="Skilled" <?php echo (($job_skill == "Skilled") ? "selected" : "");?>>Skilled</option>
                                                <option value="Un Skilled" <?php echo (($job_skill == "Un Skilled") ? "selected" : "");?>>Un Skilled</option>
                                            </select>
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="job_desig"> Competencies <span class="req">*</span></label>
                                            <input type="text" name="job_desig" value="<?php echo $job_desig;?>" required class="md-input" />
                                        </div>
                                        <!--								<div class="uk-form-row">
                                                                            <label for="job_total"> Total Positions <span class="req">*</span></label>
                                                                            <input type="number" name="job_total" value="<?php echo $job_total;?>" required class="md-input" />
                                                                        </div>-->
                                        <div class="uk-form-row">
                                            <label for="job_loc"> Location <span class="req">*</span></label>
                                            <input type="text" name="job_loc" value="<?php echo $job_loc;?>" required class="md-input" />
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="job_expr"> Experience Required <span class="req">*</span></label>
                                            <input type="text" name="job_expr" value="<?php echo $job_expr;?>" required class="md-input" />
                                        </div>
                                        <!--								<div class="uk-form-row">
                                                                            <label for="job_timing"> Timing <span class="req">*</span></label>
                                                                            <input type="text" name="job_timing" value="<?php echo $job_timing;?>" required class="md-input" />
                                                                        </div>-->
                                        <div class="uk-form-row">
                                            <label for="job_salary"> Package Range <span class="req">*</span></label>
                                            <input type="number" name="job_salary" value="<?php echo $job_salary;?>" required class="md-input" />
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="job_detail"> Details <span class="req">*</span></label>
                                            <textarea name="job_detail" required class="md-input" /><?php echo $job_detail;?></textarea>
                                        </div>
                                        <div class="uk-form-row">
                                            <div class="uk-input-group">
                                                <label for="job_expiry"> Date Of Expiry <span class="req">*</span></label>
                                                <input class="md-input" type="text" id="job_expiry" name="job_expiry" data-uk-datepicker="{format:'DD-MM-YYYY'}" required value="<?php echo $job_expiry_date;?>" />
                                                <span class="uk-input-group-addon"><i class="uk-input-group-icon uk-icon-calendar"></i></span>
                                            </div>
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="job_emp_visa"> Employment Visa <span class="req">*</span></label>
                                            <select name="job_emp_visa" class="select_custom" required>
                                                <option value="">--Select--</option>
                                                <option value="Visa Provided" <?php echo ($job_emp_visa == "Visa Provided" ? "selected" : "");?>>Visa Provided</option>
                                                <option value="No Visa Provided" <?php echo ($job_emp_visa == "No Visa Provided" ? "selected" : "");?>>No Visa Provided</option>
                                            </select>
                                        </div>
                                        <div class="uk-form-row">
                                            <label for="job_status"> Enquiry Status <span class="req">*</span></label>
                                            <select name="job_status" class="select_custom" required>
                                                <option value="">--Select--</option>
                                                <option value="1" <?php echo ($job_status == 1 ? "selected" : "");?>>Active</option>
                                                <option value="0" <?php echo ($job_status == 0 ? "selected" : "");?>>Suspended</option>
                                            </select>
                                        </div>
                                        <div class="uk-form-row">
                                            <input type="hidden" name="enquiry_id" value="<?php echo $enquiry_id;?>">
                                            <button type="submit" name="save_job" id="save_job" value="save" class="md-btn md-btn-primary">Save</button>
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

            <script>
                $('#job_collar').on("change", function () {
                    if ($(this).val() == "Blue Collar")
                    {
                        $('#skill_status').css('display', 'block');
                        $('#job_skill').prop('required', true);
                    } else
                    {
                        $('#skill_status').css('display', 'none');
                        $('#job_skill').prop('required', false);
                    }
                });
            </script>

        </body>
    </html>
    <?php
}
else
{
    header ("location: index.php");
}
?>