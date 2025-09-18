<?php
require_once("includes/classes/todo.class.php");
if($_SESSION['ADMIN_TYPE'] == "bdo")
{
$todo = new Todo();
$message = "";
$data = "";
$id = $_SESSION['ADMIN_ID'];
$result = $todo->get_all_todo($id);
if($result !== false)
{
	foreach($result as $key => $row)
	{
		$data .= '<tr>
		<td>'.$row['todo_id'].'</td>';
		$data .= '<td>
		<a href="javascript:;" onClick="return delete_val('.$row['todo_id'].');" title="delete"><i class="material-icons md-24 uk-text-danger">&#xE872;</i></a>
		&nbsp;|&nbsp;
		<a href="single_view_todo.php?todo_id='.$row['todo_id'].'" class="edit_val" title="View Details"><i class="material-icons md-24 uk-text-success">&#xE0B9;</i></a>';
		
		$data .= '</td>';
		if($row['todo_status'] == 1)
		{
			$data .= '<td><span class="uk-badge uk-badge-success">Done</span></td>';
		}
		else
		{
			$data .= '<td><span class="uk-badge uk-badge-danger">Pending</span></td>';
		}
		$data .= '<td>'.$row['todo_task_name'].'</td>
		<td>'.$row['todo_task_detail'].'</td>
		<td>'.date("d-m-Y", strtotime($row['todo_task_date_start'])).'</td>
		</tr>';
	}
}
if(isset($_GET['del_id']))
{
	$del_id = $_GET['del_id'];
	if($todo->delete_todo($del_id))
	{
		$message = show_success_msg("Data Deleted Successfully", PHP_SELF);
	}
	else
	{
		$message = show_error_msg("Error Occured. Please Try Again");
	}
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "View Todo Tasks";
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
					<h3 class="heading_b uk-margin-bottom">View Todo Tasks</h3>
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
											<th>Action</th>
											<th>Task Status</th>
											<th>Task Title</th>
											<th>Task Detail</th> 
											<th>Task Date</th>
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
	function delete_val(id)
	{
		var answer = confirm("Do you want to Delete the task?");
		if(answer)
		{
			window.location="<?php echo PHP_SELF; ?>?del_id="+id;
		}
	}
	</script>
</body>
</html>
<?php
}
else
{
	header("location: index.php");
}
?>