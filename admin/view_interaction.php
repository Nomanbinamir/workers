<?php
require_once("includes/classes/interaction.class.php");
if ($_SESSION['ADMIN_TYPE'] == "bdo") {
    $interaction = new Interaction();
    $message = "";
    $data = "";
    $id = $_SESSION['ADMIN_ID'];
    $result = $interaction->get_all_interaction($id);
    if ($result !== false) {
        foreach ($result as $key => $row) {
            $data .= '<tr>
		<td>' . $row['interaction_id'] . '</td>';
            $data .= '<td>
		<a href="edit_interaction.php?interaction_id=' . $row['interaction_id'] . '" class="edit_val" title="edit"><i class="material-icons md-24 uk-text-primary">&#xE3C9;</i></a>
		&nbsp;|&nbsp;
		<a href="javascript:;" onClick="return delete_val(' . $row['interaction_id'] . ');" title="delete"><i class="material-icons md-24 uk-text-danger">&#xE872;</i></a>
		&nbsp;|&nbsp;
		<a href="single_view_interaction.php?interaction_id=' . $row['interaction_id'] . '" class="edit_val" title="View Details"><i class="uk-text-success">Details</i></a>
		&nbsp;|&nbsp;
		<a href="add_further_interaction.php?interaction_id_fk=' . $row['interaction_id'] . '" class="edit_val" title="View Details"><i class="material-icons md-24">&#xE0B9;</i></a>';
            $data .= '</td>';
            $data .= '<td>' . $row['interaction_company_name'] . '</td>
		<td>' . $row['interaction_person_name'] . '</td>
		<td>' . $row['interaction_person_designation'] . '</td>
		<td>' . $row['interaction_medium'] . '</td>
		<td>' . date("d-m-Y", strtotime($row['interaction_date'])) . '</td> 
		<td>' . date("h:i A", strtotime($row['interaction_time'])) . '</td>';
            $data .= '</tr>';
        }
    }
    if (isset($_GET['del_id'])) {
        $interaction_id = $_GET['del_id'];
        if ($interaction->delete_interaction($interaction_id)) {
            $message = show_success_msg("Data Deleted Successfully", PHP_SELF);
        } else {
            $message = show_error_msg("Error Occured. Please Try Again");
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
        $title = "View interaction";
        include_once("head_file.php");
        ?>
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

            <div class="md-card">
                <div class="md-card-content">
                    <h3 class="heading_b uk-margin-bottom">View Call Details</h3>
                    <!-- Messages -->
                    <?php echo $message; ?>
                    <!-- Messages -->
                    <div class="uk-grid" data-uk-grid-margin>
                        <div class="uk-width-1-1">
                            <div class="md-card uk-margin-medium-bottom">
                                <div class="md-card-content">
                                    <table id="dt_default" class="uk-table" cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th class="uk-text-center">Action</th>
                                            <th>Company Name</th>
                                            <th>Person Called</th>
                                            <th>Designation</th>
                                            <th>Communicated Through</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php echo $data; ?>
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
    <?php include_once("footer_script.php"); ?>

    <!-- page specific plugins -->
    <!-- datatables -->
    <script src="bower_components/datatables/media/js/jquery.dataTables.min.js"></script>
    <!-- datatables custom integration -->
    <script src="assets/js/custom/datatables_uikit.min.js"></script>
    <!--  datatables functions -->
    <script src="assets/js/pages/plugins_datatables.min.js"></script>
    <script>
        function delete_val(id) {
            var answer = confirm("Do you want to continue!");
            if (answer) {
                window.location = "<?php echo PHP_SELF; ?>?del_id=" + id;
            }
        }
    </script>
    </body>
    </html>
    <?php
} else {
    header("location: index.php");
}
?>