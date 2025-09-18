<?php
include_once("config.php");
include_once("Login_again.class.php");
$login  = new Login_again();
$result = $login->get_all_login_users();
if ($result !== false) {
	foreach ($result as $key => $row) {
		if ($row['admin_type'] == "super_admin") {
			$admin_email = $row['admin_email'];
		}
	}
}
class Email
{
	function application_status_email($email, $message)
	{
		// Create email headers
		$headers = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1';
		$to      = $email;
		$from    = "From: ServU <noreply@servuae.com>";
		$subject = "Interview Status of an Employee";
		$headers .= 'Reply-To: noreply@servuae.com' . "\r\n";
		$header_2 = '-f noreply@servuae.com';
		$message  = $this->template2($message);
		if (mail($to, $subject, $message, $headers, $header_2)) {
			return true;
		} else {
			return false;
		}
	}

	function invoice($invoices_total_amount, $emp_email, $emp_name, $invoice_date, $invoices_project)
	{
		// Create email headers
		$headers = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1';
		$headers .= 'Reply-To: noreply@servuae.com' . "\r\n";
		$to       = $emp_email;
		$from     = "From: ServU <noreply@servuae.com>";
		$subject  = "Invoice Generation";
		$message  = '<html>
                     <body>Dear ' . $emp_name . ',<br>Servu has invoiced you amount AED ' . $invoices_total_amount . ' on date ' . $invoice_date . ' for project ' . $invoices_project . '.<br> You can also review your invoice from your dashboard in servu panel.<br> Feel free to contact in case of any concern.
                            </body>
                        </html>';
		$header_2 = '-f noreply@servuae.com';
		$message  = $this->template2($message);
		if (mail($to, $subject, $message, $headers, $header_2)) {
			return true;
		} else {
			return false;
		}
	}

	function invoice_admin($invoices_total_amount, $emp_name, $contact_email, $invoice_date)
	{
		// Create email headers
		$headers = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1';
		$headers .= 'Reply-To: noreply@servuae.com' . "\r\n";
		$to       = $contact_email;
		$from     = "From: ServU <noreply@servuae.com>";
		$subject  = "Invoice Generation";
		$message  = '<html>
                     <body>You have successfully generated the invoice of AED ' . $invoices_total_amount . ' amount <br> Employer Name: ' . $emp_name . '. <br> Dated:' . $invoice_date . '
					</body>
                    </html>';
		$header_2 = '-f noreply@servuae.com';
		$message  = $this->template2($message);
		if (mail($to, $subject, $message, $headers, $header_2)) {
			return true;
		} else {
			return false;
		}
	}

	function invoice_payment_received($paid, $email)
	{
		// Create email headers
		$headers = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1';
		$headers .= 'Reply-To: noreply@servuae.com' . "\r\n";
		$to       = $email;
		$from     = "From: ServU <noreply@servuae.com>";
		$subject  = "Payment Received";
		$message  = ' <html>
                     <body>
	Congratulations!You have just received the payment of AED ' . $paid . ' amount .
                            </body>
                        </html> ';
		$header_2 = '-f noreply@servuae.com';
		$message  = $this->template2($message);
		if (mail($to, $subject, $message, $headers, $header_2)) {
			return true;
		} else {
			return false;
		}
	}

	function interview($email, $message)
	{
		// Create email headers
		$headers = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1';
		$headers .= 'Reply-To: noreply@servuae.com' . "\r\n";
		$to       = $email;
		$from     = "From: ServU <noreply@servuae.com>";
		$subject  = "Interview Schedule";
		$header_2 = '-f noreply@servuae.com';
		$message  = $this->template2($message);
		if (mail($to, $subject, $message, $headers, $header_2)) {
			return true;
		} else {
			return false;
		}
	}

	function employer_registration($emp_email, $emp_password, $emp_name, $emp_contact_person, $emp_site, $contact_email)
	{
		// Create email headers
		$headers = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1';
		$headers .= 'Reply-To: noreply@servuae.com' . "\r\n";
		$to       = $emp_email;
		$from     = "From: ServU <noreply@servuae.com>";
		$subject  = "Employer Registration";
		$message  = ' <html>
                            <body>
                            Dear ' . $emp_name . ',<br>
	Congratulations!<br>
	You are successfully registered as employer in ServU Manpower.<br>
	<br>Email Address: ' . $emp_email . ' 
	<br>Password: ' . $emp_password . '
                            </body>
                        </html> ';
		$header_2 = '-f noreply@servuae.com';
		$this->employer_registration_admin($emp_email, $emp_name, $emp_contact_person, $emp_site, $contact_email);
		$message = $this->template2($message);
		if (mail($to, $subject, $message, $headers, $header_2)) {
			return true;
		} else {
			return false;
		}
	}

	function employer_registration_admin($emp_email, $emp_name, $emp_contact_person, $emp_site, $contact_email)
	{
		// Create email headers
		$headers = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1';
		$headers .= 'Reply-To: noreply@servuae.com' . "\r\n";
		$to       = trim(strtolower($contact_email));
		$from     = "From: ServU <noreply@servuae.com>";
		$subject  = "Employer Registration";
		$message  = ' <html>
                            <body>
	Dear Administration,
	<br>New employer has been registered in your system. Please note the details below:
	<br>Company Name: ' . $emp_name . '
	<br>Contact Person: ' . $emp_contact_person . '
	<br>Email: ' . $emp_email . '
	<br>Website URL: ' . $emp_site . '
	<br>For more details, Login to System.
                            </body>
                        </html>';
		$header_2 = '-f noreply@servuae.com';
		$message  = $this->template2($message);
		if (mail($to, $subject, $message, $headers, $header_2)) {
			return true;
		} else {
			return false;
		}
	}

	//for get password for employer
	function employer_forget_password($email, $emp_password, $emp_name)
	{
		$headers = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1';
		$headers .= 'Reply-To: noreply@servuae.com' . "\r\n";
		$to       = $email;
		$from     = "From: ServU <noreply@servuae.com>";
		$subject  = "Employer Forget Password";
		$header_2 = '-f noreply@servuae.com';
		$message  = ' <html>
                            <body>
							<p> Dear <strong> ' . $emp_name . '</strong>,<br>
										Your username / email : ' . $email . ',<br>
	Old Password : ' . base64_decode($emp_password) . ',<br >
								If You want to change the password Please Login with old Password then change new one .<br >
	Thank You using Servu .
                            </body>
                        </html> ';
		$message  = $this->template2($message);
		if (mail($to, $subject, $message, $headers, $header_2)) {
			return true;
		} else {
			return false;
		}
	}

	//for get password for Candidate
	function candidate_forget_password($email, $cand_password, $cand_name)
	{
		$headers = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1';
		$headers .= 'Reply-To: noreply@servuae.com' . "\r\n";
		$to       = $email;
		$from     = "From: ServU <noreply@servuae.com>";
		$subject  = "Candidate Forget Password";
		$message  = ' <html>
                            <body>
	Dear ' . $cand_name . ',<br>
	Your username / email : ' . $email . ',<br>
	Old Password :' . base64_decode($cand_password) . ',<br>
								If You want to change the password Please Login with old Password then change new one .<br>
	Thank You using Servu .
                            </body>
                        </html> ';
		$header_2 = '-f noreply@servuae.com';
		$message  = $this->template2($message);
		if (mail($to, $subject, $message, $headers, $header_2)) {
			return true;
		} else {
			return false;
		}
	}

	function candidate_registration($cand_email, $cand_password, $contact_email, $candidate_name)
	{
		// Create email headers
		$headers = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1';
		$headers .= 'Reply-To: noreply@servuae.com' . "\r\n";
		$to       = $cand_email;
		$from     = "From: ServU <noreply@servuae.com>";
		$subject  = "Candidate Registration";
		$header_2 = '-f noreply@servuae.com';
		$message  = ' <html>
                            <body>
                            Dear ' . $candidate_name . ',<br>
	Congratulations!<br>
	You are successfully registered as applicant in ServU Manpower.<br>
	<br>Email Address: ' . $cand_email . ' 
	<br>Password: ' . $cand_password . '.
					</body>
                        </html> ';
		$message  = $this->template2($message);
		$this->candidate_registration_admin($cand_email, $contact_email, $candidate_name);
		if (mail($to, $subject, $message, $headers, $header_2)) {
			return true;
		} else {
			return false;
		}
	}

	function candidate_registration_admin($cand_email, $contact_email, $candidate_name)
	{
		// Create email headers
		$headers = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1';
		$headers .= 'Reply-To: noreply@servuae.com' . "\r\n";
		$to       = $contact_email;
		$from     = "From: ServU <noreply@servuae.com>";
		$subject  = "Candidate Registration";
		$header_2 = '-f noreply@servuae.com';
		$message  = ' <html>
                            <body>
							<p>Dear Administration,
							<br>New candidate has been registered in your system. Please note the details below:
							<br>Candidate Name: ' . $candidate_name . '
							<br>Candidate Email: ' . $cand_email . '
							<br>For more details, Login to System.
							</body>
                        </html> ';
		$message  = $this->template2($message);
		if (mail($to, $subject, $message, $headers, $header_2)) {
			return true;
		} else {
			return false;
		}
	}

	function add_agency($agency_email)
	{
		// Create email headers
		$headers = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1';
		$headers .= 'Reply-To: noreply@servuae.com' . "\r\n";
		$to       = $agency_email;
		$from     = "From: ServU <noreply@servuae.com>";
		$subject  = "Agency  Registration";
		$header_2 = '-f noreply@servuae.com';
		$message  = ' <html>
                            <body>
	Thank you for registering for agency account . Good luck with the search .
                            </body>
                        </html> ';
		$message  = $this->template2($message);
		if (mail($to, $subject, $message, $headers, $header_2)) {
			return true;
		} else {
			return false;
		}
	}

	function visa_update($cand_email, $message)
	{
		$headers = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1';
		$headers .= 'Reply-To: noreply@servuae.com' . "\r\n";
		$to       = $cand_email;
		$from     = "From: ServU <noreply@servuae.com>";
		$subject  = "Visa Updated";
		$header_2 = '-f noreply@servuae.com';
		$message  = $this->template2($message);
		if (mail($to, $subject, $message, $headers, $header_2)) {
			return true;
		} else {
			return false;
		}
	}

	// send emaul script
	function forward_cv_to_employer($cv, $message, $emp_email)
	{
		$headers = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1';
		$headers .= 'Reply-To: noreply@servuae.com' . "\r\n";
		$to       = $emp_email;
		$from     = "From: ServU <noreply@servuae.com>";
		$subject  = "Forwarded CV";
		$header_2 = '-f noreply@servuae.com';
		$message  = $this->template2($message);
		if (mail($to, $subject, $message, $headers, $header_2)) {
			return true;
		} else {
			return false;
		}
//                
//		$filename = $cv;
//		$subject  = "Forwarded CV";
//		$file     = 'http://' . $_SERVER['HTTP_HOST'] . '/admin/' . $cv;
//		$content  = file_get_contents($file);
//		$content  = chunk_split(base64_encode($content));
//		$uid      = md5(uniqid(time()));
//		$name     = basename($file);
//// header
//		$header = "From: ServU <noreply@servuae.com>\r\n";
//		$header .= "Reply-To: noreply@servuae.com\r\n";
//		$header .= "MIME-Version: 1.0\r\n";
//		$header .= "Content-Type: multipart/mixed; boundary=\"" . $uid . "\"\r\n\r\n";
//// message & attachment
//		$message  = $this->template2($message);
//		$nmessage = "--" . $uid . "\r\n";
//		$nmessage .= "Content-type: text/html; charset=iso-8859-1\r\n";
//		$nmessage .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
//		$nmessage .= $message . "\r\n\r\n";
//		$nmessage .= "--" . $uid . "\r\n";
//		$nmessage .= "Content-Type: application/octet-stream; name=\"" . $filename . "\"\r\n";
//		$nmessage .= "Content-Transfer-Encoding: base64\r\n";
//		$nmessage .= "Content-Disposition: attachment; filename=\"" . $filename . "\"\r\n\r\n";
//		$nmessage .= $content . "\r\n\r\n";
//		$nmessage .= "--" . $uid . "--";
//		if (mail($emp_email, $subject, $nmessage, $header)) {
//			return true; // Or do something here
//		} else {
//			return false;
//		}
	}

	// send emaul script
	function apply_direct_job($filename, $cv_file, $message, $email)
	{
		$subject = "Direct Job Application";
		$content = file_get_contents($cv_file);
		$content = chunk_split(base64_encode($content));
		$uid     = md5(uniqid(time()));
// header
		$header = "From: ServU <noreply@servuae.com>\r\n";
		$header .= "Reply-To: noreply@servuae.com\r\n";
		$header .= "MIME-Version: 1.0\r\n";
		$header .= "Content-Type: multipart/mixed; boundary=\"" . $uid . "\"\r\n\r\n";
// message & attachment
		$message  = $this->template2($message);
		$nmessage = "--" . $uid . "\r\n";
		$nmessage .= "Content-type: text/html; charset=iso-8859-1\r\n";
		$nmessage .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
		$nmessage .= $message . "\r\n\r\n";
		$nmessage .= "--" . $uid . "\r\n";
		$nmessage .= "Content-Type: application/octet-stream; name=\"" . $filename . "\"\r\n";
		$nmessage .= "Content-Transfer-Encoding: base64\r\n";
		$nmessage .= "Content-Disposition: attachment; filename=\"" . $filename . "\"\r\n\r\n";
		$nmessage .= $content . "\r\n\r\n";
		$nmessage .= "--" . $uid . "--";
		if (mail($email, $subject, $nmessage, $header)) {
			return true; // Or do something here
		} else {
			return false;
		}
	}

	// send emaul script
	function daily_statistics_report($excel_report, $message, $email)
	{
		$email_to = $email . ', ';
		$email_to .= 'mijmaiel@servuae.com';
		$subject = "Daily Statistics Report";
//		$content_pdf   = chunk_split(base64_encode($pdf_report));
		$content_excel = chunk_split(base64_encode($excel_report));
		$uid           = md5(uniqid(time()));
// header
		$header = "From: ServU <noreply@servuae.com>\r\n";
		$header .= "Reply-To: noreply@servuae.com\r\n";
		$header .= "MIME-Version: 1.0\r\n";
		$header .= "Content-Type: multipart/mixed; boundary=\"" . $uid . "\"\r\n\r\n";
// message & attachment
		$message  = $this->template2($message);
		$nmessage = "--" . $uid . "\r\n";
		$nmessage .= "Content-type: text/html; charset=iso-8859-1\r\n";
		$nmessage .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
		$nmessage .= $message . "\r\n\r\n";
		$nmessage .= "--" . $uid . "\r\n";
		/*$nmessage .= "Content-Type: application/octet-stream; name=\"Daily_Statistics_Report_PDF.pdf\"\r\n";
		$nmessage .= "Content-Transfer-Encoding: base64\r\n";
		$nmessage .= "Content-Disposition: attachment; filename=\"Daily_Statistics_Report_PDF.pdf\"\r\n\r\n";
		$nmessage .= $content_pdf . "\r\n\r\n";
		$nmessage .= "--" . $uid . "\r\n";*/
		$nmessage .= "Content-Type: application/octet-stream; name=\"Daily_Statistics_report_Excel.xlsx\"\r\n";
		$nmessage .= "Content-Transfer-Encoding: base64\r\n";
		$nmessage .= "Content-Disposition: attachment; filename=\"Daily_Statistics_report_Excel.xlsx\"\r\n\r\n";
		$nmessage .= $content_excel . "\r\n\r\n";
		$nmessage .= "--" . $uid . "--";
		if (mail($email_to, $subject, $nmessage, $header)) {
			return true; // Or do something here
		} else {
			return false;
		}
	}

	function template2($message)
	{
		$data = '<html>
<head>
<meta name="viewport" content="width=device-width">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<title>Email Template</title>
<style>
/* -------------------------------------
    GLOBAL
------------------------------------- */
* {
  font-family: "Helvetica Neue", "Helvetica", Helvetica, Arial, sans-serif;
  font-size: 100%;
  line-height: 1.6em;
  margin: 0;
  padding: 0;
}

img {
  max-width: 600px;
}

body {
  -webkit-font-smoothing: antialiased;
  height: 100%;
  -webkit-text-size-adjust: none;
  width: 100% !important;
}


/* -------------------------------------
    ELEMENTS
------------------------------------- */
a {
  color: #348eda;
}

.btn-primary {
  Margin-bottom: 10px;
  width: auto !important;
}

.btn-primary td {
  background-color: #348eda; 
  border-radius: 25px;
  font-family: "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif; 
  font-size: 14px; 
  text-align: center;
  vertical-align: top; 
}

.btn-primary td a {
  background-color: #348eda;
  border: solid 1px #348eda;
  border-radius: 25px;
  border-width: 10px 20px;
  display: inline-block;
  color: #ffffff;
  cursor: pointer;
  font-weight: bold;
  line-height: 2;
  text-decoration: none;
}

.last {
  margin-bottom: 0;
}

.first {
  margin-top: 0;
}

.padding {
  padding: 10px 0;
}


/* -------------------------------------
    BODY
------------------------------------- */
table.body-wrap {
  padding: 20px;
  width: 100%;
}

table.body-wrap .container {
  border: 1px solid #f0f0f0;
  border-radius:5px;
}


/* -------------------------------------
    FOOTER
------------------------------------- */
table.footer-wrap {
  clear: both !important;
  width: 100%;  
}

.footer-wrap .container p {
  color: #666666;
  font-size: 12px;
  
}

table.footer-wrap a {
  color: #999999;
}


/* -------------------------------------
    TYPOGRAPHY
------------------------------------- */
h1, 
h2, 
h3 {
  color: #111111;
  font-family: "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif;
  font-weight: 200;
  line-height: 1.2em;
  margin: 40px 0 10px;
}

h1 {
  font-size: 36px;
}
h2 {
  font-size: 28px;
}
h3 {
  font-size: 22px;
  color:#348eda;
}

p, 
ul, 
ol {
  font-size: 14px;
  font-weight: normal;
  margin-bottom: 10px;
}

ul li, 
ol li {
  margin-left: 5px;
  list-style-position: inside;
}
strong {
color:#348eda;
}
.dark {
color:#184a89;
}

/* ---------------------------------------------------
    RESPONSIVENESS
------------------------------------------------------ */

/* Set a max-width, and make it display as block so it will automatically stretch to that width, but will also shrink down on a phone or something */
.container {
  clear: both !important;
  display: block !important;
  Margin: 0 auto !important;
  max-width: 600px !important;
}

/* Set the padding on the td rather than the div for Outlook compatibility */
.body-wrap .container {
  padding: 20px;
}

/* This should also be a block element, so that it will fill 100% of the .container */
.content {
  display: block;
  margin: 0 auto;
  max-width: 600px;
}

/* Lets make sure tables in the content area are 100% wide */
.content table {
  width: 100%;
}

</style>
</head>

<body bgcolor="#f6f6f6">

<!-- body -->
<table class="body-wrap" bgcolor="#f6f6f6">
  <tr>
    <td></td>
    <td class="container" bgcolor="#FFFFFF">

      <!-- content -->
      <div class="content">
      <table>
	  <tr>
          <td>
           <img src="http://servuae.com/img/servu-small.jpg" width="150" height="82" style="margin-left: -16px;" />
          </td>
        </tr>
        <tr>
          <td>
		   ' . $message . '
            <p>Have a lovely day.<br /><br /></p>
            <p>
<strong>Best Regards</strong>,<br /><br />

<span class="dark">ServU Team<br /><br />

P.O Box 90797<br />
Dubai, UAE</span><br />
<a href="http://www.servuae.com">www.servuae.com</a><br /><br />
 
<strong>T</strong> +971 4 269 3835<br />
<strong>F</strong> +971 4 266 5664</p>
          </td>
        </tr>
      </table>
      </div>
      <!-- /content -->
     
    </td>
    <td></td>
  </tr>
</table>
<!-- /body -->

<!-- footer -->
<table class="footer-wrap">
  <tr>
    <td></td>
    <td class="container">
      
      
      
    </td>
    <td></td>
  </tr>
</table>
<!-- /footer -->

</body>
</html>';

		return $data;
	}
//----------------------------------------//
}
?>