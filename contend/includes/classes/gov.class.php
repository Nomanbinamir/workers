<?php
include_once("config.php");
class Gov {
	private $table_name = GOV_TABLE;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
	
	// adding new record
	public function add_new_gov($gov_name, $gov_url, $gov_upload, $gov_type) {
		$gov_img = GOV_UPLOAD."".time().".".$gov_type;
		if(move_uploaded_file($gov_upload, $gov_img))
		{			
				$sql = sprintf("INSERT INTO %s (gov_name, gov_url, gov_img) 
				VALUES (%s, %s, %s)",
				$this->table_name,
				$this->val_string($gov_name),
				$this->val_string($gov_url),
				$this->val_string($gov_img));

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
	public function get_all_gov() {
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
	public function get_gov_by_id($id) {
		if($this->check_if_exists($id)) {
			$sql = sprintf("SELECT * FROM %s WHERE gov_id = %d", 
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
	public function update_gov($gov_id, $gov_name, $gov_url) {
		if($this->check_if_exists($gov_id)) {
			$sql = sprintf("UPDATE %s SET gov_name = %s, gov_url = %s WHERE gov_id = %d",
			$this->table_name,
			$this->val_string($gov_name),
			$this->val_string($gov_url),
			$this->val_string($gov_id, "int"));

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
	public function update_gov_soap($gov_id, $gov_name, $gov_url, $gov_img) {
		if($this->check_if_exists($gov_id)) {
			$sql = sprintf("UPDATE %s SET gov_name = %s, gov_url = %s,gov_img =%s WHERE gov_id = %d",
			$this->table_name,
			$this->val_string($gov_name),
			$this->val_string($gov_url),
			$this->val_string($gov_img),
			$this->val_string($gov_id, "int"));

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
	public function delete_gov($del_id) {
		if($this->check_if_exists($del_id)) {
			$sql = sprintf("DELETE FROM %s WHERE gov_id = %d",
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
	public function update_gov_img($gov_id, $gov_prev_img, $gov_upload, $gov_type) {
		if($this->check_if_exists($gov_id)) {
			if(unlink($gov_prev_img)) {
				
				$gov_img = GOV_UPLOAD."".time().".".$gov_type;
				
				if(move_uploaded_file($gov_upload, $gov_img)) {
					$sql = sprintf("UPDATE %s SET gov_img = %s WHERE gov_id = %d",
					$this->table_name,
					$this->val_string($gov_img),
					$this->val_string($gov_id, "int"));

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
		$sql = sprintf("SELECT * FROM %s WHERE gov_id = %d", 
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