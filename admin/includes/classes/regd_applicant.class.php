<?php
include_once("config.php");
include_once("email.php");
class RegisteredApplicant
{
	private $table_name = REGD_APPLICANT_TABLE;

// constructor	
	public function __construct()
	{
		$this->connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this->connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}

// Update application reject or delete		
	public function set_applicant_status($app_id, $status, $reason, $email)
	{
		$sql     = sprintf("UPDATE %s SET status = %s, reason = %s "
			. "WHERE reg_app_id = %d ",
			$this->table_name,
			$this->val_string($status),
			$this->val_string($reason),
			$this->val_string($app_id, "int"));
		$ins_res = mysqli_query($this->connection, $sql);
		if ($ins_res) {
			$sql     = sprintf("UPDATE " . INTERVIEW_TABLE . " SET status = %s "
				. "WHERE application_id = %d ",
				$this->val_string($status),
				$this->val_string($app_id, "int"));
			$ins_res = mysqli_query($this->connection, $sql);
			if ($status == 'deleted') {
				$message      = 'Dear Applicant. <br>
    We are sorry to inform you that you application will not be considered at this time reason being Job post has been fulfilled.<br> 
    We have your CV.<br> 
    We will consider you for Next vacancy if matches the cretiria. ';
				$send_email   = new Email();
				$email_status = $send_email->application_status_deleted($email, $message);
			}

			return true;
		} else {
			return false;
		}
	}

	// adding new record
	public function add_new_regd_applicant($job_id, $cand_id)
	{
		if ($this->check_if_already_applied($cand_id, $job_id)) {
			$sql   = sprintf("INSERT INTO %s (app_job_id, reg_cand_id) VALUES (%d, %d)"
				, $this->table_name,
				$this->val_string($job_id, "int"),
				$this->val_string($cand_id, "int"));
			$query = mysqli_query($this->connection, $sql);
			if ($query) {
				return true;
			} else {
				return false;
			}
		} else {
			return "error_applied";
		}
	}

	// getting all records for table view
	public function get_all_registered_applicants()
	{
		$sql     = sprintf("SELECT * FROM %s JOIN " . CANDIDATE_TABLE . " ON %s.reg_cand_id = " . CANDIDATE_TABLE . ".cand_id JOIN " . JOB_TABLE . " ON %s.app_job_id = " . JOB_TABLE . ".job_id JOIN " . EMPLOYER_TABLE . " ON " . JOB_TABLE . ".job_employer = " . EMPLOYER_TABLE . ".emp_id " . "where %s.status NOT IN ('deleted', 'rejected') AND " . JOB_TABLE . ".job_status = 1",
			$this->table_name,
			$this->table_name,
			$this->table_name,
			$this->table_name);
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	// getting all records for table view
	public function get_registered_applicants_by_id($id, $job)
	{
		$sql     = sprintf("SELECT * FROM %s JOIN " . CANDIDATE_TABLE . " ON %s.reg_cand_id = " . CANDIDATE_TABLE . ".cand_id JOIN " . JOB_TABLE . " ON %s.app_job_id = " . JOB_TABLE . ".job_id JOIN " . EMPLOYER_TABLE . " ON " . JOB_TABLE . ".job_employer = " . EMPLOYER_TABLE . ".emp_id WHERE %s.reg_cand_id = %d and " . JOB_TABLE . ".job_id = %d  and %s.status NOT IN ('deleted', 'rejected') AND " . JOB_TABLE . ".job_status = 1",
			$this->table_name,
			$this->table_name,
			$this->table_name,
			$this->table_name,
			$this->val_string($id, "int"),
			$this->val_string($job, "int"),
			$this->table_name
		);
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

// getting all records for table view		
	public function get_registered_applicants_by_canditate_id($id)
	{
		$sql     = sprintf("SELECT * FROM %s JOIN " . CANDIDATE_TABLE . " ON %s.reg_cand_id = " . CANDIDATE_TABLE . ".cand_id JOIN " . JOB_TABLE . " ON %s.app_job_id = " . JOB_TABLE . ".job_id JOIN " . EMPLOYER_TABLE . " ON " . JOB_TABLE . ".job_employer = " . EMPLOYER_TABLE . ".emp_id WHERE %s.reg_cand_id = %d AND %s.status NOT IN ('deleted', 'rejected') AND " . JOB_TABLE . ".job_status = 1",
			$this->table_name,
			$this->table_name,
			$this->table_name,
			$this->table_name,
			$this->val_string($id, "int"),
			$this->table_name);
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	// getting record of specific ID for employer
	public function get_specific_id_record($id)
	{
		$sql     = sprintf("SELECT * FROM %s "
			. "JOIN " . CANDIDATE_TABLE . " ON %s.reg_cand_id = " . CANDIDATE_TABLE . ".cand_id "
			. "JOIN " . JOB_TABLE . " ON %s.app_job_id = " . JOB_TABLE . ".job_id "
			. "JOIN " . EMPLOYER_TABLE . " ON " . JOB_TABLE . ".job_employer = " . EMPLOYER_TABLE . ".emp_id "
			. "JOIN " . CATEGORY_TABLE . " ON %s.reg_cand_id = " . CATEGORY_TABLE . ".cat_id "
			. "JOIN " . COUNTRIES_TABLE . " ON " . CANDIDATE_TABLE . ".cand_nat = " . COUNTRIES_TABLE . ".country_id "
			. "WHERE " . JOB_TABLE . ".job_employer = %d AND %s.status NOT IN ('deleted', 'rejected') AND " . JOB_TABLE . ".job_status = 1",
			$this->table_name,
			$this->table_name,
			$this->table_name,
			$this->table_name,
			$this->val_string($id, "int"),
			$this->table_name
		);
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

// getting record of specific ID for employee	
	public function get_recd_specific_employee($id, $app_id = '')
	{
		$sql     = sprintf("SELECT * FROM %s JOIN " . CANDIDATE_TABLE . " ON %s.reg_cand_id = " . CANDIDATE_TABLE . ".cand_id JOIN " . CATEGORY_TABLE . " ON " . CANDIDATE_TABLE . ".cand_ind = " . CATEGORY_TABLE . ".cat_id JOIN " . JOB_TABLE . " ON %s.app_job_id = " . JOB_TABLE . ".job_id JOIN " . EMPLOYER_TABLE . " ON " . JOB_TABLE . ".job_employer = " . EMPLOYER_TABLE . ".emp_id JOIN " . COUNTRIES_TABLE . " ON " . CANDIDATE_TABLE . ".cand_nat = " . COUNTRIES_TABLE . ".country_id WHERE %s.reg_cand_id = %d and %s.reg_app_id = %d AND %s.status NOT IN ('deleted', 'rejected')",
			$this->table_name,
			$this->table_name,
			$this->table_name,
			$this->table_name,
			$this->val_string($id, "int"),
			$this->table_name,
			$this->val_string($app_id, "int"),
			$this->table_name);
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

// getting all records for dashboard view
	public function get_all_registered_applicants_this_week($week_dates)
	{
		$data = array();
		foreach ($week_dates AS $row) {
			$sql     = sprintf("SELECT * FROM %s WHERE DATE_FORMAT(reg_app_add_datetime, %s) = '{$row}' AND %s.status NOT IN ('deleted', 'rejected')",
				$this->table_name,
				$this->val_string('%Y-%m-%d'),
				$this->table_name, $this->table_name);
			$ins_res = mysqli_query($this->connection, $sql);
			if (mysqli_num_rows($ins_res) > 0) {
				$data[] = mysqli_num_rows($ins_res);
			} else {
				$data[] = 0;
			}
		}

		return implode($data, ",");
	}

	// function to get number of candidates applied for job
	public function get_total_candidates_applied($job_id)
	{
		$sql     = sprintf("SELECT * FROM %s WHERE app_job_id = %d",
			$this->table_name,
			$this->val_string($job_id, "int"));
		$ins_res = mysqli_query($this->connection, $sql);

		return mysqli_num_rows($ins_res);
	}

	public function get_total_candidates_applied_report_job_id($job_ids, $date, $yesterday = 0)
	{
		if ($yesterday == 0) {
			$query = 'DATE_FORMAT(A.reg_app_add_datetime, %s) = %s';
		} else {
			$query = 'DATE_FORMAT(A.reg_app_add_datetime, %s) <= %s';
		}
		$sql     = sprintf("SELECT COUNT(reg_app_id) AS total_cvs FROM %s AS A JOIN " . CANDIDATE_TABLE . " AS B ON A.reg_cand_id = B.cand_id WHERE A.app_job_id IN (%s) AND " . $query . " AND A.status = 'active' AND B.cand_status = 1",
			$this->table_name,
			str_replace("'", "", $this->val_string($job_ids)),
			$this->val_string("%Y-%m-%d"),
			$this->val_string($date));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	public function get_total_candidates_applied_by_date($date, $yesterday = 0)
	{
		if ($yesterday == 0) {
			$query = 'DATE_FORMAT(cand_add_datetime, %s) = %s';
		} else {
			$query = 'DATE_FORMAT(cand_add_datetime, %s) <= %s';
		}
		$sql     = sprintf("SELECT COUNT(cand_id) AS total_cvs FROM " . CANDIDATE_TABLE . " WHERE " . $query . " AND cand_status = 1",
			$this->val_string("%Y-%m-%d"),
			$this->val_string($date));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	public function get_total_candidates_applied_by_category_date($cat_id, $date, $yesterday = 0)
	{
		if ($yesterday == 0) {
			$query = 'DATE_FORMAT(cand_add_datetime, %s) = %s';
		} else {
			$query = 'DATE_FORMAT(cand_add_datetime, %s) <= %s';
		}
		$sql     = sprintf("SELECT COUNT(cand_id) AS total_cvs FROM " . CANDIDATE_TABLE . " WHERE " . $query . " AND cand_status = 1 AND FIND_IN_SET(%d , cand_ind)",
			$this->val_string("%Y-%m-%d"),
			$this->val_string($date),
			$this->val_string($cat_id, 'int'));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	public function get_total_candidates_applied_report_cand_id($cand_id, $date)
	{
		$sql     = sprintf("SELECT COUNT(reg_app_id) AS total_cvs FROM %s WHERE reg_cand_id IN (" . $cand_id . ") AND DATE_FORMAT(reg_app_add_datetime, %s) = %s",
			$this->table_name,
			$this->val_string("%Y-%m-%d"),
			$this->val_string($date));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	public function check_if_already_applied($cand_id, $job_id)
	{
		$sql     = sprintf("SELECT * FROM %s WHERE reg_cand_id = %d AND app_job_id = %d  AND %s.status NOT IN ('deleted', 'rejected')",
			$this->table_name,
			$this->val_string($cand_id, "int"),
			$this->val_string($job_id, "int"),
			$this->table_name);
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return false;
		} else {
			return true;
		}
	}

	// validate string
	function val_string($value, $type = "")
	{
		$value = (!get_magic_quotes_gpc()) ? addslashes($value) : $value;
		switch ($type) {
			case "int":
				$value = ($value != "") ? intval($value) : null;
				break;
			default:
				$value = ($value != "") ? "'" . $value . "'" : "''";
		}

		return $value;
	}

	// getting all rows from resultset
	function get_all_rows($result)
	{
		$rows = array();
		while ($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}

		return $rows;
	}
}
?>