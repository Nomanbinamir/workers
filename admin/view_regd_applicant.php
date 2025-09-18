<?php
require_once("includes/classes/regd_applicant.class.php");
require_once("includes/classes/interview.class.php");
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin") {
	$regd_applicant = new RegisteredApplicant();
	$interview      = new Interview();
	if (isset ($_POST['status'])) {
		$app_id = $_POST['app_id'];
		$status = $_POST['status'];
		$reason = $_POST['reason'];
		$email  = $_POST['email'];
		$result = $regd_applicant->set_applicant_status($app_id, $status, $reason, $email);
		exit;
	}
	$message = "";
	$data    = "";
	$result  = $regd_applicant->get_all_registered_applicants();
	if ($result !== false) {
		foreach ($result as $key => $row) {
			$data .= '<tr>
		<td>' . $row['reg_app_id'] . '</td>';
			if ($interview->check_application_by_id($row['reg_app_id'], 'regd')) {
				$data .= '<td>';
				$data .= "<a href='javascript:void(0);' id='" . $row['reg_app_id'] . "," . $row['reg_cand_id'] . "," . $row['job_id'] . "," . $row['cand_email'] . "' class='show_rejection_modal'><i class='material-icons md-24 uk-text-danger'>&#xE872;</i></a>&nbsp;|&nbsp;";
				$data .= '<span class="uk-badge uk-badge-success">Scheduled</span></td>';
			} else {
				$data .= '<td>';
				$data .= "<a href='javascript:void(0);' id='" . $row['reg_app_id'] . "," . $row['reg_cand_id'] . "," . $row['job_id'] . "," . $row['cand_email'] . "' class='show_rejection_modal'><i class='material-icons md-24 uk-text-danger'>&#xE872;</i></a>&nbsp;|&nbsp;";
				$data .= '<a href="add_interview.php?app_type=regd&app_id=' . $row['reg_app_id'] . '&app_name=' . $row['cand_name'] . '&cand_id=' . $row['reg_cand_id'] . '&cand_mobile=' . $row['cand_mobile'] . '&cand_email=' . $row['cand_email'] . '&emp_id=' . $row['emp_id'] . '&job_id=' . $row['job_id'] . '&cand_email=' . $row['cand_email'] . '"><span class="uk-badge uk-badge-danger">Schedule Interview</span></a></td>';
			}
			$data .= '<td>';
			if (pathinfo($row['cand_cv_upload'], PATHINFO_EXTENSION) != "pdf")
				$data .= '<a href="https://docs.google.com/viewer?url=http://' . $_SERVER['HTTP_HOST'] . "/admin/" . $row['cand_cv_upload'] . '" target="_blank"><strong>Download CV</strong></a>';
			else
				$data .= '<a href="' . $row['cand_cv_upload'] . '" target="_blank"><strong>Download CV</strong></a>';
			$data .= '</td>
		<td>' . $row['job_title'] . '</td>
		<td>' . $row['emp_name'] . '</td>
		<td>' . $row['cand_name'] . ' ' . $row['cand_name_last'] . '</td>
		<td>' . $row['cand_mobile'] . '</td>
		<td>' . $row['cand_email'] . '</td>
		<td>' . $row['reg_app_add_datetime'] . '</td>
		</tr>';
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
		$title = "View Registered Job Applications";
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
					<h3 class="heading_b uk-margin-bottom">View Registered Application Details</h3>
					<!-- Messages -->
					<?php echo $message; ?>
					<!-- Messages -->
					<div class="uk-grid" data-uk-grid-margin>
						<div class="uk-width-1-1">
							<div class="md-card uk-margin-medium-bottom">
								<div class="md-card-content">

									<!--            #modal box-->
									<div class="uk-width-medium-1-3">

										<div class="uk-modal" id="modal_header_footer">
											<div class="uk-modal-dialog">
												<div class="uk-modal-header">
													<h3 class="uk-modal-title">Application Status<br>
														<div id="statusresult"></div>
													</h3>
												</div>
												<form class="form-horizontal" method="post"/>
												<input type="hidden" name="app_id" class="app_id" id="app_id"/>
												<input type="hidden" name="cand_id" class="cand_id" id="cand_id"/>
												<input type="hidden" name="job_id" class="job_id" id="job_id"/>
												<input type="hidden" name="email_id" class="email_id" id="email_id"/>

												<div style="display:none;" id="reason_div"/>
												<label>Rejected Reason</label>
												<textarea name="reason" id="reason" class="md-input"/></textarea>
											</div>

											<p>Do you want to Reject Application ?
											<div class="uk-modal-footer uk-text-right">
												<button class="md-btn md-btn-flat uk-modal-close"/>
												Close</button>
												<a href="javascript:void(0);"
												   class="rejection md-btn md-btn-flat md-btn-flat-primary"/>
												Reject
												</a>
												<!--                                                        <a href="javascript:void(0);" class="delete_ md-btn md-btn-flat md-btn-flat-default" />
																										Delete
																										</a> -->

											</div>
											</form>
										</div>
									</div>
								</div>


								<table id="dt_default" class="uk-table" cellspacing="0" width="100%">
									<thead>
									<tr>
										<th>#</th>
										<th>Action</th>
										<th>CV</th>
										<th>Job Title</th>
										<th>Employer Name</th>
										<th>Applicant Name</th>
										<th>Mobile#</th>
										<th>Email</th>
										<th>Date</th>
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
		var modal = UIkit.modal("#modal_header_footer");
		$('.show_rejection_modal').click(function () {
			var data = $(this).attr('id').split(',');
			var app_id = data[0];
			var cand_id = data[1];
			var job_id = data[2];
			var email_id = data[3];
			$(".app_id").val(app_id);
			$(".cand_id").val(cand_id);
			$(".job_id").val(job_id);
			$(".email_id").val(email_id);
			console.log(data);
			modal.show();
		});
		$('.rejection').click(function () {
			$("#reason_div").show();
			$('#reason').attr('required', 'true');
			var app_id = $('#app_id').val();
			var reason = $('#reason').val();
			var email = $('#email_id').val();
			if (reason != '') {
				$.ajax({
					type      : 'POST',
					url       : '<?php echo PHP_SELF;?>',
					data      : {app_id: app_id, status: 'rejected', reason: reason, email_id: email},
					beforeSend: function () {
						$('#statusresult').html('<p><i class="fa fa-spinner fa-spin"></i> Updating status of ' + app_id + ' ...</p>').fadeIn();
					},
					success   : function (data) {
						console.log(data);
						$('#statusresult').html('Application Rejected').fadeIn();
						setTimeout(function () {
							window.location = '';
						}, 2000);
					},
					error     : function () {
						$('#statusresult').html('Error Occurs').fadeIn();
					}
				});
			}
		});
		$('.delete_').click(function () {
			$("#reason_div").hide();
			$('#reason').attr('required', 'false');
			var app_id = $('#app_id').val();
			var reason = '';
			var email = $('#email_id').val();
			$.ajax({
				type      : 'POST',
				url       : '<?php echo PHP_SELF;?>',
				data      : {app_id: app_id, status: 'deleted', reason: reason, email_id: email},
				beforeSend: function () {
					$('#statusresult').html('<p><i class="fa fa-spinner fa-spin"></i> Updating status of ' + app_id + ' ...</p>').fadeIn();
				},
				success   : function (data) {
					$('#statusresult').html('Application Deleted').fadeIn();
					setTimeout(function () {
						window.location = '';
					}, 1000);
				},
				error     : function () {
					$('#statusresult').html('Error Occurs').fadeIn();
				}
			});
		});


	</script>

	</body>
	</html>
	<?php
} else {
	header("location: index.php");
}
?>