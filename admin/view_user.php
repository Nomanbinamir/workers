<?php
require_once("includes/classes/login.class.php");
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin") {
	$login   = new Login();
	$message = "";
	$data    = "";
	$result  = $login->get_all_login_users();
	if ($result !== false) {
		foreach ($result as $key => $row) {
			if ($row['admin_type'] == "admin" || $row['admin_type'] == "bdo" || $row['admin_type'] == "super_admin") {
				$data .= '<tr>
			<td>' . $row['id'] . '</td>';
				if ($_SESSION['user']['module_add_edit'] == 'yes') {
					$data .= '<td>
			<a href="edit_user.php?user_id=' . $row['id'] . '" class="edit_val" title="edit"><i class="material-icons md-24 uk-text-primary">&#xE3C9;</i></a>
			&nbsp;';
					if ($row['id'] != 1) {
						$data .= '|&nbsp;
		<a href="javascript:;" onClick="return delete_val(' . $row['id'] . ');" title="delete"><i class="material-icons md-24 uk-text-danger">&#xE872;</i></a>';
					}
					$data .= '</td>';
				}
				$data .= '<td>' . $row['person_name'] . '</td>
			<td>' . $row['user_name'] . '</td>
			<td>' . str_replace('_', ' ', strtoupper($row['admin_type'])) . '</td>
			</tr>';
			}
		}
	}
	if (isset($_GET['del_id'])) {
		$user_id = $_GET['del_id'];
		if ($login->delete_user($user_id)) {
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
		$title = "View Users";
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
					<h3 class="heading_b uk-margin-bottom">View User Details</h3>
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
											if ($_SESSION['user']['module_add_edit'] == 'yes') {
												?>
												<th>Action</th>
												<?php
											}
											?>
											<th>Person Name</th>
											<th>Username</th>
											<th>Login Type</th>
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