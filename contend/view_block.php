<?php
require_once("includes/classes/block.class.php");
if ($_SESSION['contant_id']) {
	$block   = new Block();
	$message = "";
	$data    = "";
	$result  = $block->get_all_block();
	if ($result !== false) {
		foreach ($result as $key => $row) {
			$data .= '<tr>
		<td>' . $row['block_id'] . '</td>
		<td>
		<a href="edit_block_image.php?block_id=' . $row['block_id'] . '" class="edit_val" title="Update Image"><i class="material-icons md-24 uk-text-default">&#xE2C6;</i></a>
		&nbsp;|&nbsp;
		<a href="edit_block.php?block_id=' . $row['block_id'] . '" class="edit_val" title="edit"><i class="material-icons md-24 uk-text-primary">&#xE3C9;</i></a>
		&nbsp;|&nbsp;
		<a href="javascript:;" onClick="return delete_val(' . $row['block_id'] . ');" title="delete"><i class="material-icons md-24 uk-text-danger">&#xE872;</i></a>
		</td>
		<td>' . $row['block_name'] . '</td>
		<td ><div style=" width: 150px;height: 50px;overflow: hidden;">' . $row['block_detail'] . '</div></td>
		<td><img     height= "50px" width="50px" src="' . $row['block_img'] . '"/></td>
		</tr>';
		}
	}
	if (isset($_GET['del_id'])) {
		$block_id = $_GET['del_id'];
		if ($block->delete_block($block_id)) {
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
		$title = "View block";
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
					<h3 class="heading_b uk-margin-bottom">View block Details</h3>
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
	</script>
	</body>
	</html>
	<?php
} else {
	header("location: index.php");
}
?>