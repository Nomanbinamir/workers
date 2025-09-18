<?php
require_once("includes/classes/quotation.class.php");
if ($_SESSION['contant_id']) {
	$quotation = new Quotation();
	$message   = "";
	$data      = "";
	$result    = $quotation->get_all_quotation();
	if ($result !== false) {
		foreach ($result as $key => $row) {
			$data .= '<tr>
		<td>' . $row['quotation_id'] . '</td>
		<td>
		<a href="edit_quotation_image.php?quotation_id=' . $row['quotation_id'] . '" class="edit_val" title="Update Image"><i class="material-icons md-24 uk-text-default">&#xE2C6;</i></a>
		&nbsp;|&nbsp;
		<a href="edit_quotation.php?quotation_id=' . $row['quotation_id'] . '" class="edit_val" title="edit"><i class="material-icons md-24 uk-text-primary">&#xE3C9;</i></a>
		&nbsp;|&nbsp;';
			if ($row['quotation_states'] == 1) {
				$data .= '<a href="javascript:;" onClick="return adivce_by_id(' . $row['quotation_id'] . ', 0);" title="Pic/text"><i class="material-icons md-24 uk-text-success">&#xE87C;</i></a>';
			} else {
				$data .= '<a href="javascript:;" onClick="return adivce_by_id(' . $row['quotation_id'] . ', 1);" title="Pic/text"><i class="material-icons md-24 uk-text-danger">&#xE896;</i></a>';
			}
			$data .= '</td>
		<td>' . $row['quotation_name'] . '</td>
		<td ><div style=" width: 150px;height: 50px;overflow: hidden;">' . $row['quotation_detail'] . '</div></td>
		<td><img     height= "50px" width="50px" src="' . $row['quotation_img'] . '"/></td>
		</tr>';
		}
	}
	if (isset($_GET['del_id'])) {
		$quotation_id = $_GET['del_id'];
		if ($quotation->delete_quotation($quotation_id)) {
			$message = show_success_msg("Data Deleted Successfully", PHP_SELF);
		} else {
			$message = show_error_msg("Error Occured. Please Try Again");
		}
	}
	if (isset($_GET['quotation_id'])) {
		$quotation_id = $_GET['quotation_id'];
		$active_id    = $_GET['active_id'];
		if ($quotation->quotation_by_id($quotation_id, $active_id)) {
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
		$title = "View quotation";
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
					<h3 class="heading_b uk-margin-bottom">View quotation Details</h3>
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
											<th>Name</th>
											<th>Detail</th>
											<th>Image</th>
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
		function adivce_by_id(id, active) {
			var answer;
			if (active == 0) {
				answer = confirm("Do you really want to Suspend this active Advice?");
			}
			if (active == 1) {
				answer = confirm("Do you really want to Active the Advice?");
			}
			if (answer) {
				window.location = "<?php echo PHP_SELF; ?>?quotation_id=" + id + "&active_id=" + active;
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