<?php include_once("employer.class.php");
include_once("job.class.php");
include_once("regd_applicant.class.php");
include_once("interview.class.php");
include_once("interaction.class.php");
include_once("invoice.class.php");
include_once("todo.class.php");
//----------------------//
$employer       = new Employer();
$total_employer = $employer->get_all_employers_this_month();
//----------------------//
$job        = new Job();
$total_jobs = $job->get_all_jobs_this_month();
// -------------------------------- //
$interview = new Interview();
// Selected Candidates //
$total_selected = $interview->get_all_selected_this_month();
// Rejected Candidates //
$total_rejected = $interview->get_all_rejected_this_month();
// -------- Current week graph ---------- //
$week       = date("W", time());
$year       = date("Y", time());
$week_dates = array();
for ($i = 1; $i <= 7; $i++) {
	$ts           = strtotime($year . 'W' . $week . $i);
	$week_dates[] = date("Y-m-d", $ts);
}
$dates_week = "'" . implode($week_dates, "', '") . "'";
// Registered Applicants //
$regd_applicant      = new RegisteredApplicant();
$total_regd_app_week = $regd_applicant->get_all_registered_applicants_this_week($week_dates);
// Jobs posted //
$job             = new Job();
$total_jobs_week = $job->get_all_jobs_this_week($week_dates);
// -------------------------------------- //
// Interview Schedule calendar display
$data_cal = array();
$result   = $interview->get_all_interviews_this_month();
if ($result !== false) {
	foreach ($result as $key => $row) {
		$data = '{title: "Interviewer Name: ' . $row['interview_pers_name'] . ' - ';
		// Registered Applicants
		if ($row['application_type'] == "regd") {
			$result_regd = $regd_applicant->get_recd_specific_employee($row['candidate_id'], $row['application_id']);
			if (empty($result_regd))
				continue;
			foreach ($result_regd as $key => $row_regd) {
				$data .= 'Applicant Name:' . $row_regd['cand_name'].' '.$row_regd['cand_name_last'] . ' - Job Title: ' . $row_regd['job_title'] . ' - Employer Name: ' . $row_regd['emp_name'];
			}
		}
		$data .= '", start: "' . $row['interview_date'] . 'T' . $row['interview_start_time'] . '", end: "' . $row['interview_date'] . 'T' . $row['interview_end_time'] . '"';
		if ($row['interview_status'] == 0) {
			$data .= ', color  : "#e53935", url: "take_interview.php?int_id=' . $row['interview_id'] . '"}';
		} else {
			$data .= ', color  : "#7cb342"}';
		}
		$data_cal[] = $data;
	}
}
$data_cal_view = implode($data_cal, ",");
// -------------------------------------- //
// Call by bdo box display on dashboard admin side
$interaction = new interaction();
$call_data   = "";
if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin") {
	$call_result_admin = $interaction->get_daily_interaction();
	if ($call_result_admin !== false) {
		foreach ($call_result_admin as $key => $row) {
			$call_data .= '<li>
							<div class="md-list-content">
								<span class="md-list-heading"><a href="single_view_interaction.php?interaction_id=' . $row['interaction_id'] . '" target="_blank">' . ucwords($row['interaction_company_name']) . '</a><span style="float: right !important;" class="uk-badge uk-badge-primary">' . ucwords($row['interaction_person_name']) . ' (' . ucwords($row['interaction_person_designation']) . ')</span></span>
								<span class="uk-text-small uk-text-muted">
								<span class="md-card-list-item-date" style="float: right !important;">Date: ' . date("d M, Y", strtotime($row['interaction_date'])) . ' | Time: ' . date("h:i A", strtotime($row['interaction_time'])) . ' / ' . ucwords($row['person_name']) . '</span>
								</span>
							</div>	
						</li>';
		}
	} else {
		$call_data .= '<li>
						<div class="md-list-content">
							<span class="md-list-heading">No Calls Today...</span>
						</div>	
					</li>';
	}
}
// invoices box display
$invoices        = new Invoices();
$data_invoice    = "";
$week_start      = date("Y-m-d", strtotime($year . 'W' . $week . '1'));
$week_end        = date("Y-m-d", strtotime($year . 'W' . $week . '7'));
$invoices_result = $invoices->get_all_invoices_this_week($week_start, $week_end);
if ($invoices_result !== false) {
	foreach ($invoices_result as $key => $row) {
		$data_invoice .= '<li>
						<div class="md-list-content">
							<span class="md-list-heading"><a  target="_blank" href="single_view_invoice.php?invoices_id=' . $row['invoices_id'] . '">' . ucwords($row['emp_name']) . '</a>';
		if (date("dmY", strtotime($row['invoices_due_date'])) < date("dmY", time())) {
			$data_invoice .= '<span style="float: right  !important;" class="uk-badge uk-badge-danger">OVERDUE</span></span>';
		} else {
			$data_invoice .= '<span style="float: right  !important;" class="uk-badge uk-badge-danger">UNPAID</span></span>';
		}
		$data_invoice .= '<span class="uk-text-small uk-text-muted" >
							<span class="md-card-list-item-date" style="float: right !important;">Issue Date: ' . date("d M, Y", strtotime($row['invoices_date'])) . ' | Due Date: ' . date("d M, Y", strtotime($row['invoices_due_date'])) . '</span><br>
							</span>
						</div>			
					</li>';
	}
} else {
	$data_invoice .= '<li>
					<div class="md-list-content">
						<span class="md-list-heading">No Pending Invoices This Week...</span>
					</div>	
				</li>';
}
//--------------------------------------//
// Call by bdo box display on dashboard bdo side
if ($_SESSION['ADMIN_TYPE'] == "bdo") {
	$id              = $_SESSION['ADMIN_ID'];
	$call_result_bdo = $interaction->get_daily_interaction_by_bdo_id($id);
	if ($call_result_bdo !== false) {
		foreach ($call_result_bdo as $key => $row) {
			$call_data .= '<li>
							<div class="md-list-content">
								<span class="md-list-heading"><a href="single_view_interaction.php?interaction_id=' . $row['interaction_id'] . '" target="_blank">' . ucwords($row['interaction_company_name']) . '</a><span style="float: right !important;" class="uk-badge uk-badge-primary">' . ucwords($row['interaction_person_name']) . ' (' . ucwords($row['interaction_person_designation']) . ')</span></span>
								<span class="uk-text-small uk-text-muted">
								<span class="md-card-list-item-date" style="float: right !important;">Date: ' . date("d M, Y", strtotime($row['interaction_date'])) . ' | Time: ' . date("h:i A", strtotime($row['interaction_time'])) . '</span>
								</span>
							</div>	
						</li>';
		}
	} else {
		$call_data .= '<li>
						<div class="md-list-content">
							<span class="md-list-heading">No Calls Today...</span>
						</div>	
					</li>';
	}
	// todo tasks box display on dashboard bdo side
	$todo        = new Todo();
	$data_todo   = "";
	$result_todo = $todo->get_daily_todo_task($id);
	if ($result_todo !== false) {
		foreach ($result_todo as $key => $row) {
			$data_todo .= '<li>
						<div class="md-list-addon-element">	
						</div>
						<div class="md-list-content">
						<span class="md-list-heading">' . $row['todo_task_name'] . '';
			if ($row['todo_status'] == 1) {
				$data_todo .= '<span style="float: right !important;" class="uk-badge uk-badge-success">Done</span>';
			} else {
				$data_todo .= '<span style="float: right !important;" class="uk-badge uk-badge-danger">Pending</span>';
			}
			$data_todo .= '</span>
							<span class="uk-text-small uk-text-muted">
							<span class="md-card-list-item-date" style="float: right !important;">Task Date: ' . date("d-M-Y", strtotime($row['todo_task_date_start'])) . '</span>
							</span>
						</div>
						</li>';
		}
	} else {
		$data_todo .= '<li>
						<div class="md-list-content">
							<span class="md-list-heading">No Tasks Today...</span>
						</div>	
					</li>';
	}
}
?>