<?php
require_once("includes/classes/advise.class.php");
if ($_SESSION['contant_id'])
{
    $data    = "";
    $message = "";
    $advise  = new Advise();
    $result  = $advise->get_all_advise ();
    if ($result !== false)
    {
        foreach ($result as $key => $row)
        {
            $data .= '<tr>
		<td>' . $row['advise_id'] . '</td>';
            $data .= '<td>';
            if ($row['advise_status'] == 1)
            {
                $data .= '
		<a href="javascript:;" onClick="return delete_val(' . $row['advise_id'] . ');"  title="delete"><i class="material-icons md-24 uk-text-danger">&#xE872;</i></a>|&nbsp;<a href="javascript:;" onClick="return adivce_by_id(' . $row['advise_id'] . ', 0);" title="active/suspend"><i class="material-icons md-24 uk-text-success">&#xE8E5;</i></a>';
            }
            else
            {
                $data .= '<a href="javascript:;" onClick="return delete_val(' . $row['advise_id'] . ');"  title="delete"><i class="material-icons md-24 uk-text-danger">&#xE872;</i></a>|&nbsp;<a href="javascript:;" onClick="return adivce_by_id(' . $row['advise_id'] . ', 1);" title="active/suspend"><i class="material-icons md-24 uk-text-danger">&#xE8E3;</i></a>';
            }
            if ($row['advise_status'] == 0)
            {
                $data .= '<td><span class="uk-badge uk-badge-danger">In Active</span></td>';
            }
            else
            {
                $data .= '<td><span class="uk-badge uk-badge-success">Active</span></td>';
            }
            $data .= '</td>';
            $data .= '<td>' . $row['advise_author_name'] . '</td>
		<td>' . $row['advise_email'] . '</td>
		<td>' . $row['advise_topic'] . '</td>
		<td>' . $row['advise_content'] . '</td>';
            $data .= '</tr>';
        }
    }
    if (isset ($_GET['advise_id']))
    {
        $advise_id = $_GET['advise_id'];
        $active_id = $_GET['active_id'];
        if ($advise->adivce_by_id ($advise_id, $active_id))
        {
            $message = show_success_msg ("Data Updated Successfully", PHP_SELF);
        }
        else
        {
            $message = show_error_msg ("Error Occured. Please Try Again");
        }
    }
    if (isset ($_GET['del_id']))
    {
        $int_id = $_GET['del_id'];
        if ($advise->delete_advise ($int_id))
        {
            $message = show_success_msg ("Data Deleted Successfully", PHP_SELF);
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
            $title = "View Advise";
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
                            <h3 class="heading_b uk-margin-bottom">View Advise Details</h3>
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
                                                        <th>Action</th>
                                                        <th>Status</th>
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>Topic</th>
                                                        <th>Content</th>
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

            <script>
                function adivce_by_id(id, active)
                {
                    var answer;
                    if (active == 0) {
                        answer = confirm("Do you really want to Suspend this active Advice?");
                    }
                    if (active == 1) {
                        answer = confirm("Do you really want to Active the Advice?");
                    }
                    if (answer)
                    {
                        window.location = "<?php echo PHP_SELF;?>?advise_id=" + id + "&active_id=" + active;
                    }
                }
                function delete_val(id) {
                    var answer = confirm("Do you want to continue!");
                    if (answer) {
                        window.location = "<?php echo PHP_SELF;?>?del_id=" + id;
                    }
                }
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