<?php
include_once("config.php");
class Arrival{
	private $table_name = ARRIVAL_TABLE;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
	
	// adding new record
	public function add_new_arrival($arrival_enquiry_id, $arrival_doc_date, $arrival_comments) {
		$sql = sprintf("INSERT INTO %s (arrival_enquiry_id	, arrival_doc_date, arrival_comments) 
		VALUES (%d, %s, %s)",
		$this->table_name,
		$this->val_string($arrival_enquiry_id, "int"),
		$this->val_string($arrival_doc_date),
		$this->val_string($arrival_comments));
		$query = mysqli_query($this->connection, $sql);
		
		if ($query) {
			return mysqli_insert_id($this->connection);
		}
		else {
			return false;
		}
	}
	
	// getting all records for table view
	public function get_all_arrival() {
		$sql = sprintf("SELECT * FROM %s JOIN ".JOB_ENQUIRY_TABLE." ON %s.arrival_enquiry_id = ".JOB_ENQUIRY_TABLE.".agency_job_id JOIN ".AGENCY_TABLE." ON ".JOB_ENQUIRY_TABLE.".job_agency_id = ".AGENCY_TABLE.".agency_id", 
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

	

	

	// getting all records for job deatail page view
	public function get_arrival_by_id_for_view($id) {
		if($this->check_if_exists($id)) {
			 $sql = sprintf("SELECT * FROM %s JOIN ".JOB_ENQUIRY_TABLE." ON %s.arrival_enquiry_id = ".JOB_ENQUIRY_TABLE.".agency_job_id JOIN ".AGENCY_TABLE." ON ".JOB_ENQUIRY_TABLE.".job_agency_id = ".AGENCY_TABLE.".agency_id WHERE ".JOB_ENQUIRY_TABLE.".job_agency_id = %d", 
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
		else {
			return false;
		}
	}
	// getting all records for job deatail page view for single arrival
	public function get_arrival_by_id_for_view_for_single($id) {
		if($this->check_if_exists($id)) {
			 $sql = sprintf("SELECT * FROM %s JOIN ".JOB_ENQUIRY_TABLE." ON %s.arrival_enquiry_id = ".JOB_ENQUIRY_TABLE.".agency_job_id JOIN ".AGENCY_TABLE." ON ".JOB_ENQUIRY_TABLE.".job_agency_id = ".AGENCY_TABLE.".agency_id WHERE %s.arrival_id = %d", 
			$this->table_name,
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
		else {
			return false;
		}
	}
	
	
	// checking if record exists
	public function check_if_exists($id) {
		$sql = sprintf("SELECT * FROM %s WHERE arrival_id = %d", 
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