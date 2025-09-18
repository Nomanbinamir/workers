<?php
require_once("includes/classes/employer.class.php");
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin") {
	$employer = new Employer();
	$message  = "";
	$data     = "";
	$result   = $employer->get_all_employers();
	if ($result !== false) {
		foreach ($result as $key => $row) {
			$data .= '<tr>
		<td>' . $row['emp_id'] . '</td>';
			$link = "'" . $row['emp_trade_upload'] . "'";
			if ($_SESSION['employer']['module_add_edit'] == 'yes') {
				$data .= '<td>
		<a href="edit_emp_trade_license.php?emp_id=' . $row['emp_id'] . '" class="edit_val" title="Update License"><i class="material-icons md-24 uk-text-default">&#xE2C6;</i></a>
		&nbsp;|&nbsp;
		<a href="edit_employer.php?emp_id=' . $row['emp_id'] . '" class="edit_val" title="edit"><i class="material-icons md-24 uk-text-primary">&#xE3C9;</i></a>
		&nbsp;|&nbsp;
		<a href="javascript:;" onClick="return suspend_emp(' . $row['emp_id'] . ', 2);" title="delete"><i class="material-icons md-24 uk-text-danger">&#xE872;</i></a>&nbsp;|&nbsp;';
				if ($row['emp_status'] == 1) {
					$data .= '<a href="javascript:;" onClick="return suspend_emp(' . $row['emp_id'] . ', 0);" title="active/suspend"><i class="material-icons md-24 uk-text-danger">&#xE897;</i></a>';
				} else {
					$data .= '<a href="javascript:;" onClick="return suspend_emp(' . $row['emp_id'] . ', 1);" title="active/suspend"><i class="material-icons md-24 uk-text-success">&#xE897;</i></a>';
				}
			}
			$data .= '</td>';
			if ($row['emp_status'] == 1) {
				$data .= '<td><span class="uk-badge uk-badge-success">Active</span></td>';
			} elseif ($row['emp_status'] == 0) {
				$data .= '<td><span class="uk-badge uk-badge-danger">Suspended</span></td>';
			} else {
				$data .= '<td><span class="uk-badge uk-badge-danger">Deleted</span></td>';
			}
			$data .= '</td>
		<td>';
			if (pathinfo($row['emp_trade_upload'], PATHINFO_EXTENSION) != "pdf")
				$data .= '<a href="https://docs.google.com/viewer?url=http://' . $_SERVER['HTTP_HOST'] . "/admin/" . $row['emp_trade_upload'] . '" target="_blank"><strong>Save License</strong></a>';
			else
				$data .= '<a href="' . $row['emp_trade_upload'] . '" target="_blank"><strong>Save License</strong></a>';
			$data .= '</td>
		</td>';
			$data .= '<td>' . $row['emp_name'] . '</td>
		<td>' . $row['emp_mobile'] . '</td>
		<td>' . $row['emp_phone'] . '</td>';
			$data .= '<td>' . $row['emp_email'] . '</td>
		<td>' . $row['emp_site'] . '</td>
		<td>' . $row['emp_address'] . '</td>';
			$data .= '</tr>';
		}
	}
	if (isset($_GET['emp_id'])) {
		$emp_id = $_GET['emp_id'];
		$sus_id = $_GET['sus_id'];
		if ($employer->suspend_emp($emp_id, $sus_id)) {
			$message = show_success_msg("Data Updated Successfully", PHP_SELF);
		} else {
			$message = show_error_msg("Error Occured. Please Try Again");
		}
	}
	if (isset($_GET['del_id'])) {
		$int_id = $_GET['del_id'];
		$link   = $_GET['link'];
		if ($employer->delete_employers($int_id, $link)) {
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
		$title = "View Employer";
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
					<h3 class="heading_b uk-margin-bottom">View Employer Details</h3>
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
											if ($_SESSION['employer']['module_add_edit'] == 'yes') {
												?>
												<th>Action</th>
												<?php
											}
											?>
											<th>Status</th>
											<th>License</th>
											<th>Name</th>
											<th>Mobile#</th>
											<th>Telephone#</th>
											<th>Email</th>
											<th>Website</th>
											<th>Address</th>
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
		function suspend_emp(id, sus) {
			var answer;
			if (sus == 0) {
				answer = confirm("Do you really want to Suspend this employer?");
			}
			if (sus == 1) {
				answer = confirm("Do you really want to Activate this employer?");
			}
			if (sus == 2) {
				answer = confirm("Do you really want to Delete this employer?");
			}
			if (answer) {
				window.location = "<?php echo PHP_SELF; ?>?emp_id=" + id + "&sus_id=" + sus;
			}
		}
		function delete_val(id, link) {
			var answer = confirm("Do you want to continue!");
			if (answer) {
				window.location = "<?php echo PHP_SELF; ?>?del_id=" + id + "&link=" + link;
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