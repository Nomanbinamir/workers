<?php
include_once("classes/log.candidate.class.php");
// log box display
$logcan = new LogCan();
$data_log = "";
$total_log = 0;
$id = $_SESSION['session_employee_id'];
$enquiry_result = $logcan->get_all_log_can($id);
if ($enquiry_result !== false) {
    foreach ($enquiry_result as $key => $row) {
        if ($row['log_candidates_table'] == "add") {
            $data_log .= '<li>
				<div class="md-list-addon-element">
					<i class="md-list-addon-icon material-icons uk-text-primary">&#xE89B;</i>
					</div>
								<div class="md-list-content">
									<span class="md-list-heading">Inviewer name : ' . ucwords($row['log_candidates_name']) . ' 
									<span class="uk-text-small uk-text-muted uk-text-truncate">New Inteview scheduled: ' . date("d-M-Y", strtotime($row['log_candidates_inver_date'])) . ' </span>
									
									<span class="uk-text-small uk-text-muted">
									<span class="md-card-list-item-date" style="float: right !important;">Date: ' . date("d-M-Y h:m:i", strtotime($row['log_candidates_time'])) . '</span>
									</span>
									</span>
								</div>			
							</li>';
            $total_log += 1;
        }
        if ($row['log_candidates_table'] == "update") {
            $data_log .= '<li>
				<div class="md-list-addon-element">
					<i class="md-list-addon-icon material-icons uk-text-primary">&#xE8E1;</i>
					</div>
								<div class="md-list-content">
									<span class="md-list-heading">Inviewer name : ' . ucwords($row['log_candidates_name']) . ' 
									<span class="uk-text-small uk-text-muted uk-text-truncate">We Interviewed You On: ' . date("d-M-Y", strtotime($row['log_candidates_inver_date'])) . '</span>
									<span class="uk-text-small uk-text-muted uk-text-truncate">Your Application Status Is ';
            if ($row['log_candidates_states'] == 1) {
                $data_log .= '<i class="material-icons md-24 uk-text-success" title="Selected">thumb_up</i>';
            } else {
                $data_log .= '<i class="material-icons md-24 uk-text-danger" title="Rejected">thumb_down</i>
									</span>';
            }
            $data_log .= '<span class="uk-text-small uk-text-muted">
									<span class="md-card-list-item-date" style="float: right !important;">Date: ' . date("d-M-Y h:m:i", strtotime($row['log_candidates_time'])) . '</span>
									</span>
									</span>
								</div>			
							</li>';
            $total_log += 1;
        }
    }
} else {
    $data_log .= '<li>
					<div class="md-list-content">
						<span class="md-list-heading">No log This Week...</span>
					</div>	
				</li>';
}
echo json_encode(['log' => $data_log, 'total' => $total_log]); ?>