<?php
	require_once("includes/classes/category.class.php");
	if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin") {
		$category = new Category();
		$message  = "";
		$data     = "";
		$result   = $category->get_all_category();
		if ($result !== false) {
			foreach ($result as $key => $row) {
				$data .= '<tr>
		<td>' . $row['cat_id'] . '</td>';
				if ($_SESSION['category']['module_add_edit'] == 'yes') {
					$data .= '<td>
		<a href="edit_category.php?cat_id=' . $row['cat_id'] . '" class="edit_val" title="edit"><i class="material-icons md-24 uk-text-primary">&#xE3C9;</i></a>
		&nbsp;|&nbsp;
		<a href="javascript:;" onClick="return suspend_cat(' . $row['cat_id'] . ', 2);" title="delete"><i class="material-icons md-24 uk-text-danger">&#xE872;</i></a>
		</td>';
				}
				$data .= '<td>' . $row['cat_name'] . '</td>
		</tr>';
			}
		}
		if (isset($_GET['del_id'])) {
			$cat_id = $_GET['del_id'];
			if ($category->delete_cat($cat_id)) {
				$message = show_success_msg("Data Deleted Successfully", PHP_SELF);
			} else {
				$message = show_error_msg("Error Occured. Please Try Again");
			}
		}
		if (isset($_GET['cat_id'])) {
			$cat_id = $_GET['cat_id'];
			$sus_id = $_GET['sus_id'];
			if ($category->suspend_cat($cat_id, $sus_id)) {
				$message = show_success_msg("Data Updated Successfully", PHP_SELF);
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
				$title = "View Category";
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
						<h3 class="heading_b uk-margin-bottom">View Category Details</h3>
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
												<?php
													if ($_SESSION['category']['module_add_edit'] == 'yes') {
														?>
														<th>Action</th>
														<?php
													}
												?>
												<th>Name</th>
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
			function suspend_cat(id, sus) {
				var answer;
				if (sus == 0) {
					answer = confirm("Do you really want to Suspend this Category?");
				}
				if (sus == 1) {
					answer = confirm("Do you really want to Activate this Category?");
				}
				if (sus == 2) {
					answer = confirm("Do you really want to Delete this Category?");
				}
				if (answer) {
					window.location = "<?php echo PHP_SELF; ?>?cat_id=" + id + "&sus_id=" + sus;
				}
			}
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