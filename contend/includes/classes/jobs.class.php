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

	public function get_all_active_jobs()
	{
		$sql     = sprintf("SELECT * FROM %s JOIN " . EMPLOYER_TABLE . " ON %s.job_employer = " . EMPLOYER_TABLE . ".emp_id WHERE %s.job_status = 1 AND DATE_FORMAT(job_expiry_date, %s) >= DATE_FORMAT(NOW(), %s) AND %s.job_status in(1,0) ORDER BY job_id DESC",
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
	public function get_all_hot_jobs()
	{
		$sql     = sprintf("SELECT * FROM %s  WHERE job_status = 1 and job_hot = 1 ORDER BY job_id DESC",
			$this->table_name);
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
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