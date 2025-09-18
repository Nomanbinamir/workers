<?php
include_once("config.php");
class Lpo {
	private $table_name = LPO_TABLE;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
	
	// adding new record
	public function add_new_lpo($lpo_agency_id, $lpo_doc_upload, $lpo_doc_type) {
		
		$lpo_doc = LPO_DOC_UPLOAD."DOC_".time().".".$lpo_doc_type;
			
		if(move_uploaded_file($lpo_doc_upload, trim($lpo_doc)))
		{
			$sql = sprintf("INSERT INTO %s (lpo_agency_id, lpo_agency_doc) 
			VALUES (%d, %s)",
			$this->table_name,
			$this->val_string($lpo_agency_id, "int"),
			$this->val_string($lpo_doc));

			$query = mysqli_query($this->connection, $sql);
			
			if ($query) {
				return true;
			}
			else {
				return false;
			}
		}
		else
		{
			return false;
		}
	}
	
	// getting all records for table view
	public function get_all_lpo() {
		$sql = sprintf("SELECT * FROM %s JOIN ".AGENCY_TABLE." ON %s.lpo_agency_id = ".AGENCY_TABLE.".agency_id",
		$this->table_name,
		$this->table_name);

        $ins_res = mysqli_query($this->connection, $sql);
		
        if(mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		}
		else {
			return false;
		}
	}
	
	// getting all records for table view
	public function get_all_lpo_by_agency_id($id) {
		$sql = sprintf("SELECT * FROM %s JOIN ".AGENCY_TABLE." ON %s.lpo_agency_id = ".AGENCY_TABLE.".agency_id WHERE lpo_id = %d",
		$this->table_name,
		$this->table_name,
		$this->val_string($id, "int"));

        $ins_res = mysqli_query($this->connection, $sql);
		
        if(mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		}
		else {
			return false;
		}
	}
	
	// getting all active records for frontpage view
	public function get_all_active_enquiries($id) {
		$sql = sprintf("SELECT * FROM %s WHERE job_status = 1 AND DATE_FORMAT(job_expiry_date, %s) >= DATE_FORMAT(NOW(), %s) AND job_agency_id = %d",
		$this->table_name,
		$this->val_string("%Y-%m-%d"),
		$this->val_string("%Y-%m-%d"),
		$this->val_string($id, "int"));

        $ins_res = mysqli_query($this->connection, $sql);
		
        if(mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		}
		else {
			return false;
		}
	}
	
	// getting all records for table view
	public function get_lpo_by_id($id) {
		if($this->check_if_exists($id)) {
			$sql = sprintf("SELECT * FROM %s WHERE lpo_id = %d", 
			$this->table_name,
			$this->val_string($id, "int"));

			$ins_res = mysqli_query($this->connection, $sql);
			
			if(mysqli_num_rows($ins_res) > 0) {
				return $this->get_all_rows($ins_res);
			}
			else {
				return false;
			}
		}
		else {
			return false;
		}
	}
	
	// deleting record of specific id
	public function update_enquiry($enquiry_id, $job_agency, $job_emp, $job_title, $job_collar, $job_skill, $job_expr, $job_loc, $job_total, $job_desig, $job_timing, $job_salary, $job_detail, $job_expiry, $job_emp_visa, $job_status) {
		if($this->check_if_exists($enquiry_id)) {
			$sql = sprintf("UPDATE %s SET job_agency_id = %d, job_employer = %d, job_title = %s, job_collar = %s, job_skill = %s, job_exp_req = %s, job_location = %s, job_tot_pos = %s, job_desig = %s, job_timing = %s, job_salary = %s, job_details = %s, job_expiry_date = %s, job_emp_visa = %s, job_status = %d WHERE agency_job_id = %d",
			$this->table_name,
			$this->val_string($job_agency, "int"),
			$this->val_string($job_emp, "int"),
			$this->val_string($job_title),
			$this->val_string($job_collar),
			$this->val_string($job_skill),
			$this->val_string($job_expr),
			$this->val_string($job_loc),
			$this->val_string($job_total),
			$this->val_string($job_desig),
			$this->val_string($job_timing),
			$this->val_string($job_salary),
			$this->val_string($job_detail),
			$this->val_string($job_expiry),
			$this->val_string($job_emp_visa),
			$this->val_string($job_status, "int"),
			$this->val_string($enquiry_id, "int"));

			$query = mysqli_query($this->connection, $sql);
			
			if ($query) {
				return true;
			}
			else {
				return false;
			}
		}
		else {
			return false;
		}
	}
	
	// updating candidate cv
	public function update_lpo_document($lpo_id, $prev_demand_doc, $lpo_doc_upload, $doc_type) {
		if($this->check_if_exists($lpo_id)) {
			if(unlink($prev_demand_doc)) {
				
				$lpo_doc = LPO_DOC_UPLOAD."DOC_".time().".".$doc_type;
				
				if(move_uploaded_file($lpo_doc_upload, $lpo_doc)) {
					$sql = sprintf("UPDATE %s SET lpo_agency_doc = %s WHERE lpo_id = %d",
					$this->table_name,
					$this->val_string($lpo_doc),
					$this->val_string($lpo_id, "int"));

					$query = mysqli_query($this->connection, $sql);
					
					if ($query) {
						return true;
					}
					else {
						return false;
					}
				}
				else {
					return false;
				}
			}
			else {
				return false;
			}
		}
		else {
			return false;
		}
	}
	
	// suspending user of specific id
	public function suspend_enquiry($enquiry_id, $sus_id) {
		if($this->check_if_exists($enquiry_id)) {
			$sql = sprintf("UPDATE %s SET job_status = %d WHERE agency_job_id = %d",
			$this->table_name,
			$this->val_string($sus_id, "int"),
			$this->val_string($enquiry_id, "int"));

			$query = mysqli_query($this->connection, $sql);
			
			if ($query) {
				return true;
			}
			else {
				return false;
			}
		}
		else {
			return false;
		}
	}
	
	// checking if record exists
	public function check_if_exists($id) {
		$sql = sprintf("SELECT * FROM %s WHERE lpo_id = %d", 
		$this->table_name,
		$this->val_string($id, "int"));

        $ins_res = mysqli_query($this->connection, $sql);
        
        if(mysqli_num_rows($ins_res) > 0)
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	// getting all records for dashboard view
	public function get_all_jobs_this_month() {
		$sql = sprintf("SELECT * FROM %s", 
		$this->table_name);

        $ins_res = mysqli_query($this->connection, $sql);
		
        return mysqli_num_rows($ins_res);
	}
	
	// getting all records for dashboard view
	public function get_all_jobs_this_week($week_dates) {
		$data = array();
		foreach($week_dates AS $row) {
			$sql = sprintf("SELECT * FROM %s WHERE DATE_FORMAT(job_add_datetime, %s) = '{$row}'",
			$this->table_name,
			$this->val_string('%Y-%m-%d'),
			$this->table_name);

			$ins_res = mysqli_query($this->connection, $sql);
			
			if(mysqli_num_rows($ins_res) > 0) {
				$data[] = mysqli_num_rows($ins_res);
			}
			else {
				$data[] = 0;
			}
		}
		return implode($data, ",");
	}
	
	// validate string
	function val_string($value, $type = "") {
        $value = (!get_magic_quotes_gpc()) ? addslashes($value) : $value;
        switch ($type) {
            case "int":
            $value = ($value != "") ? intval($value) : NULL;
            break;
            default:
            $value = ($value != "") ? "'" . $value . "'" : "''";
        }
        return $value;
    }
	
	// getting all rows from resultset
	function get_all_rows($result) {
		$rows = array();
		while($row = $result->fetch_assoc())
        {
            $rows[] = $row;
        }
		return $rows;
	}
}
?>