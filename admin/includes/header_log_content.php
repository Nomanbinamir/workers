<?php
include_once("classes/log.class.php");
// log box display
$log = new Log();
$data_log = "";
$total_logs = 0;
$log_result = $log->get_all_log();
if ($log_result !== false) {
    foreach ($log_result as $key => $row) {
        if (date('d.m.Y', strtotime($row['admin_log_time'])) == date('d.m.Y', strtotime("-1 days")) || date('d.m.Y', strtotime($row['admin_log_time'])) == date('d.m.Y')) {
            if ($row['admin_log_table'] == "agency") {
                $data_log .= '<li>
		<div class="md-list-addon-element">
			<i class="md-list-addon-icon material-icons uk-text-primary">&#xE8DD;</i>
			</div>
						<div class="md-list-content">
							<span class="md-list-heading">' . $row['admin_log_name'] . ' 
							<span class="uk-text-small uk-text-muted uk-text-truncate">New agency</span>
							
							<span class="uk-text-small uk-text-muted">
							<span class="md-card-list-item-date" style="float: right !important;">Date: ' . date("d-M-Y h:m:i", strtotime($row['admin_log_time'])) . '</span>
							</span>
							</span>
						</div>			
					</li>';
                $total_logs += 1;
            }
            if ($row['admin_log_table'] == "agency_candidates") {
                $data_log .= '<li>
		<div class="md-list-addon-element">
			<i class="md-list-addon-icon material-icons uk-text-primary">&#xE7F0;</i>
			</div>
						<div class="md-list-content">
							<span class="md-list-heading">' . $row['admin_log_name'] . ' 
							<span class="uk-text-small uk-text-muted uk-text-truncate">New agency candidate</span>
							
							<span class="uk-text-small uk-text-muted">
							<span class="md-card-list-item-date" style="float: right !important;">Date: ' . date("d-M-Y h:m:i", strtotime($row['admin_log_time'])) . '</span>
							</span>
							</span>
						</div>			
					</li>';
                $total_logs += 1;
            }
            if ($row['admin_log_table'] == "candidates") {
                $data_log .= '<li>
		<div class="md-list-addon-element">
			<i class="md-list-addon-icon material-icons uk-text-primary">&#xE7FD;</i>
			</div>
						<div class="md-list-content">
							<span class="md-list-heading">' . $row['admin_log_name'] . ' 
							<span class="uk-text-small uk-text-muted uk-text-truncate">New Candidate</span>
							
							<span class="uk-text-small uk-text-muted">
							<span class="md-card-list-item-date" style="float: right !important;">Date: ' . date("d-M-Y h:m:i", strtotime($row['admin_log_time'])) . '</span>
							</span>
							</span>
						</div>			
					</li>';
                $total_logs += 1;
            }
            if ($row['admin_log_table'] == "employers") {
                $data_log .= '<li>
		<div class="md-list-addon-element">
			<i class="md-list-addon-icon material-icons uk-text-primary">&#xE7EE;</i>
			</div>
						<div class="md-list-content">
							<span class="md-list-heading">' . $row['admin_log_name'] . ' 
							<span class="uk-text-small uk-text-muted uk-text-truncate">New employer</span>
							
							<span class="uk-text-small uk-text-muted">
							<span class="md-card-list-item-date" style="float: right !important;">Date: ' . date("d-M-Y h:m:i", strtotime($row['admin_log_time'])) . '</span>
							</span>
							</span>
						</div>			
					</li>';
                $total_logs += 1;
            }
        }
    }
}
echo json_encode(['log' => $data_log, 'total' => $total_logs]); ?>