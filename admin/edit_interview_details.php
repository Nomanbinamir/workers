<?php
require_once("includes/classes/interview.class.php");
include_once("includes/classes/regd_applicant.class.php");

if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
    $data      = "";
    $message   = "";
    $interview_comments = '';
    $int_id    = (isset ($_GET['int_id']) ? $_GET['int_id'] : "");
    $interview = new Interview();
    if ($int_id !== "")
    {
        $result = $interview->get_interview_by_id ($int_id);
        foreach ($result as $key => $row)
        {

            // Registered Applicants
            if ($row['application_type'] == "regd")
            {
                $regd_applicant = new RegisteredApplicant();
                $result_regd    = $regd_applicant->get_recd_specific_employee ($row['candidate_id'], $row['application_id']);
                foreach ($result_regd as $key => $row_regd)
                {
                    $interview_comments = $row['interview_comments'];
                    $applicant_status   = $row['applicant_status'];
                    $cand_email         = $row_regd['cand_email'];
                    $cand_name          = $row_regd['cand_name'];
                    $cand_name_last     = $row_regd['cand_name_last'];
                    $cand_mobile        = $row_regd['cand_mobile'];
                    $company            = $row_regd['emp_name'];
                    $position           = $row_regd['job_title'];
                    $data               = '<tr>
							<td colspan="4" style="font-size: 16px; font-weight: bold; text-align:center; background-color: #1976d2; color: #fff;"><strong>Interviewer Details</strong></td>
						</tr>
						<tr>
							<td><strong>Interviewer Name</strong></td>
							<td>' . $row['interview_pers_name'] . '</td>
							<td><strong>Interview Date - Start Time / End Time</strong></td>
							<td>' . date ("d-m-Y", strtotime ($row['interview_date'])) . ' - ' . date ("h:i A", strtotime ($row['interview_start_time'])) . ' / ' . date ("h:i A", strtotime ($row['interview_end_time'])) . '</td>
						</tr>
						<tr>
							<td colspan="4" style="font-size: 16px; font-weight: bold; text-align:center; background-color: #1976d2; color: #fff;"><strong>Applicant Details</strong></td>
						</tr>
						<tr>
							<td><strong>Type</strong></td>
							<td>Registered Applicant</td>
							<td><strong>Name</strong></td>
							<td>' . $row_regd['cand_name'] . '</td>
						</tr>
						<tr>
							<td><strong>Gender</strong></td>
							<td>' . (($row_regd['cand_gender'] == "M") ? "Male" : "Female") . '</td>
							<td><strong>DOB</strong></td>
							<td>' . date ("d-m-Y", strtotime ($row_regd['cand_dob'])) . '</td>
						</tr>
						<tr>
							<td><strong>Education</strong></td>
							<td>' . $row_regd['cand_edu'] . '</td>
							<td><strong>Industry</strong></td>
							<td>' . $row_regd['cat_name'] . '</td>
						</tr>
					
						<tr>
							<td><strong>Speciality</strong></td>
							<td>' . $row_regd['cand_spec'] . '</td>
							<td><strong>Experience</strong></td>
							<td>' . $row_regd['cand_exp'] . '</td>
						</tr>
						<tr>
							<td><strong>Nationality</strong></td>
							<td>' . $row_regd['country_name'] . '</td>
							<td><strong>Mobile#</strong></td>
							<td>' . $row_regd['cand_mobile'] . '</td>
						</tr>
						<tr>
							<td><strong>Telephone#</strong></td>
							<td>' . $row_regd['cand_phone'] . '</td>
							<td><strong>Email</strong></td>
							<td>' . $row_regd['cand_email'] . '</td>
						</tr>
						<tr>
							<td><strong>Address</strong></td>
							<td colspan="3">' . $row_regd['cand_address'] . '</td>
						</tr>
						<tr>
							<td><strong>CV</strong></td>
							<td colspan="3"><a href="' . $row_regd['cand_cv_upload'] . '" target="_blank"><strong>View / Download CV</strong></a></td>
						</tr>
						<tr>
							<td colspan="4" style="font-size: 16px; font-weight: bold; text-align:center; background-color: #1976d2; color: #fff;"><strong>Employer Details</strong></td>
						</tr>
						<tr>
							<td><strong>Name</strong></td>
							<td>' . $row_regd['emp_name'] . '</td>
							<td><strong>Mobile</strong></td>
							<td>' . $row_regd['emp_mobile'] . '</td>
						</tr>
						<tr>
							<td><strong>Telephone#</strong></td>
							<td>' . $row_regd['emp_phone'] . '</td>
							<td><strong>Email</strong></td>
							<td>' . $row_regd['emp_email'] . '</td>
						</tr>
						<tr>
							<td><strong>website</strong></td>
							<td>' . $row_regd['emp_site'] . '</td>
							<td><strong>Address</strong></td>
							<td>' . $row_regd['emp_address'] . '</td>
						</tr>
						<tr>
							<td colspan="4" style="font-size: 16px; font-weight: bold; text-align:center; background-color: #1976d2; color: #fff;"><strong>Job Details</strong></td>
						</tr>
						<tr>
							<td><strong>Job Position</strong></td>
							<td>' . $row_regd['job_title'] . '</td>
							<td><strong>Competencies</strong></td>
							<td>' . $row_regd['job_desig'] . '</td>
						</tr>
						<tr>
							
							<td><strong>Location</strong></td>
							<td>' . $row_regd['job_location'] . '</td>
						
							<td><strong>Experience</strong></td>
							<td>' . $row_regd['job_exp_req'] . '</td>
							
						</tr>
						<tr>
							<td><strong>Package Range</strong></td>
							<td>' . $row_regd['job_salary'] . '</td>
							<td><strong>Details</strong></td>
							<td>' . $row_regd['job_details'] . '</td>
						</tr>';


//				<td><strong>Total Positions</strong></td>
//							<td>'.$row_regd['job_tot_pos'].'</td>
//                                <td><strong>Timing</strong></td>
//							<td>'.$row_regd['job_timing'].'</td>
                }
            }
        }
    }
    if (isset ($_POST['save_interview']))
    {
        $int_id         = $_POST['int_id'];
        $app_status     = $_POST['app_status'];
        $int_comments   = $_POST['int_comments'];
        // for email
        $cand_mobile    = $_POST['cand_mobile'];
        $cand_name      = $_POST['cand_name'];
        $cand_name_last = $_POST['cand_name_last'];
        $email          = $_POST['cand_email'];
        $company        = $_POST['company'];
        $position       = $_POST['position'];
        $message        = '';

        if ($app_status == 'accepted')
        {
            $message.= 'Congratulations! We are pleased to inform that you have been selected for the ' . $position . ' position with ' . $company . ' Company. We wish you a successful journey ahead';
        }

        if ($app_status == 'rejected')
        {
            $message.= 'Dear  ' . $cand_name . ' ' . $cand_name_last . ',
                    Candidates have been finalised for the interview for the ' . $position . ' vacancy that you had applied with ' . $company . '. 
                    Unfortunately, on this occasion, you could not be short listed. But this should not stop you from applying. 
                    Keep the hunt on, your next job is right there. Meanwhile, your details are registered with us, 
                    we will consider your skills and experience for any matching opportunity.
                    Once again, we would like to thank you for applying.';
        }


        if ($interview->update_interview_status ($int_id, $app_status, $int_comments, $email, $cand_mobile, $message))
        {
            $message = show_success_msg ("Data Inserted Successfully. ", "dashboard.php");
        }
        else
        {
            $message = show_error_msg ("Error Occured. Please try again.", "take_interview.php?int_id=" . $_POST['int_id']);
        }
    }
    ?>
    <!doctype html>
    <!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
    <!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
        <head>
            <?php
            $title = "Candidate Interview Details";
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
                    <h3 class="heading_b uk-margin-bottom">Take Candidate Interview</h3>
                    <div class="uk-grid" data-uk-grid-margin="">
                        <div class="uk-width-medium-1-1">
                            <!-- Messages -->
    <?php echo $message;?>
                            <!-- Messages -->
                            <div class="md-card uk-margin-medium-bottom">
                                <div class="md-card-content">
                                    <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF;?>" method="POST">
                                        <div class="uk-overflow-container">
                                            <table class="uk-table uk-table-hover">
                                                <tbody>
    <?php echo $data;?>
                                                    <tr>
                                                        <td colspan="4" style="font-size: 16px; font-weight: bold; text-align:center; background-color: #19776C; color: #fff;"><strong>Interview Status</strong></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Applicant Status</strong></td>
                                                        <td colspan="2">
                                                            <select name="app_status" class="select_custom" required>
                                                                <option value="">--Select--</option>
                                                                <option value="accepted" <?php echo ($applicant_status == "accepted" ? "selected" : "");?>>Accepted</option>
                                                                <option value="rejected" <?php echo ($applicant_status == "rejected" ? "selected" : "");?>>Rejected</option>
                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Interviewer Comments</strong></td>
                                                        <td colspan="3">
                                                            <textarea name="int_comments" required class="md-input" /><?php echo $interview_comments;?></textarea>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="4">
                                                            <input type="hidden" name="int_id" value="<?php echo $int_id;?>">
                                                            <input type="hidden" name="cand_email" value="<?php echo $cand_email;?>">
                                                            <input type="hidden" name="cand_name" value="<?php echo $cand_name;?>">
                                                            <input type="hidden" name="cand_name_last" value="<?php echo $cand_name_last;?>">
                                                            <input type="hidden" name="cand_mobile" value="<?php echo $cand_mobile;?>">
                                                            <input type="hidden" name="company" value="<?php echo $company;?>">

                                                            <input type="hidden" name="position" value="<?php echo $position;?>">
                                                            <button type="submit" name="save_interview" id="save_interview" value="save" class="md-btn md-btn-primary">Save</button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

    <?php include_once("footer_script.php");?>

        </body>
    </html>
    <?php
}
else
{
    header ("location: index.php");
}
?>