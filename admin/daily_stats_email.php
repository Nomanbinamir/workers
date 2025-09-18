<?php
require_once('includes/classes/email.php');
require_once('includes/classes/employer.class.php');
require_once('includes/classes/job.class.php');
require_once('includes/classes/regd_applicant.class.php');
require_once('includes/classes/category.class.php');
require_once('includes/classes/candidate.class.php');
require_once("includes/classes/contact.class.php");
require_once("includes/classes/countries.class.php");
// PDF
//require_once('includes/tcpdf/tcpdf.php');
// PHP Excel
require_once('includes/php_excel/PHPExcel/IOFactory.php');
$employer   = new Employer();
$job        = new Job();
$applicants = new RegisteredApplicant();
$categories = new Category();
$candidates = new Candidate();
$countries  = new Countries();
// Report 1
$data_report_1        = '<table border="1" cellpadding="5">
<tr>
<td colspan="5" align="center" style="color: #174084;">Employer Summary</td>
</tr>
<tr style="color: #174084;">
<th>Date</th>
<td colspan="4">' . date('d-m-Y', strtotime('today')) . '</td>
</tr>
<tr style="background-color: #0096da; color: white;" align="center">
<th>Employer Name</th>
<th># Jobs</th>
<th># CV\'s today</th>
<th># CV\'s until yesterday</th>
<th>Total CV\'s</th>
</tr>';
$all_employers        = $employer->get_all_active_employers();
$grand_total_report_1 = 0;
$array_report_1       = array();
$i                    = 0;
foreach ($all_employers as $key => $row_employer) {
	$data_report_1 .= '<tr><td>' . $row_employer['emp_name'] . '</td>';
	$total_jobs       = $job->count_all_active_jobs_by_employer_id($row_employer['emp_id']);
	$employer_job_ids = implode(',', array_column($total_jobs, 'job_id'));
	$data_report_1 .= '<td align="center">' . count($total_jobs) . '</td>';
	if (count($total_jobs) > 0) {
		$total_cv_today     = $applicants->get_total_candidates_applied_report_job_id($employer_job_ids, date('Y-m-d', strtotime('today')));
		$total_cv_yesterday = $applicants->get_total_candidates_applied_report_job_id($employer_job_ids, date('Y-m-d', strtotime('yesterday')), 1);
		$data_report_1 .= '<td align="center">' . $total_cv_today[0]['total_cvs'] . '</td>';
		$data_report_1 .= '<td align="center">' . $total_cv_yesterday[0]['total_cvs'] . '</td>';
		$total_cvs = $total_cv_today[0]['total_cvs'] + $total_cv_yesterday[0]['total_cvs'];
		$data_report_1 .= '<td align="center">' . $total_cvs . '</td>';
		$grand_total_report_1 += $total_cvs;
		$array_report_1[$i]['emp_name']      = $row_employer['emp_name'];
		$array_report_1[$i]['total_jobs']    = count($total_jobs);
		$array_report_1[$i]['cvs_today']     = $total_cv_today[0]['total_cvs'];
		$array_report_1[$i]['cvs_yesterday'] = $total_cv_yesterday[0]['total_cvs'];
		$array_report_1[$i]['total_cvs']     = $total_cvs;
	} else {
		$data_report_1 .= '<td align="center">0</td>';
		$data_report_1 .= '<td align="center">0</td>';
		$data_report_1 .= '<td align="center">0</td>';
		$array_report_1[$i]['emp_name']      = $row_employer['emp_name'];
		$array_report_1[$i]['total_jobs']    = count($total_jobs);
		$array_report_1[$i]['cvs_today']     = 0;
		$array_report_1[$i]['cvs_yesterday'] = 0;
		$array_report_1[$i]['total_cvs']     = 0;
	}
	$i++;
	$data_report_1 .= '</tr>';
}
$data_report_1 .= '<tr>
<td colspan="4" align="center" style="color: #174084; font-weight: bold;">Grand Total</td>
<td align="center">' . $grand_total_report_1 . '</td>
</tr>
</table>';
// Report 1
// Report 2
$data_report_2                = '<table border="1" cellpadding="5">
<tr>
<td colspan="4" align="center" style="color: #174084;">Applicant Summary</td>
</tr>
<tr style="color: #174084;"><th>Date</th><td colspan="3">' . date('d-m-Y', strtotime('today')) . '</td></tr>
<tr>
<th rowspan="2" align="center"># CV\'s</th>
<th style="background-color: #0096da; color: white;" align="center"># CV\'s today</th>
<th style="background-color: #0096da; color: white;" align="center"># CV\'s until yesterday</th>
<th style="background-color: #0096da; color: white;" align="center">Total CV\'s</th>
</tr>
<tr>';
$total_cv_today               = $applicants->get_total_candidates_applied_by_date(date('Y-m-d', strtotime('today')));
$total_cv_yesterday           = $applicants->get_total_candidates_applied_by_date(date('Y-m-d', strtotime('yesterday')), 1);
$total_cv_today_app_sum_1     = $total_cv_today[0]['total_cvs'];
$total_cv_yesterday_app_sum_1 = $total_cv_yesterday[0]['total_cvs'];
$data_report_2 .= '<td align="center">' . $total_cv_today_app_sum_1 . '</td>
<td align="center">' . $total_cv_yesterday_app_sum_1 . '</td>';
$total_cvs_app_sum_1 = $total_cv_today_app_sum_1 + $total_cv_yesterday_app_sum_1;
$data_report_2 .= '<td align="center">' . $total_cvs_app_sum_1 . '</td>
</tr>
<tr>
<td colspan="4"></td>
</tr>
<tr>
<th style="background-color: #0096da; color: white;" align="center">Category Name</th>
<th style="background-color: #0096da; color: white;" align="center"># CV\'s today</th>
<th style="background-color: #0096da; color: white;" align="center"># CV\'s until yesterday</th>
<th style="background-color: #0096da; color: white;" align="center">Total CV\'s</th>
</tr>';
$all_categories        = $categories->get_all_category();
$grand_total_app_sum_2 = 0;
$array_report_2        = array();
$i                     = 0;
foreach ($all_categories as $key => $row_category) {
	$total_cv_today_cat_id     = $applicants->get_total_candidates_applied_by_category_date($row_category['cat_id'], date('Y-m-d', strtotime('today')));
	$total_cv_yesterday_cat_id = $applicants->get_total_candidates_applied_by_category_date($row_category['cat_id'], date('Y-m-d', strtotime('yesterday')), 1);
	if ($total_cv_today_cat_id[0]['total_cvs'] > 0 || $total_cv_yesterday_cat_id[0]['total_cvs'] > 0) {
		$data_report_2 .= '<tr>
<td>' . $row_category['cat_name'] . '</td>
<td align="center">' . $total_cv_today_cat_id[0]['total_cvs'] . '</td>
<td align="center">' . $total_cv_yesterday_cat_id[0]['total_cvs'] . '</td>';
		$total_cvs = $total_cv_today_cat_id[0]['total_cvs'] + $total_cv_yesterday_cat_id[0]['total_cvs'];
		$data_report_2 .= '<td align="center">' . $total_cvs . '</td>
</tr>';
		$grand_total_app_sum_2 += $total_cvs;
		$array_report_2[$i]['cat_name']      = $row_category['cat_name'];
		$array_report_2[$i]['cvs_today']     = $total_cv_today_cat_id[0]['total_cvs'];
		$array_report_2[$i]['cvs_yesterday'] = $total_cv_yesterday_cat_id[0]['total_cvs'];
		$array_report_2[$i]['total_cvs']     = $total_cvs;
		$i++;
	}
}
$data_report_2 .= '<tr>
<td colspan="3" align="center" style="color: #174084; font-weight: bold;">Grand Total</td>
<td align="center">' . $grand_total_app_sum_2 . '</td>
</tr>
<tr>
<td colspan="4"></td>
</tr>
<tr>
<th style="background-color: #0096da; color: white;" align="center">Nationality</th>
<th style="background-color: #0096da; color: white;" align="center"># CV\'s today</th>
<th style="background-color: #0096da; color: white;" align="center"># CV\'s until yesterday</th>
<th style="background-color: #0096da; color: white;" align="center">Total CV\'s</th>
</tr>';
$grand_total_app_sum_2_2 = 0;
$array_country_1         = array();
$all_countries           = $countries->get_all_countries();
$i                       = 0;
foreach ($all_countries as $key => $row_country) {
	$total_cv_today_cand_id     = $candidates->get_all_candidates_by_nationality_report(1, $row_country['country_id'], date('Y-m-d', strtotime('today')));
	$total_cv_yesterday_cand_id = $candidates->get_all_candidates_by_nationality_report(1, $row_country['country_id'], date('Y-m-d', strtotime('yesterday')), 1);
	if ($total_cv_today_cand_id[0]['total_cvs'] > 0 || $total_cv_yesterday_cand_id[0]['total_cvs'] > 0) {
		$data_report_2 .= '<tr>
<td>' . $row_country['country_name'] . '</td>
<td align="center">' . $total_cv_today_cand_id[0]['total_cvs'] . '</td>
<td align="center">' . $total_cv_yesterday_cand_id[0]['total_cvs'] . '</td>';
		$total_cvs = $total_cv_today_cand_id[0]['total_cvs'] + $total_cv_yesterday_cand_id[0]['total_cvs'];
		$data_report_2 .= '<td align="center">' . $total_cvs . '</td>
</tr>';
		$grand_total_app_sum_2_2 += $total_cvs;
		$array_country_1[$i]['country_name']  = $row_country['country_name'];
		$array_country_1[$i]['cvs_today']     = $total_cv_today_cand_id[0]['total_cvs'];
		$array_country_1[$i]['cvs_yesterday'] = $total_cv_yesterday_cand_id[0]['total_cvs'];
		$array_country_1[$i]['total_cvs']     = $total_cvs;
		$i++;
	}
}
$data_report_2 .= '<tr>
<td colspan="3" align="center" style="color: #174084; font-weight: bold;">Grand Total</td>
<td align="center">' . $grand_total_app_sum_2_2 . '</td>
</tr>
</table>';
// Report 2
/*$pdf = new TCPDF("P", PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetTitle('Daily Statistics Report');
$pdf->SetSubject('Daily Statistics Report');
$pdf->SetHeaderData('logo_main.png', PDF_HEADER_LOGO_WIDTH);
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
$pdf->SetAutoPageBreak(true, PDF_MARGIN_BOTTOM);
$pdf->AddPage('L');
$pdf->writeHTML($data_report_1, true, false, true, false, '');
$pdf->AddPage('P');
$pdf->writeHTML($data_report_2, true, false, true, false, '');
$pdf->lastPage();
$daily_report_pdf = $pdf->Output('Daily_Statistics_Report_PDF', 'S');*/
// PHP Excel code starts here
$objReader   = PHPExcel_IOFactory::createReader('Excel2007');
$objPHPExcel = $objReader->load("includes/php_excel/Daily_status_reports_templates.xlsx");
$objPHPExcel->setActiveSheetIndex(0);
$objPHPExcel->getActiveSheet()->setCellValue('B2', date('d-m-Y', strtotime('today')));
$baseRow = 5;
$row     = 0;
if (!empty($array_report_1)) {
	foreach ($array_report_1 as $r => $dataRow) {
		$row = $baseRow + $r;
		$objPHPExcel->getActiveSheet()->insertNewRowBefore($row, 1);
		$objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $dataRow['emp_name'])
					->setCellValue('B' . $row, $dataRow['total_jobs'])
					->setCellValue('C' . $row, $dataRow['cvs_today'])
					->setCellValue('D' . $row, $dataRow['cvs_yesterday'])
					->setCellValue('E' . $row, $dataRow['total_cvs']);
	}
	$objPHPExcel->getActiveSheet()->removeRow($baseRow - 1, 1);
	$objPHPExcel->getActiveSheet()->setCellValue('E' . $row, $grand_total_report_1);
}
$objPHPExcel->setActiveSheetIndex(1);
$row = 0;
$objPHPExcel->getActiveSheet()->setCellValue('B2', date('d-m-Y', strtotime('today')));
$objPHPExcel->getActiveSheet()->setCellValue('B4', $total_cv_today_app_sum_1)
			->setCellValue('C4', $total_cv_yesterday_app_sum_1)
			->setCellValue('D4', $total_cvs_app_sum_1);
$baseRow = 8;
if (!empty($array_report_2)) {
	foreach ($array_report_2 as $r => $dataRow) {
		$row = $baseRow + $r;
		$objPHPExcel->getActiveSheet()->insertNewRowBefore($row, 1);
		$objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $dataRow['cat_name'])
					->setCellValue('B' . $row, $dataRow['cvs_today'])
					->setCellValue('C' . $row, $dataRow['cvs_yesterday'])
					->setCellValue('D' . $row, $dataRow['total_cvs']);
	}
	$objPHPExcel->getActiveSheet()->removeRow($baseRow - 1, 1);
	$objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $grand_total_app_sum_2);
	$baseRow = $row + 4;
} else {
	$baseRow = 12;
}
if (!empty($array_country_1)) {
	foreach ($array_country_1 as $r => $dataRow) {
		$row = $baseRow + $r;
		$objPHPExcel->getActiveSheet()->insertNewRowBefore($row, 1);
		$objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $dataRow['country_name'])
					->setCellValue('B' . $row, $dataRow['cvs_today'])
					->setCellValue('C' . $row, $dataRow['cvs_yesterday'])
					->setCellValue('D' . $row, $dataRow['total_cvs']);
	}
	$objPHPExcel->getActiveSheet()->removeRow($baseRow - 1, 1);
	$objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $grand_total_app_sum_2_2);
}
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
//ob_start();
$objWriter->save('php://output');
$daily_report_excel = ob_get_clean();
// email sending code
$email   = new Email();
$contact = new Contact();
$contact = $contact->get_all_contact();
$message = '<p>Dear Administrator,<br>
				<p>Kindly check the attached files for Daily Statistics Report.</p>';
//$email->daily_statistics_report($daily_report_pdf, $daily_report_excel, $message, trim(strtolower($contact[0]['contact_email'])));
$email->daily_statistics_report($daily_report_excel, $message, trim(strtolower($contact[0]['contact_email'])));