<?php
include_once("config.php");
include_once("sms.class.php");
include_once("email.php");
class Interview
{
	private $table_name = INTERVIEW_TABLE;

	// constructor
	public function __construct()
	{
		$this->connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this->connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}

	// adding new record
	public function add_interview_schedule($app_id, $app_type, $cand_id, $emp_id, $job_id, $interview_pers_name, $interview_date, $interview_start_time, $interview_end_time, $cand_mobile, $cand_email, $message)
	{
		if ($this->check_time_exists($interview_date, $interview_start_time, $interview_end_time)) {
			return "time_error";
		} else {
			$sql = sprintf("INSERT INTO %s (application_id, application_type, candidate_id, employer_id, job_applied_id, interview_pers_name, interview_date, interview_start_time, interview_end_time, interview_status, applicant_status, interview_comments) 
			VALUES (%d, %s, %d, %d, %d, %s, %s, %s, %s, %d, %s, %s)",
				$this->table_name,
				$this->val_string($app_id, "int"),
				$this->val_string($app_type),
				$this->val_string($cand_id, "int"),
				$this->val_string($emp_id, "int"),
				$this->val_string($job_id, "int"),
				$this->val_string($interview_pers_name),
				$this->val_string($interview_date),
				$this->val_string($interview_start_time),
				$this->val_string($interview_end_time),
				$this->val_string(0, "int"),
				$this->val_string("Pending"),
				$this->val_string(""));
			$query = mysqli_query($this->connection, $sql);
			if ($query) {
				$sms = new Sms();
				if ($sms->sms_limit_check()) // if limit is > 1 , returns true
				{
					$sms->send_sms('Insights', $cand_mobile, $message);
					$sms->deduct_sms_limit();
				}
				$send_email   = new Email();
				$email_status = $send_email->interview($cand_email, $message);
                               return true;				

			} else {
				return false;
			}
		}
	}

	// getting all records for table view
	public function get_all_interviews()
	{
		$sql = sprintf("SELECT * FROM %s"
                        . " JOIN ".REGD_APPLICANT_TABLE ." ON ".REGD_APPLICANT_TABLE.".reg_app_id = %s.application_id"
                        . " where  ".REGD_APPLICANT_TABLE.".status NOT IN ('deleted', 'rejected')"
                        . " order by %s.interview_id desc ",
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
	public function check_application_by_id($id, $type)
	{
		$sql = sprintf("SELECT * FROM %s WHERE application_id = %d AND application_type = %s AND status NOT IN ('deleted', 'rejected')",
			$this->table_name,
			$this->val_string($id, "int"),
			$this->val_string($type));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return true;
		} else {
			return false;
		}
	}

	// getting all records for table view
	public function check_agency_application_by_id($id, $type)
	{
		$sql = sprintf("SELECT * FROM %s WHERE candidate_id = %d AND application_type = %s AND status NOT IN ('deleted', 'rejected')",
			$this->table_name,
			$this->val_string($id, "int"),
			$this->val_string($type));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return true;
		} else {
			return false;
		}
	}

	// deleting record of specific id
	public function get_interview_by_id($int_id)
	{
		if ($this->check_if_exists($int_id)) {
			$sql = sprintf("SELECT * FROM %s WHERE interview_id = %d AND status NOT IN ('deleted', 'rejected')",
				$this->table_name,
				$this->val_string($int_id, "int"));
			$ins_res = mysqli_query($this->connection, $sql);
			if ($ins_res) {
				return $this->get_all_rows($ins_res);
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	// deleting record of specific id
	public function get_interview_for_agency_by_id($int_id)
	{
		if ($this->check_if_exists($int_id)) {
			$sql = sprintf("SELECT * FROM %s WHERE interview_id = %d AND application_type = %s AND status NOT IN ('deleted', 'rejected')",
				$this->table_name,
				$this->val_string($int_id, "int"),
				$this->val_string("agency"));
			$ins_res = mysqli_query($this->connection, $sql);
			if ($ins_res) {
				return $this->get_all_rows($ins_res);
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	// updating record of specific id
	public function update_interview($int_id, $interview_pers_name, $interview_date, $interview_start_time, $interview_end_time, $update_flag)
	{
		if ($this->check_if_exists($int_id)) {
			if ($update_flag == 1) {
				if ($this->check_time_exists($interview_date, $interview_start_time, $interview_end_time)) {
					return "time_error";
				}
			}
			$sql = sprintf("UPDATE %s SET interview_pers_name = %s, interview_date = %s, interview_start_time = %s, interview_end_time = %s WHERE interview_id = %d",
				$this->table_name,
				$this->val_string($interview_pers_name),
				$this->val_string($interview_date),
				$this->val_string($interview_start_time),
				$this->val_string($interview_end_time),
				$this->val_string($int_id, "int"));
			$query = mysqli_query($this->connection, $sql);
			if ($query) {
				return true;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	// updating record of specific id for interview status
	public function update_interview_status($int_id, $app_status, $int_comments, $email, $cand_mobile, $message)
	{
		if ($this->check_if_exists($int_id)) {
			$sql = sprintf("UPDATE %s SET interview_status = %d, applicant_status = %s, interview_comments = %s WHERE interview_id = %d",
				$this->table_name,
				$this->val_string(1, "int"),
				$this->val_string($app_status),
				$this->val_string($int_comments),
				$this->val_string($int_id, "int"));
			$query = mysqli_query($this->connection, $sql);
			if ($query) {
				$sms = new Sms();
				if ($sms->sms_limit_check()) // if limit is > 1 , returns true
				{
					$sms->send_sms('Insights', $cand_mobile, $message);
					$sms->deduct_sms_limit();
				}
				$send_email   = new Email();
				$email_status = $send_email->application_status_email($email, $message);

				return true;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	// deleting record of specific id
	public function delete_interview($int_id)
	{
		if ($this->check_if_exists($int_id)) {
			$sql = sprintf("DELETE FROM %s WHERE interview_id = %d",
				$this->table_name,
				$this->val_string($int_id, "int"));
			$query = mysqli_query($this->connection, $sql);
			if ($query) {
				return true;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	// checking if record exists
	public function check_time_exists($date, $start_time, $end_time)
	{
		$sql = sprintf("SELECT * FROM %s WHERE interview_date = %s AND interview_start_time = %s AND interview_end_time = %s AND status NOT IN ('deleted', 'rejected')",
			$this->table_name,
			$this->val_string($date),
			$this->val_string($start_time),
			$this->val_string($end_time));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return true;
		} else {
			return false;
		}
	}

	// checking if record exists
	public function check_if_exists($id)
	{
		$sql = sprintf("SELECT * FROM %s WHERE interview_id = %d",
			$this->table_name,
			$this->val_string($id, "int"));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return true;
		} else {
			return false;
		}
	}

	// getting all records for dashboard view
	public function get_all_interviews_this_month()
	{
		$sql = sprintf("SELECT * FROM %s "
                        . " JOIN ".REGD_APPLICANT_TABLE ." ON ".REGD_APPLICANT_TABLE.".reg_app_id = %s.application_id"
                        . " where MONTH(interview_date) = MONTH(NOW()) AND YEAR(interview_date) = YEAR(NOW())"
                        . " AND ".REGD_APPLICANT_TABLE.".status NOT IN ('deleted', 'rejected')"
                        . " order by %s.interview_id desc ",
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
	public function get_all_selected_applicants()
	{
		$sql = sprintf("SELECT * FROM %s "
                        . " JOIN ".REGD_APPLICANT_TABLE ." ON ".REGD_APPLICANT_TABLE.".reg_app_id = %s.application_id"
                        . " where applicant_status = %s "                      
                        . " AND ".REGD_APPLICANT_TABLE.".status NOT IN ('deleted', 'rejected')"
                        . " order by %s.interview_id desc ",                    
                            $this->table_name,
                            $this->table_name,
                            $this->val_string("accepted"),
                            $this->table_name,
                            $this->table_name
                        );
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	// getting all records for table view by employer id
	public function get_all_selected_applicants_by_employer($id)
	{
		$sql = sprintf("SELECT * FROM %s "
                        . " JOIN ".REGD_APPLICANT_TABLE ." ON ".REGD_APPLICANT_TABLE.".reg_app_id = %s.application_id"
                        . " where applicant_status = %s  AND employer_id = %d"                      
                        . " AND ".REGD_APPLICANT_TABLE.".status NOT IN ('deleted', 'rejected')"
                        . " order by %s.interview_id desc ",                        
                            $this->table_name,
                            $this->table_name,
                            $this->val_string("accepted"),
                            $this->val_string($id, "int"),
                            $this->table_name);
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	// getting all records for table view
	public function get_all_rejected_applicants()
	{
            $sql = sprintf("SELECT * FROM %s"
                    . " JOIN ".REGD_APPLICANT_TABLE ." ON ".REGD_APPLICANT_TABLE.".reg_app_id = %s.application_id"
                    . " WHERE applicant_status = %s  "                  
                    . " AND ".REGD_APPLICANT_TABLE.".status NOT IN ('rejected','deleted')",
                    $this->table_name,
                    $this->table_name,
                    $this->val_string("rejected"),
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
	public function get_all_rejected_applicants_by_employer($id)
	{
		$sql = sprintf("SELECT * FROM %s "
                        . " JOIN ".REGD_APPLICANT_TABLE ." ON ".REGD_APPLICANT_TABLE.".reg_app_id = %s.application_id"
                        . " WHERE applicant_status = %s  AND employer_id = %d "
                        
                        . " AND ".REGD_APPLICANT_TABLE.".status NOT IN ('rejected','deleted')",
                        $this->table_name,
			$this->table_name,
			$this->val_string("rejected"),
			$this->val_string($id, "int"));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	// getting all records for table view
	public function get_all_interviews_by_applicant_id($id)
	{
		$sql = sprintf("SELECT * FROM %s "
                        . " JOIN ".REGD_APPLICANT_TABLE ." ON ".REGD_APPLICANT_TABLE.".reg_app_id = %s.application_id"
                        . " WHERE candidate_id = %d AND application_type = %s  "
                        . " AND ".REGD_APPLICANT_TABLE.".status NOT IN ('deleted','rejected')",
			$this->table_name,
			$this->table_name,
			$this->val_string($id, "int"),
			$this->val_string("regd")
			);
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	// getting all records for table view
	public function get_all_selected_applicants_by_agency_id($id)
	{
		$sql = sprintf("SELECT * FROM %s WHERE application_id = %d AND application_type = %s AND applicant_status = %s  AND status NOT IN ('deleted', 'rejected')",
			$this->table_name,
			$this->val_string($id, "int"),
			$this->val_string("agency"),
			$this->val_string("accepted"));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	// getting all records for dashboard view
	public function get_all_selected_this_month()
	{
		$sql = sprintf("SELECT * FROM %s "
                        ." JOIN ".REGD_APPLICANT_TABLE ." ON ".REGD_APPLICANT_TABLE.".reg_app_id = %s.application_id"
                        ." WHERE MONTH(interview_date) = MONTH(NOW()) AND YEAR(interview_date) = YEAR(NOW()) AND applicant_status = %s "
                        . "  AND ".REGD_APPLICANT_TABLE.".status NOT IN ('deleted','rejected')",
			$this->table_name,
			$this->table_name,
			$this->val_string("accepted"));
		$ins_res = mysqli_query($this->connection, $sql);

		return mysqli_num_rows($ins_res);
	}

	// getting all records for dashboard view
	public function get_all_rejected_this_month()
	{
		$sql = sprintf("SELECT * FROM %s"
                        ." JOIN ".REGD_APPLICANT_TABLE ." ON ".REGD_APPLICANT_TABLE.".reg_app_id = %s.application_id"
                        ." WHERE MONTH(interview_date) = MONTH(NOW()) AND YEAR(interview_date) = YEAR(NOW()) AND applicant_status = %s "
                        ." AND ".REGD_APPLICANT_TABLE.".status NOT IN ('deleted','rejected')",
			$this->table_name,
			$this->table_name,
			$this->val_string("rejected"));
		$ins_res = mysqli_query($this->connection, $sql);

		return mysqli_num_rows($ins_res);
	}

	// function to get number of candidates applied for job
	public function get_total_interviews_conducted($job_id)
	{
		$sql     = sprintf("SELECT * FROM %s WHERE job_applied_id = %d",
			$this->table_name,
			$this->val_string($job_id, "int"));
		$ins_res = mysqli_query($this->connection, $sql);

		return mysqli_num_rows($ins_res);
	}

	// function to get number of candidates applied for job
	public function get_total_selected_candidates($job_id)
	{
		$sql     = sprintf("SELECT * FROM %s WHERE job_applied_id = %d AND interview_status = 'accepted'",
			$this->table_name,
			$this->val_string($job_id, "int"));
		$ins_res = mysqli_query($this->connection, $sql);

		return mysqli_num_rows($ins_res);
	}

	// function to get number of candidates applied for job
	public function get_total_rejected_candidates($job_id)
	{
		$sql     = sprintf("SELECT * FROM %s WHERE job_applied_id = %d AND interview_status = 'rejected'",
			$this->table_name,
			$this->val_string($job_id, "int"));
		$ins_res = mysqli_query($this->connection, $sql);

		return mysqli_num_rows($ins_res);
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