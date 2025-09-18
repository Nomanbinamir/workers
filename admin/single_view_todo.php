<?php
require_once("includes/classes/todo.class.php");
if($_SESSION['ADMIN_TYPE'] == "bdo")
{
$todo = new Todo();
$message = "";
$todo_id = "";
$todo_bdo_id = "";
$todo_task_name = "";
$todo_task_detail = "";
$todo_task_date_start = "";
$todo_status = "";
$id = (isset($_GET['todo_id']) ? $_GET['todo_id'] : "");
if($id !== "") {
	$result = $todo->get_todo_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$todo_id = $row['todo_id'];
			$todo_bdo_id = $row['todo_bdo_id'];
			$todo_task_name = strtolower($row['todo_task_name']);
			$todo_task_detail = $row['todo_task_detail'];
			$todo_task_date_start = date("d M, Y", strtotime($row['todo_task_date_start']));
			$todo_status = $row['todo_status'];
		}
	}
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "View Todo";
	include_once("head_file.php"); 
	?>
	<!-- Time picker -->
	<link rel="stylesheet" href="assets/css/jquery.timepicker.css">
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
			<h3 class="heading_b uk-margin-bottom">View Todo</h3>
            <div class="md-card">
                <div class="md-card-content">
				<div class="timeline">
				
				
				<div class="timeline_item">
					<div class="timeline_icon timeline_icon_success"><i class="material-icons">&#xE85D;</i></div>
					<div class="timeline_date">
						<span><?php echo $todo_task_date_start; ?></span>
						<?php
							if($todo_status == 1) {
								echo '<span class="uk-badge uk-badge-success">Done</span>';
							}
							else 
							{
								echo '<span class="uk-badge uk-badge-danger">Pending</span>';
							}
						?>		 
					</div>
					<div class="timeline_content">
					<div>
						<ul class="md-list">
							<li>
								<div class="md-list-content">
									<span class="md-list-heading">Task title</span>
									<span class="uk-text-small uk-text-muted"><?php echo $todo_task_name; ?></span>
								</div>
							</li>
							<li>
								<div class="md-list-content">
									<span class="md-list-heading">Task Detail</span>
									<span class="uk-text-small uk-text-muted"><?php echo $todo_task_detail; ?></span>
								</div>
							</li>
							<li>
							</li>
							</ul>
						</div>
					</div>
                </div>
			</div>
			</div>
		</div>
	</div>
  </div>  

    <?php include_once("footer_script.php"); ?>

</body>
</html>
<?php
}
else
{
	header("location: index.php");
}
?>