<?php
ob_start();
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
//FOLDER//
define("INDUSTRY_UPLOAD", "INDUSTRY_UPLOAD/");
define("BLOCK_UPLOAD", "BLOCK_UPLOAD/");
define("GOV_UPLOAD", "GOV_UPLOAD/");
define("QUOTATION_UPLOAD", "QUOTATION_UPLOAD/");
// Tables //
define("INDUSTRY_TABLE", "industry");
define("BLOCK_TABLE", "block");
define("NEWS_TABLE", "news");
define("CONTACT_TABLE", "contact");
define("TABLE_LOGIN", "contant_login");
define("ADVISE_TABLE", "advise");
define("GOV_TABLE", "gov");
define("VIDEO_TABLE", "video");
define("QUOTATION_TABLE", "quotation");
define("JOB_TABLE", "jobs");
define("EMPLOYER_TABLE", "employers");
?>