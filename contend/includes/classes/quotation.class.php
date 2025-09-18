<?php
include_once("config.php");
class Quotation {
	private $table_name = QUOTATION_TABLE;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
	
	// adding new record
	public function add_new_quotation($quotation_name, $quotation_detail, $quotation_upload, $quotation_type) {
		$quotation_img = QUOTATION_UPLOAD."".time().".".$quotation_type;
		if(move_uploaded_file($quotation_upload, $quotation_img))
		{			
				$sql = sprintf("INSERT INTO %s (quotation_name, quotation_detail, quotation_img) 
				VALUES (%s, %s, %s)",
				$this->table_name,
				$this->val_string($quotation_name),
				$this->val_string($quotation_detail),
				$this->val_string($quotation_img));

				$query = mysqli_query($this->connection, $sql)or die(mysqli_error($this->connection));
				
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
	
	// getting all records for table view
	public function get_all_quotation() {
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
		// suspending user of specific id
	public function quotation_by_id($quotation_id, $sus_id) {
		if($this->check_if_exists($quotation_id)) {
			$sql = sprintf("UPDATE %s SET quotation_states = %d WHERE quotation_id = %d",
			$this->table_name,
			$this->val_string($sus_id, "int"),
			$this->val_string($quotation_id, "int"));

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
	
	// getting all records for table view
	public function get_quotation_by_id($id) {
		if($this->check_if_exists($id)) {
			$sql = sprintf("SELECT * FROM %s WHERE quotation_id = %d", 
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
	public function update_quotation($quotation_id, $quotation_name, $quotation_detail) {
		if($this->check_if_exists($quotation_id)) {
			$sql = sprintf("UPDATE %s SET quotation_name = %s, quotation_detail = %s WHERE quotation_id = %d",
			$this->table_name,
			$this->val_string($quotation_name),
			$this->val_string($quotation_detail),
			$this->val_string($quotation_id, "int"));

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
	public function delete_quotation($del_id) {
		if($this->check_if_exists($del_id)) {
			$sql = sprintf("DELETE FROM %s WHERE quotation_id = %d",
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
	// updating image
	public function update_quotation_img($quotation_id, $quotation_prev_img, $quotation_upload, $quotation_type) {
		if($this->check_if_exists($quotation_id)) {
			if(unlink($quotation_prev_img)) {
				
				$quotation_img = QUOTATION_UPLOAD."".time().".".$quotation_type;
				
				if(move_uploaded_file($quotation_upload, $quotation_img)) {
					$sql = sprintf("UPDATE %s SET quotation_img = %s WHERE quotation_id = %d",
					$this->table_name,
					$this->val_string($quotation_img),
					$this->val_string($quotation_id, "int"));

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
	// checking if record exists
	public function check_if_exists($id) {
		$sql = sprintf("SELECT * FROM %s WHERE quotation_id = %d", 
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