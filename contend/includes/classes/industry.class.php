<?php
include_once("config.php");
class Industry {
	private $table_name = INDUSTRY_TABLE;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
	
	// adding new record
	public function add_new_industry($industry_name, $industry_detail, $industry_upload, $industry_type) {
		$industry_img = INDUSTRY_UPLOAD."".time().".".$industry_type;
		if(move_uploaded_file($industry_upload, $industry_img))
		{			
				$sql = sprintf("INSERT INTO %s (industry_name, industry_detail, industry_img) 
				VALUES (%s, %s, %s)",
				$this->table_name,
				$this->val_string($industry_name),
				$this->val_string($industry_detail),
				$this->val_string($industry_img));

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
	public function get_all_industry() {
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
	public function update_industry_soap($industry_id, $industry_name, $industry_detail, $industry_img) {
		if($this->check_if_exists($industry_id)) {
			$sql = sprintf("UPDATE %s SET industry_name = %s, industry_detail = %s,industry_img =%s WHERE industry_id = %d",
			$this->table_name,
			$this->val_string($industry_name),
			$this->val_string($industry_detail),
			$this->val_string($industry_img),
			$this->val_string($industry_id, "int"));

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
	public function get_industry_by_id($id) {
		if($this->check_if_exists($id)) {
			$sql = sprintf("SELECT * FROM %s WHERE industry_id = %d", 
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
	public function update_industry($industry_id, $industry_name, $industry_detail) {
		if($this->check_if_exists($industry_id)) {
			$sql = sprintf("UPDATE %s SET industry_name = %s, industry_detail = %s WHERE industry_id = %d",
			$this->table_name,
			$this->val_string($industry_name),
			$this->val_string($industry_detail),
			$this->val_string($industry_id, "int"));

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
	public function delete_industry($del_id) {
		if($this->check_if_exists($del_id)) {
			$sql = sprintf("DELETE FROM %s WHERE industry_id = %d",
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
	public function update_industry_img($industry_id, $industry_prev_img, $industry_upload, $industry_type) {
		if($this->check_if_exists($industry_id)) {
			if(unlink($industry_prev_img)) {
				
				$industry_img = INDUSTRY_UPLOAD."".time().".".$industry_type;
				
				if(move_uploaded_file($industry_upload, $industry_img)) {
					$sql = sprintf("UPDATE %s SET industry_img = %s WHERE industry_id = %d",
					$this->table_name,
					$this->val_string($industry_img),
					$this->val_string($industry_id, "int"));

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
		$sql = sprintf("SELECT * FROM %s WHERE industry_id = %d", 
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