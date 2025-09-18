<?php
require_once("includes/classes/job.class.php");
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
    $job     = new Job();
    $message = "";
    $data    = "";
    if ($_GET['record'] == 1)
    {
        $result = $job->get_all_jobs ();
        if ($result !== false)
        {
            foreach ($result as $key => $row)
            {
                $data .= '<tr>
		<td>' . $row['job_id'] . '</td>';

                $data .= '
		<td>' . $row['emp_name'] . '</td>
		<td>' . $row['job_title'] . '</td>
		<td>' . $row['job_desig'] . '</td>';

                //<td>'.$row['job_tot_pos'].'</td>
                //		<td>'.$row['job_timing'].'</td>

                $data .= '
		<td>' . $row['job_location'] . '</td>
		<td>' . $row['job_exp_req'] . '</td>
		<td>' . $row['job_salary'] . '</td>
		<td>' . date ("d-m-Y", strtotime ($row['job_post_date'])) . '</td>
		<td>' . date ("d-m-Y", strtotime ($row['job_expiry_date'])) . '</td>';
                $data .= '</tr>';
            }
        }
    }
    if ($_GET['record'] == 2)
    {
        $result = $job->get_all_jobs ();
        if ($result !== false)
        {
            foreach ($result as $key => $row)
            {


                if ($row['job_status'] == 0 || (date ("dmY", strtotime ($row['job_expiry_date'])) < date ("dmY", time ())))
                {
                    $data .= '<tr>
						<td>' . $row['job_id'] . '</td>';
                    $data .= '</td>
						<td>' . $row['emp_name'] . '</td>
						<td>' . $row['job_title'] . '</td>
						<td>' . $row['job_desig'] . '</td>';

                    //<td>'.$row['job_tot_pos'].'</td>
                    //<td>'.$row['job_timing'].'</td>

                    $data .= '
						<td>' . $row['job_location'] . '</td>
						<td>' . $row['job_exp_req'] . '</td>
						<td>' . $row['job_salary'] . '</td>
						<td>' . date ("d-m-Y", strtotime ($row['job_post_date'])) . '</td>
						<td>' . date ("d-m-Y", strtotime ($row['job_expiry_date'])) . '</td>';
                    $data .= '</tr>';
                }
            }
        }
    }
    if ($_GET['record'] == 3)
    {
        $result = $job->get_all_jobs ();
        if ($result !== false)
        {
            foreach ($result as $key => $row)
            {


                if ($row['job_status'] == 0 || (date ("dmY", strtotime ($row['job_expiry_date'])) > date ("dmY", time ())))
                {
                    $data .= '<tr>
						<td>' . $row['job_id'] . '</td>';
                    $data .= '</td>
						<td>' . $row['emp_name'] . '</td>
						<td>' . $row['job_title'] . '</td>
						<td>' . $row['job_desig'] . '</td>';

                    //<td>'.$row['job_tot_pos'].'</td>
                    //<td>'.$row['job_timing'].'</td>

                    $data .= '
						<td>' . $row['job_location'] . '</td>
						<td>' . $row['job_exp_req'] . '</td>
						
						<td>' . $row['job_salary'] . '</td>
						<td>' . date ("d-m-Y", strtotime ($row['job_post_date'])) . '</td>
						<td>' . date ("d-m-Y", strtotime ($row['job_expiry_date'])) . '</td>';
                    $data .= '</tr>';
                }
            }
        }
    }
    if ($_GET['record'] == 4)
    {
        $stat_date = date ("Y-m-d", strtotime ($_POST['start_date']));
        $end_date  = date ("Y-m-d", strtotime ($_POST['end_date']));
        $result    = $job->get_all_jobs_by_date ($stat_date, $end_date);
        if ($result !== false)
        {
            foreach ($result as $key => $row)
            {


                $data .= '<tr>
						<td>' . $row['job_id'] . '</td>';
                $data .= '</td>
						<td>' . $row['emp_name'] . '</td>
						<td>' . $row['job_title'] . '</td>
						<td>' . $row['job_desig'] . '</td>';
                //<td>'.$row['job_tot_pos'].'</td>
                //<td>'.$row['job_timing'].'</td>
                $data .= '
						<td>' . $row['job_location'] . '</td>
						<td>' . $row['job_exp_req'] . '</td>
						
						<td>' . $row['job_salary'] . '</td>
						<td>' . date ("d-m-Y", strtotime ($row['job_post_date'])) . '</td>
						<td>' . date ("d-m-Y", strtotime ($row['job_expiry_date'])) . '</td>';
                $data .= '</tr>';
            }
        }
    }
    if ($_GET['record'] == 5)
    {
        $start_salery = $_POST['start_salery'];
        $end_salery   = $_POST['end_salery'];
        $result       = $job->get_all_jobs_by_salery ($start_salery, $end_salery);
        if ($result !== false)
        {
            foreach ($result as $key => $row)
            {


                $data .= '<tr>
						<td>' . $row['job_id'] . '</td>';
                $data .= '</td>
						<td>' . $row['emp_name'] . '</td>
						<td>' . $row['job_title'] . '</td>
						<td>' . $row['job_desig'] . '</td>';

                //<td>'.$row['job_tot_pos'].'</td>
                //<td>'.$row['job_timing'].'</td>

                $data .= '
						<td>' . $row['job_location'] . '</td>
						<td>' . $row['job_exp_req'] . '</td>
						
						<td>' . $row['job_salary'] . '</td>
						<td>' . date ("d-m-Y", strtotime ($row['job_post_date'])) . '</td>
						<td>' . date ("d-m-Y", strtotime ($row['job_expiry_date'])) . '</td>';
                $data .= '</tr>';
            }
        }
    }
    if ($_GET['record'] == 6)
    {
        $job       = new Job();
        $emp_id    = $_POST['emp_id'];
        $stat_date = date ("Y-m-d", strtotime ($_POST['start_date']));
        $end_date  = date ("Y-m-d", strtotime ($_POST['end_date']));
        $result    = $job->get_all_jobs_by_employer_id_and_daterange ($emp_id, $stat_date, $end_date);
        if ($result !== false)
        {
            foreach ($result as $key => $row)
            {
                $data .= '<tr>
                    <td>' . $row['job_id'] . '</td>
                    <td>' . $row['emp_name'] . '</td>
                    <td>' . $row['job_title'] . '</td>
                    <td>' . $row['job_desig'] . '</td>
                    <td>' . $row['job_location'] . '</td>
                    <td>' . $row['job_exp_req'] . '</td>
                    <td>' . $row['job_salary'] . '</td>
                    <td>' . date ("d-m-Y", strtotime ($row['job_post_date'])) . '</td>
                    <td>' . date ("d-m-Y", strtotime ($row['job_expiry_date'])) . '</td>';
                $data .= '</tr>';
            }
        }
    }
    if ($_GET['record'] == 7)
    {
        $job       = new Job();
        $category_id    = $_POST['category_id'];
        $stat_date = date ("Y-m-d", strtotime ($_POST['start_date']));
        $end_date  = date ("Y-m-d", strtotime ($_POST['end_date']));
        $result    = $job->get_all_jobs_by_category_id_and_daterange ($category_id, $stat_date, $end_date);
        if ($result !== false)
        {
            foreach ($result as $key => $row)
            {
                $data .= '<tr>
                    <td>' . $row['job_id'] . '</td>
                    <td>' . $row['cat_name'] . '</td>
                    <td>' . $row['job_title'] . '</td>
                    <td>' . $row['job_desig'] . '</td>
                    <td>' . $row['job_location'] . '</td>
                    <td>' . $row['job_exp_req'] . '</td>
                    <td>' . $row['job_salary'] . '</td>
                    <td>' . date ("d-m-Y", strtotime ($row['job_post_date'])) . '</td>
                    <td>' . date ("d-m-Y", strtotime ($row['job_expiry_date'])) . '</td>';
                $data .= '</tr>';
            }
        }
    }
   
    ?>
    <!doctype html>
    <!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
    <!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
        <head>
            <?php
            $title = "View Job";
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

                    <div class="md-card">
                        <div class="md-card-content">
                            <h3 class="heading_b uk-margin-bottom">View Jobs Details</h3>
                            <!-- Messages -->
                            <?php echo $message;?>
                            <!-- Messages -->


                            <div class="uk-grid" data-uk-grid-margin>
                                <div class="uk-width-1-1">
                                    <div class="md-card uk-margin-medium-bottom">
                                        <div class="md-card-content">
                                            
                                            <table id="dt_tableTools" class="uk-table" cellspacing="0" width="100%">
                                                <div class="DTTT uk-text-right">
<!--                                                    <a href="doc_download.php?c=<?php //echo $category_id;?>&start=<?php //echo $_POST['start_date'];?>&end=<?php //echo $_POST['end_date'];?>">Docx</a>-->
                                                </div>
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <?php if ( $_GET['record'] == 7) {?>
                                                            <th>Category</th>
                                                        <?php } else {?>
                                                            <th>Employer Name</th>
                                                        <?php }?>
                                                        <th>Job Position</th>
                                                        <th>Competencies</th>

                                                        <th>Location</th>
                                                        <th>Experience</th>

                                                        <th>Package Range</th>
                                                        <th>Post Date</th>
                                                        <th>Expiry Date</th>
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

            <!-- datatables -->
            <script src="bower_components/datatables/media/js/jquery.dataTables.min.js"></script>
            <!-- datatables custom integration -->
            <script src="assets/js/custom/datatables_uikit.min.js"></script>
            <!--  datatables functions -->
            <script src="assets/js/pages/plugins_datatables.min.js"></script>
            <!-- datatables tableTools-->
            <script src="bower_components/datatables-tabletools/js/dataTables.tableTools.js"></script>
            <!-- datatables custom integration -->
            <script src="assets/js/custom/datatables_uikit.min.js"></script>
            <script>
                $.fn.dataTable.TableTools.defaults.aButtons = ["pdf",  "xls"];

                $(document).ready(function () {
                    $('#example').DataTable({
                        dom: 'T<"clear">lfrtip'
                    });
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