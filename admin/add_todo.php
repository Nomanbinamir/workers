<?php
require_once("includes/classes/todo.class.php");
if($_SESSION['ADMIN_TYPE'] == "bdo")
{
$todo = new Todo();
$message = "";
if(isset($_POST['save_todo']))
{
	$todo_bdo_id = $_SESSION['ADMIN_ID'];
	$todo_task_date_start = date("Y-m-d", strtotime($_POST['todo_task_date_start']));
	$todo_task_name = $_POST['todo_task_name'];
	$todo_task_detail = $_POST['todo_task_detail'];

	if($todo->add_new_todo($todo_bdo_id, $todo_task_date_start, $todo_task_name, $todo_task_detail)) {
		$message = show_success_msg("Data Inserted Successfully");
	}
	else 
	{
		$message = show_error_msg("Error Occured. Please try again.");
	}
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "Add New Todo Task";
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
			<h3 class="heading_b uk-margin-bottom">Add New Todo Task</h3>
                <div class="uk-grid" data-uk-grid-margin="">
                    <div class="uk-width-medium-1-2">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>" method="POST">
                                <div class="uk-form-row">
								   <div class="md-input-wrapper">
										<label for="todo_task_name">Task Title<span class="req">*</span></label>
										<input class="md-input" type="text" name="todo_task_name" required autofocus class="md-input" />
									</div>
                                </div>
								<div class="uk-form-row">
								<div class="md-input-wrapper">
								<label for="todo_task_detail"> Task Detail <span class="req">*</span></label>
								 <textarea name="todo_task_detail" required class="md-input" /></textarea>
								</div>
								</div>
								<div class="uk-form-row">
									<div class="uk-input-group">
										<label for="todo_task_date_start">Task Date<span class="req">*</span></label>
										<input class="md-input" type="text" id="todo_task_date_start" name="todo_task_date_start" data-uk-datepicker="{format:'DD-MM-YYYY', minDate: 0}" required />
										<span class="uk-input-group-addon"><i class="uk-input-group-icon uk-icon-calendar"></i></span>
									</div>
                                </div>
                                <div class="uk-form-row">
                                    <button type="submit" name="save_todo" id="save_todo" value="save" class="md-btn md-btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include_once("footer_script.php"); ?>
	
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
	header("location: index.php");
}
?>