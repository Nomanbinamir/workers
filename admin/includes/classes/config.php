<?php ob_start();
session_start();
// Database Credentials //
define("DB_SERVER", "localhost");
//for server
define ("DB_USER", "root");
define ("DB_PASSWORD", "vertrigo");
define("DB_NAME", "servu_imcdevel_survu_db");
// PHP SELF //
define("PHP_SELF", htmlspecialchars($_SERVER['PHP_SELF']));
// messages //
date_default_timezone_set('Asia/Dubai');
function show_success_msg($msg, $url = "") {
	return '<div class="uk-alert uk-alert-success" id="msg_success" data-uk-alert="" style="display: none;">
				'.$msg.'
			</div>
			<script type="text/javascript">
			 function hideMsg()
			 {
				document.getElementById("msg_success").style.display = "none";
				'.(($url !== "") ? 'window.location.href = "'.$url.'";': '').'
			 }

			 document.getElementById("msg_success").style.display = "block";
			 window.setTimeout("hideMsg()", 2000);
			</script>';
}
function show_error_msg($msg, $url = "") {
	return '<div class="uk-alert uk-alert-danger" id="msg_error" data-uk-alert="" style="display: none;">
				'.$msg.'
			</div>
			<script type="text/javascript">
			 function hideMsg()
			 {
				document.getElementById("msg_error").style.display = "none";
				'.(($url !== "") ? 'window.location.href = "'.$url.'";': '').'
			 }

			 document.getElementById("msg_error").style.display = "block";
			 window.setTimeout("hideMsg()", 3000);
			</script>';
}
// Tables //
define("CV_UPLOAD_REG", "CV_REG_UPLOADS/");
define("VISA_UPLOAD_REG", "VISA_REG_UPLOADS/");
define("CV_UPLOAD_DIRECT", "CV_DIRECT_UPLOADS/");
define("DEMAND_DOC_UPLOAD", "DEMAND_DOC_UPLOADS/");
define("AGENCY_CV_UPLOAD", "CV_AGENCY_UPLOAD/");
define("LPO_DOC_UPLOAD", "LPO_DOC_UPLOADS/");
define("GOV_UPLOAD", "GOV_UPLOAD/");
define("QUOTATION_UPLOAD", "QUOTATION_UPLOAD/");
// COUNTRIES TABLE //
define("COUNTRIES_TABLE", "countries");

define("COUNTRIES", "countries");
define("STATES", "states");
define("CITIES", "cities");

define("CONTACT_TABLE", "contact");
define("NEWS_TABLE", "news");
define("INDUSTRY_TABLE", "industry");
define("BLOCK_TABLE", "block");
define("FURTHER_TABLE", "further_interaction");
define("GOV_TABLE", "gov");
define("VIDEO_TABLE", "video");
define("QUOTATION_TABLE", "quotation");
// Admin / Super Admin //
define("TABLE_LOGIN", "table_login");
define("CATEGORY_TABLE", "categories");
define("EMPLOYER_TABLE", "employers");
define("CANDIDATE_TABLE", "candidates");
define("JOB_TABLE", "jobs");
define("DIRECT_APPLICANT_TABLE", "direct_applicants");
define("REGD_APPLICANT_TABLE", "registered_applicants");
define("INTERVIEW_TABLE", "interview");
define("INVOICE_TABLE", "invoices");
define("USER_ROLES_TABLE", "login_roles");
// BDO //
define("INTERACTION_TABLE", "interaction");
define("TODO_TABLE", "todo_list");
define("ITEM_TABLE", "item");
// Agency //
define("AGENCY_TABLE", "agency");
define("AGENCY_CANDIDATE_TABLE", "agency_candidates");
define("JOB_ENQUIRY_TABLE", "agency_jobs");
define("LPO_TABLE", "agency_lpo");
define("ARRIVAL_TABLE", "arrival_date");
define("FLIGHT_TABLE", "flight_info");
define("LOG_TABLE", "log_admin");
define("LOG_Can_TABLE", "log_candidates");
define("SMS_PACKAGE", "sms_package");
// Define username/password for testing or start this script from commandline with username/password cmd line args:
define('USERNAME', 'ayeshakhan');
define('PASSWORD', 'ayesha123');
?>