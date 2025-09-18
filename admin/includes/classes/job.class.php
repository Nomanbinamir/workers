<?php
include_once("config.php");
class Job
{
	private $table_name = JOB_TABLE;

	// constructor
	public function __construct()
	{
		$this->connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this->connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}

	// adding new record
	public function add_new_job($job_emp, $job_ind, $job_type, $job_title, $job_expr, $job_exp_type, $job_loc, $job_total, $job_desig, $job_timing, $job_salary, $job_detail, $job_post_date, $job_expiry, $job_status, $job_emp_detail)
	{
		$sql = sprintf("INSERT INTO %s (job_employer, job_ind, job_type, job_title, job_exp_type, job_exp_req, job_location, job_tot_pos, job_desig, job_timing, job_salary, job_details, job_post_date, job_expiry_date, job_status, job_emp_detail) 
		VALUES (%d, %d, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %d, %d)",
			$this->table_name,
			$this->val_string($job_emp, "int"),
			$this->val_string($job_ind, "int"),
			$this->val_string($job_type),
			$this->val_string($job_title),
			$this->val_string($job_exp_type),
			$this->val_string($job_expr),
			$this->val_string($job_loc),
			$this->val_string($job_total),
			$this->val_string($job_desig),
			$this->val_string($job_timing),
			$this->val_string($job_salary),
			$this->val_string($job_detail),
			$this->val_string($job_post_date),
			$this->val_string($job_expiry),
			$this->val_string($job_status, "int"),
			$this->val_string($job_emp_detail, "int"));
		$query = mysqli_query($this->connection, $sql);
		if ($query) {
			return true;
		} else {
			return false;
		}
	}

	// getting all records for table view
	public function get_all_jobs()
	{
		$sql = sprintf("SELECT * FROM %s JOIN " . EMPLOYER_TABLE . " ON %s.job_employer = " . EMPLOYER_TABLE . ".emp_id WHERE %s.job_status in(1,0) ORDER BY job_id DESC",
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

	public function get_all_jobs_by_position()
	{
		$sql = sprintf("SELECT * FROM %s JOIN " . EMPLOYER_TABLE . " ON %s.job_employer = " . EMPLOYER_TABLE . ".emp_id WHERE %s.job_status in(1,0) group by job_title ORDER BY job_id DESC",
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

	// getting all active records for frontpage view and search by job keyword
	public function get_all_jobs_by_keyword($keyword_search)
	{
		$keyword_search = '%' . $keyword_search . '%';
		$sql            = sprintf("SELECT * FROM %s JOIN " . EMPLOYER_TABLE . " ON %s.job_employer = " . EMPLOYER_TABLE . ".emp_id WHERE %s.job_status = 1 AND DATE_FORMAT(job_expiry_date, %s) >= DATE_FORMAT(NOW(), %s) AND job_title LIKE %s AND job_status in(1,0)",
			$this->table_name,
			$this->table_name,
			$this->table_name,
			$this->val_string("%Y-%m-%d"),
			$this->val_string("%Y-%m-%d"),
			$this->val_string($keyword_search));
		$ins_res        = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	// getting salery range records for table view
	public function get_all_jobs_by_salery($stat_salery, $end_salery)
	{
		$sql = sprintf("SELECT * FROM %s JOIN " . EMPLOYER_TABLE . " ON %s.job_employer = " . EMPLOYER_TABLE . ".emp_id WHERE job_salary BETWEEN %s AND %s AND job_status in(1,0)",
			$this->table_name,
			$this->table_name,
			$this->val_string($stat_salery),
			$this->val_string($end_salery));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	// getting salery range records for table view
	public function get_all_jobs_by_date($stat_date, $end_date)
	{
		$sql = sprintf("SELECT * FROM %s JOIN " . EMPLOYER_TABLE . " ON %s.job_employer = " . EMPLOYER_TABLE . ".emp_id WHERE job_salary BETWEEN %s AND %s AND job_status in(1,0)",
			$this->table_name,
			$this->table_name,
			$this->val_string($stat_date),
			$this->val_string($end_date));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	// getting all records for table view
	public function get_all_jobs_by_employer_id($id)
	{
		$sql = sprintf("SELECT * FROM %s WHERE job_employer = %d AND job_status in(1,0)",
			$this->table_name,
			$this->val_string($id, "int"));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	// getting all records for table view
	public function count_all_active_jobs_by_employer_id($id)
	{
		$sql = sprintf("SELECT job_id FROM %s WHERE job_employer = %d AND job_status = 1 AND DATE_FORMAT(job_expiry_date, %s) >= DATE_FORMAT(NOW(), %s)",
			$this->table_name,
			$this->val_string($id, "int"),
			$this->val_string("%Y-%m-%d"),
			$this->val_string("%Y-%m-%d"));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	// getting all active records for frontpage view
	public function get_all_active_jobs()
	{
		$sql = sprintf("SELECT * FROM %s JOIN " . EMPLOYER_TABLE . " ON %s.job_employer = " . EMPLOYER_TABLE . ".emp_id WHERE %s.job_status = 1 AND DATE_FORMAT(job_expiry_date, %s) >= DATE_FORMAT(NOW(), %s) AND %s.job_status in(1,0) ORDER BY job_id DESC",
			$this->table_name,
			$this->table_name,
			$this->table_name,
			$this->val_string("%Y-%m-%d"),
			$this->val_string("%Y-%m-%d"),
			$this->table_name);
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	// getting all active records for frontpage view
	public function get_last_three_active_jobs()
	{
		$sql = sprintf("SELECT * FROM %s  WHERE job_status = 1 and job_hot = 1 ORDER BY job_id DESC LIMIT 3",
			$this->table_name);
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	// getting all active records for frontpage view
	public function get_all_active_jobs_search($search_cat, $search_type, $salary_start, $salary_end, $seach_exp_level)
	{
		$sql = sprintf("SELECT * FROM %s JOIN " . EMPLOYER_TABLE . " ON %s.job_employer = " . EMPLOYER_TABLE . ".emp_id WHERE %s.job_status = 1 AND DATE_FORMAT(job_expiry_date, %s) >= DATE_FORMAT(NOW(), %s) AND  job_ind = %d AND  job_type = %s AND job_salary BETWEEN %s AND %s AND job_exp_type = %s",
			$this->table_name,
			$this->table_name,
			$this->table_name,
			$this->val_string("%Y-%m-%d"),
			$this->val_string("%Y-%m-%d"),
			$this->val_string($search_cat, "int"),
			$this->val_string($search_type),
			$this->val_string($salary_start),
			$this->val_string($salary_end),
			$this->val_string($seach_exp_level));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	// getting all records for table view
	public function get_job_by_id($id)
	{
		if ($this->check_if_exists($id)) {
			$sql = sprintf("SELECT * FROM %s WHERE job_id = %d AND job_status in(1,0)",
				$this->table_name,
				$this->val_string($id, "int"));
			$ins_res = mysqli_query($this->connection, $sql);
			if (mysqli_num_rows($ins_res) > 0) {
				return $this->get_all_rows($ins_res);
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	// getting all records for job deatail page view
	public function get_job_by_id_for_view($id)
	{
		if ($this->check_if_exists($id)) {
			$sql = sprintf("SELECT * FROM %s JOIN " . EMPLOYER_TABLE . " ON %s.job_employer = " . EMPLOYER_TABLE . ".emp_id WHERE job_id = %d AND job_status in(1,0)",
				$this->table_name,
				$this->table_name,
				$this->val_string($id, "int"));
			$ins_res = mysqli_query($this->connection, $sql);
			if (mysqli_num_rows($ins_res) > 0) {
				return $this->get_all_rows($ins_res);
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	// deleting record of specific id
	public function delete_job($int_id)
	{
		if ($this->check_if_exists($int_id)) {
			$sql = sprintf("DELETE FROM %s WHERE job_id = %d",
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

	// Upload record of specific id
	public function update_job($job_id, $job_emp, $job_ind, $job_type, $job_exp_type, $job_title, $job_expr, $job_loc, $job_total, $job_desig, $job_timing, $job_salary, $job_detail, $job_expiry, $job_status, $job_emp_detail)
	{
		if ($this->check_if_exists($job_id)) {
			$sql   = sprintf("UPDATE %s SET job_employer = %d, job_ind = %d, job_type = %s, job_exp_type = %s, job_title = %s, job_exp_req = %s, job_location = %s, job_tot_pos = %s, job_desig = %s, job_timing = %s, job_salary = %s, job_details = %s, job_expiry_date = %s, job_status = %d, job_emp_detail = %d WHERE job_id = %d",
				$this->table_name,
				$this->val_string($job_emp, "int"),
				$this->val_string($job_ind, "int"),
				$this->val_string($job_type),
				$this->val_string($job_exp_type),
				$this->val_string($job_title),
				$this->val_string($job_expr),
				$this->val_string($job_loc),
				$this->val_string($job_total),
				$this->val_string($job_desig),
				$this->val_string($job_timing),
				$this->val_string($job_salary),
				$this->val_string($job_detail),
				$this->val_string($job_expiry),
				$this->val_string($job_status, "int"),
				$this->val_string($job_emp_detail, "int"),
				$this->val_string($job_id, "int"));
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

	// suspending user of specific id
	public function suspend_job($job_id, $sus_id)
	{
		if ($this->check_if_exists($job_id)) {
			$sql = sprintf("UPDATE %s SET job_status = %d WHERE job_id = %d",
				$this->table_name,
				$this->val_string($sus_id, "int"),
				$this->val_string($job_id, "int"));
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

	// Hot jobs states active or inactive opration
	public function hot_job_by_id($job_id, $hot_id)
	{
		if ($this->check_if_exists($job_id)) {
			$sql = sprintf("UPDATE %s SET job_hot = %d WHERE job_id = %d",
				$this->table_name,
				$this->val_string($hot_id, "int"),
				$this->val_string($job_id, "int"));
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
	public function check_if_exists($id)
	{
		$sql = sprintf("SELECT * FROM %s WHERE job_id = %d",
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
	public function get_all_jobs_this_month()
	{
		$sql = sprintf("SELECT * FROM %s",
			$this->table_name);
		$ins_res = mysqli_query($this->connection, $sql);

		return mysqli_num_rows($ins_res);
	}

	// getting all records for dashboard view
	public function get_all_jobs_this_week($week_dates)
	{
		$data = array();
		foreach ($week_dates AS $row) {
			$sql = sprintf("SELECT * FROM %s WHERE DATE_FORMAT(job_add_datetime, %s) = '{$row}'",
				$this->table_name,
				$this->val_string('%Y-%m-%d'),
				$this->table_name);
			$ins_res = mysqli_query($this->connection, $sql);
			if (mysqli_num_rows($ins_res) > 0) {
				$data[] = mysqli_num_rows($ins_res);
			} else {
				$data[] = 0;
			}
		}

		return implode($data, ",");
	}

	// getting all records for table view
	public function get_all_jobs_by_employer_id_and_daterange($id, $start_date, $end_date)
	{
		$sql = sprintf("SELECT * FROM %s join " . EMPLOYER_TABLE . " on " . EMPLOYER_TABLE . ".emp_id = %s.job_employer WHERE job_employer = %d "
			. "AND job_status IN(1,0) "
			. "AND (job_post_date BETWEEN '$start_date' AND '$end_date')",
			$this->table_name,
			$this->table_name,
			$this->val_string($id, "int"),
			$this->val_string($id, "int"));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	public function get_all_jobs_by_category_id_and_daterange($cat_id, $start_date, $end_date)
	{
		$sql = sprintf("SELECT * FROM %s join " . CATEGORY_TABLE . " on " . CATEGORY_TABLE . ".cat_id = %s.job_ind WHERE job_ind = %d AND job_status IN(1,0) AND (job_post_date BETWEEN '$start_date' AND '$end_date')",
			$this->table_name,
			$this->table_name,
			$this->val_string($cat_id, "int"));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}
//	public function get_all_jobs_by_nationality_and_daterange($nationality_id, $start_date, $end_date) {
//		$sql = sprintf("SELECT * FROM %s join ".COUNTRIES_TABLE." on ".COUNTRIES_TABLE.".country_id = %s.job_ind WHERE job_ind = %d AND job_status IN(1,0) AND (job_post_date BETWEEN '$start_date' AND '$end_date')",
//			$this->table_name,
//			$this->table_name,
//			$this->val_string($cat_id, "int"));
//
//		$ins_res = mysqli_query($this->connection, $sql);
//
//		if(mysqli_num_rows($ins_res) > 0) {
//			return $this->get_all_rows($ins_res);
//		}
//		else {
//			return false;
//		}
//	}
//	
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