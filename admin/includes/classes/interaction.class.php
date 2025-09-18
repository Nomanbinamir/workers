<?php
include_once("config.php");
class Interaction{
	private $table_name = INTERACTION_TABLE;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
	
	// adding new record
	public function add_new_interaction($bdo_id, $interaction_company_name, $interaction_email, $interaction_contact_no, $interaction_address, $interaction_person_name, $interaction_person_designation, $interaction_medium, $interaction_time, $interaction_date, $interaction_comment) {
		
			$sql = sprintf("INSERT INTO %s (bdo_id, interaction_company_name, interaction_email, interaction_contact_no, interaction_address, interaction_person_name, interaction_person_designation, interaction_medium, interaction_time, interaction_date, interaction_comment) 
			VALUES (%d, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
			$this->table_name,
			$this->val_string($bdo_id, "int"),
			$this->val_string($interaction_company_name),
			$this->val_string($interaction_email),
			$this->val_string($interaction_contact_no),
			$this->val_string($interaction_address),
			$this->val_string($interaction_person_name),
			$this->val_string($interaction_person_designation),
			$this->val_string($interaction_medium),
			$this->val_string($interaction_time),
			$this->val_string($interaction_date),
			$this->val_string($interaction_comment));

		 $query = mysqli_query($this->connection, $sql);
			
			if ($query) {
				return true;
			}
			else {
				return false;
			}
		
	}
		// getting all records for table view by admin
	public function get_all_interaction_by_admin() {
		$sql = sprintf("SELECT * FROM %s",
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
	public function get_all_interaction($id) {
		$sql = sprintf("SELECT * FROM %s WHERE bdo_id = %d",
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
	
	// getting all records for table view
	public function get_daily_interaction_by_bdo_id($id) {
		$sql = sprintf("SELECT * FROM %s JOIN ".TABLE_LOGIN." ON %s.bdo_id = ".TABLE_LOGIN.".id WHERE DATE_FORMAT(interaction_date, %s) = DATE_FORMAT(NOW(), %s) AND %s.bdo_id = %d", 
		$this->table_name,
		$this->table_name,
		$this->val_string("%Y-%m-%d"),
		$this->val_string("%Y-%m-%d"),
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
	
	// getting all records for table view
	public function get_daily_interaction() {
		$sql = sprintf("SELECT * FROM %s JOIN ".TABLE_LOGIN." ON %s.bdo_id = ".TABLE_LOGIN.".id WHERE DATE_FORMAT(interaction_date, %s) = DATE_FORMAT(NOW(), %s)", 
		$this->table_name,
		$this->table_name,
		$this->val_string("%Y-%m-%d"),
		$this->val_string("%Y-%m-%d"));

        $ins_res = mysqli_query($this->connection, $sql);
		
        if(mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		}
		else {
			return false;
		}
	}
	
	// getting all records for table view
	public function get_interaction_by_id($id) {
		if($this->check_if_exists($id)) {
			$sql = sprintf("SELECT * FROM %s WHERE interaction_id = %d", 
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
	
	// Update record of specific id
	public function update_interaction($interaction_id, $interaction_company_name, $interaction_email, $interaction_contact_no, $interaction_address, $interaction_person_name, $interaction_person_designation, $interaction_medium, $interaction_time, $interaction_date, $interaction_comment) {
		if($this->check_if_exists($interaction_id)) {
			$sql = sprintf("UPDATE %s SET interaction_company_name = %s, interaction_email = %s, interaction_contact_no = %s, interaction_address = %s, interaction_person_name = %s, interaction_person_designation = %s, interaction_medium = %s, interaction_time = %s, interaction_date = %s, interaction_comment = %s WHERE interaction_id = %d",
			$this->table_name,
			$this->val_string($interaction_company_name),
			$this->val_string($interaction_email),
			$this->val_string($interaction_contact_no),
			$this->val_string($interaction_address),
			$this->val_string($interaction_person_name),
			$this->val_string($interaction_person_designation),
			$this->val_string($interaction_medium),
			$this->val_string($interaction_time),
			$this->val_string($interaction_date),
			$this->val_string($interaction_comment),
			$this->val_string($interaction_id, "int"));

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
	
	// deleting record of specific id
	public function delete_interaction($del_id) {
		if($this->check_if_exists($del_id)) {
			$sql = sprintf("DELETE FROM %s WHERE interaction_id = %d",
			$this->table_name,
			$this->val_string($del_id, "int"));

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
		$sql = sprintf("SELECT * FROM %s WHERE interaction_id = %d", 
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