<?php
require_once("includes/classes/candidate.class.php");
require_once("includes/classes/countries.class.php");
require_once("includes/classes/category.class.php");
require_once("includes/classes/employer.class.php");
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin") {
	$candidate = new Candidate();
	$category  = new Category();
	$employers = new Employer();
	$cats              = $category->get_all_category_with_ids();
	if (isset($_POST['send_cv_email'])) {
		$cand_id   = $_POST['cand_id'];
		$emp_email = $_POST['emp_email'];
		echo $candidate->forward_cv($cand_id, $emp_email,$cats);
		exit;
	}
	$message           = "";
	$data              = "";
	$employer_dropdown = '';
	$all_employers     = $employers->get_all_employers();
	if ($all_employers !== false) {
		foreach ($all_employers as $key => $row) {
			$employer_dropdown .= '<option value="' . trim(strtolower($row['emp_email'])) . '">' . ucwords($row['emp_name']) . '</option>';
		}
	}
	$result = $candidate->get_all_candidates();
	if ($result !== false) {
		foreach ($result as $key => $row) {
			$data .= '<tr>
		<td>' . $row['cand_id'] . '</td>';
			if ($_SESSION['candidate']['module_add_edit'] == 'yes') {
				$data .= '<td>';
				$link = "'" . $row['cand_cv_upload'] . "'";
				$data .= '<a data-uk-modal="{target:\'#modal_email_cv\'}" href="javascript:void(0);" id="' . $row['cand_id'] . '" class="email_employer" title="Export CV"><i class="material-icons md-24 uk-text-primary">&#xE0BE;</i></a>
		&nbsp;|&nbsp;<a href="edit_candidate_cv.php?cand_id=' . $row['cand_id'] . '" class="edit_val" title="Update CV"><i class="material-icons md-24 uk-text-default">&#xE2C6;</i></a>
		&nbsp;|&nbsp;
		<a href="edit_candidate.php?cand_id=' . $row['cand_id'] . '" class="edit_val" title="edit"><i class="material-icons md-24 uk-text-primary">&#xE3C9;</i></a>
		&nbsp;|
		
			<a href="javascript:;" onClick="return suspend_cand(' . $row['cand_id'] . ', 2);" title="delete"><i class="material-icons md-24 uk-text-danger">&#xE872;</i></a>&nbsp;|&nbsp;';
				if ($row['cand_status'] == 1) {
					$data .= '<a href="javascript:;" onClick="return suspend_cand(' . $row['cand_id'] . ', 0);" title="active/suspend"><i class="material-icons md-24 uk-text-danger">&#xE897;</i></a>';
				} else {
					$data .= '<a href="javascript:;" onClick="return suspend_cand(' . $row['cand_id'] . ', 1);" title="active/suspend"><i class="material-icons md-24 uk-text-success">&#xE897;</i></a>';
				}
			}
			if ($row['cand_status'] == 1) {
				$data .= '<td><span class="uk-badge uk-badge-success">Active</span></td>';
			} elseif ($row['cand_status'] == 0) {
				$data .= '<td><span class="uk-badge uk-badge-danger">Suspended</span></td>';
			} else {
				$data .= '<td><span class="uk-badge uk-badge-danger">Deleted</span></td>';
			}
			$data .= '</td>
		<td>';
			if (pathinfo($row['cand_cv_upload'], PATHINFO_EXTENSION) != "pdf")
				$data .= '<a href="https://docs.google.com/viewer?url=http://' . $_SERVER['HTTP_HOST'] . "/admin/" . $row['cand_cv_upload'] . '" target="_blank"><strong>Save CV</strong></a>';
			else
				$data .= '<a href="' . $row['cand_cv_upload'] . '" target="_blank"><strong>Save CV</strong></a>';
			$data .= '</td>
		</td>';
			$data .= '<td>' . $row['cand_name'] . ' ' . $row['cand_name_last'] . '</td>';
			if ($row['cand_gender'] == 'M') {
				$data .= '<td>Male</td>';
			} else {
				$data .= '<td>Female</td>';
			}
			$data .= '<td>' . date("d-m-Y", strtotime($row['cand_dob'])) . '</td>
		<td>';
			$ind = explode(",", $row['cand_ind']);
			if ($ind[0] !== "other") {
				$indes = '';
				foreach ($ind as $row_ind) {
					$indes .= $cats[$row_ind] . ',';
				}
				$indes = rtrim($indes, ',');
				$data .= $indes;
			} else {
				$data .= $ind[1];
			}
			$data .= '</td>
		<td>' . $row['cand_edu'] . '</td>
		<td>' . $row['cand_major'] . '</td>
		
		<td>' . $row['cand_exp'] . '</td>
		<td>' . $row['country_name'] . '</td>
		<td>' . $row['cand_mobile'] . '</td>
		<td>' . $row['cand_email'] . '</td>';
			$data .= '</tr>';
		}
	}
	if (isset($_GET['cand_id'])) {
		$cand_id = $_GET['cand_id'];
		$sus_id  = $_GET['sus_id'];
		if ($candidate->suspend_cand($cand_id, $sus_id)) {
			$message = show_success_msg("Data Updated Successfully", PHP_SELF);
		} else {
			$message = show_error_msg("Error Occured. Please Try Again");
		}
	}
	if (isset($_GET['del_id'])) {
		$int_id = $_GET['del_id'];
		$link   = $_GET['link'];
		if ($candidate->delete_candidate($int_id, $link)) {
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
		$title = "View Candidate";
		include_once("head_file.php");
		?>
		<style>
			.disabled-link {
				pointer-events: none;
			}
		</style>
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
					<h3 class="heading_b uk-margin-bottom">View Candidate Details</h3>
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
											if ($_SESSION['candidate']['module_add_edit'] == 'yes') {
												?>
												<th>Action</th>
												<?php
											}
											?>
											<th>Status</th>
											<th>CV</th>
											<th>Name</th>
											<th>Gender</th>
											<th>DOB</th>

											<th>Category</th>
											<th>Education</th>
											<th>Major Subjects</th>
											<!--<th>Speciality</th>-->
											<th>Experience</th>
											<th>Nationality</th>
											<th>Mobile#</th>
											<!--<th>Telephone#</th>
												<th>Address</th>-->
											<th>Email</th>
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

	<div class="uk-modal" id="modal_email_cv">
		<div class="uk-modal-dialog">
			<div class="uk-alert" id="msg_email_sent" data-uk-alert="" style="display: none;"></div>
			<div class="uk-modal-header">
				<h3 class="uk-modal-title">Email CV To Employer</h3>
			</div>
			<form class="uk-form-stacked" id="cv_email_form" action="<?php echo PHP_SELF; ?>"
				  method="POST">
				<div class="uk-form-row">
					<label for="cand_edu">Select Employer Name<span class="req">*</span></label>
					<select name="employer_name" id="employer_name" class="browser-default validate select_custom"
							required="">
						<option value="">--Select--</option>
						<?php echo $employer_dropdown; ?>
					</select>
				</div>
				<div class="parsley-errors-list">
					<span id="emp_error"></span>
				</div>
				<input type="hidden" name="email_cand_id" id="email_cand_id">
				<div class="uk-modal-footer uk-text-right">
					<button type="button" class="md-btn md-btn-flat uk-modal-close">Close</button>
					<a href="javascript:void(0);" id="cv_export_email" class="md-btn md-btn-flat md-btn-flat-primary">Send
						Email
					</a>
				</div>
			</form>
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
		function suspend_cand(id, sus) {
			var answer;
			if (sus == 0) {
				answer = confirm("Do you really want to Suspend this Candidate?");
			}
			if (sus == 1) {
				answer = confirm("Do you really want to Activate this Candidate?");
			}
			if (sus == 2) {
				answer = confirm("Do you really want to Delete this Candidate?");
			}
			if (answer) {
				window.location = "<?php echo PHP_SELF; ?>?cand_id=" + id + "&sus_id=" + sus;
			}
		}
		function delete_val(id, link) {
			var answer = confirm("Do you want to continue!");
			if (answer) {
				window.location = "<?php echo PHP_SELF; ?>?del_id=" + id + "&link=" + link;
			}
		}
	</script>
	<script>
		var modal = UIkit.modal("#modal_email_cv");
		$('.email_employer').on('click', function () {
			var cand_id = $(this).attr('id');
			$('#email_cand_id').val(cand_id);
		});
		$('#cv_export_email').click(function () {
			var emp_email = $('#employer_name').val();
			var cand_id = $('#email_cand_id').val();
			if (emp_email != '' && cand_id != '') {
				$.ajax({
					type      : 'POST',
					url       : '<?php echo PHP_SELF;?>',
					data      : {cand_id: cand_id, emp_email: emp_email, send_cv_email: 'send_email'},
					beforeSend: function () {
						$('#emp_error').html('');
						$('#cv_export_email').addClass('disabled-link');
					},
					success   : function (data) {
						if (data == true) {
							$('#msg_email_sent').addClass('uk-alert-success').html('Your Email Is Successfully Sent.').css('display', 'block');
							$('#cv_email_form')[0].reset();
							$('#cv_export_email').removeClass('disabled-link');
						}
						else {
							$('#msg_email_sent').addClass('uk-alert-danger').html('There Is Error While Sending Email. PLease Try Again.').css('display', 'block');
							$('#cv_export_email').removeClass('disabled-link');
						}
					},
					error     : function (data) {
						$('#msg_email_sent').addClass('uk-alert-danger').html('There Is Error While Sending Email. PLease Try Again.');
						$('#cv_export_email').removeClass('disabled-link');
					}
				});
			}
			else {
				$('#emp_error').html('This value is required.');
			}
		});
		$('#modal_email_cv').on({
			'show.uk.modal': function () {
				$('#cv_email_form')[0].reset();
				$('#emp_error').html('');
				$('#msg_email_sent').removeClass('uk-alert-success, uk-alert-danger').html('').css('display', 'none');
			}
		});
	</script>
	</body>
	</html>
	<?php
} else {
	header("location: index.php");
}
?>