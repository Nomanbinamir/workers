<?php
include_once("config.php");
class Block {
	private $table_name = BLOCK_TABLE;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
	
	// adding new record
	public function add_new_block($block_name, $block_detail, $block_upload, $block_type) {
		$block_img = BLOCK_UPLOAD."".time().".".$block_type;
		if(move_uploaded_file($block_upload, $block_img))
		{			
				$sql = sprintf("INSERT INTO %s (block_name, block_detail, block_img) 
				VALUES (%s, %s, %s)",
				$this->table_name,
				$this->val_string($block_name),
				$this->val_string($block_detail),
				$this->val_string($block_img));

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
	public function get_all_block() {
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
	public function get_block_by_id($id) {
		if($this->check_if_exists($id)) {
			$sql = sprintf("SELECT * FROM %s WHERE block_id = %d", 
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
	public function update_block($block_id, $block_name, $block_detail) {
		if($this->check_if_exists($block_id)) {
			$sql = sprintf("UPDATE %s SET block_name = %s, block_detail = %s WHERE block_id = %d",
			$this->table_name,
			$this->val_string($block_name),
			$this->val_string($block_detail),
			$this->val_string($block_id, "int"));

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
	public function delete_block($del_id) {
		if($this->check_if_exists($del_id)) {
			$sql = sprintf("DELETE FROM %s WHERE block_id = %d",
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
	public function update_block_img($block_id, $block_prev_img, $block_upload, $block_type) {
		if($this->check_if_exists($block_id)) {
			if(unlink($block_prev_img)) {
				
				$block_img = BLOCK_UPLOAD."".time().".".$block_type;
				
				if(move_uploaded_file($block_upload, $block_img)) {
					$sql = sprintf("UPDATE %s SET block_img = %s WHERE block_id = %d",
					$this->table_name,
					$this->val_string($block_img),
					$this->val_string($block_id, "int"));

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
		$sql = sprintf("SELECT * FROM %s WHERE block_id = %d", 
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