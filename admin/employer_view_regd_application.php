<?php
require_once("includes/classes/regd_applicant.class.php");
if ($_SESSION['session_emp_id'] == "")
{
    header ('location:employer_login.php');
}
else
{
    $regd_applicant = new RegisteredApplicant();
    $message        = "";
    $data           = "";
    $id             = $_SESSION['session_emp_id'];
    $result         = $regd_applicant->get_specific_id_record ($id);
    if ($result !== false)
    {
        foreach ($result as $key => $row)
        {
//            echo '<pre>';
//            print_r($result);
            $data .= '<tr>
		<td>' . $row['reg_app_id'] . '</td>
		<td>' . $row['job_title'] . '</td>
		<td>' . $row['cat_name'] . '</td>
		<td>' . date ("Y-m-d", strtotime ($row['reg_app_add_datetime'])) . '</td>
                <td>' . $row['cand_gender'] . '</td>		       
                <td>' . $row['cand_edu'] . '</td>
                <td>' . $row['country_name'] . '</td>
		</tr>';
        }
    }
    ?>
    <!doctype html>
    <!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
    <!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
        <head>
            <?php
            $title = "View Registered Job Applications";
            include_once("head_file.php");
            ?>
        </head>
        <body class="sidebar_main_open">
            <!-- main header -->
            <?php require_once("includes/employer_header.php");?>
            <!-- main header end -->

            <!-- main sidebar -->
            <?php require_once("includes/employer_sidebar.php");?>
            <!-- main sidebar end -->

            <div id="page_content">
                <div id="page_content_inner">
                    <div class="md-card">
                        <div class="md-card-content">
                            <h3 class="heading_b uk-margin-bottom">View Registered Application Details</h3>
                            <!-- Messages -->
                            <?php echo $message;?>
                            <!-- Messages -->
                            <div class="uk-grid" data-uk-grid-margin>
                                <div class="uk-width-1-1">
                                    <div class="md-card uk-margin-medium-bottom">
                                        <div class="md-card-content">
                                            <table id="dt_default" class="uk-table" cellspacing="0" width="100%">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Job Title</th>
                                                        <th>Category</th>
                                                        <th>Date of Application</th>
                                                        <th>Gender</th>
                                                        <th>Education</th>
                                                        <th>Nationality</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php echo $data;?>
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

            <?php include_once("footer_script.php");?>	
            <!-- page specific plugins -->
            <!-- datatables -->
            <script src="bower_components/datatables/media/js/jquery.dataTables.min.js"></script>
            <!-- datatables custom integration -->
            <script src="assets/js/custom/datatables_uikit.min.js"></script>
            <!--  datatables functions -->
            <script src="assets/js/pages/plugins_datatables.min.js"></script>
        </body>
    </html>
    <?php
}
?>