<?php
include_once("config.php");
class Advise{
	private $table_name = ADVISE_TABLE;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
	
	// adding new record
	public function add_new_advise($advise_author_name, $advise_email, $advise_topic, $advise_content) {
				$sql = sprintf("INSERT INTO %s (advise_author_name, advise_email, advise_topic, advise_content) 
				VALUES (%s, %s, %s, %s)",
				$this->table_name,
				$this->val_string($advise_author_name),
				$this->val_string($advise_email),
				$this->val_string($advise_topic),
				$this->val_string($advise_content));

				$query = mysqli_query($this->connection, $sql)or die(mysqli_error($this->connection));
				
				if ($query) {
					return true;
				}
				else {
					return false;
				}
		
	}
	
	// getting all records for table view
	public function get_all_advise() {
		$sql = sprintf("SELECT * FROM %s ORDER BY advise_id DESC
LIMIT 10", 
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
	public function adivce_by_id($advise_id, $sus_id) {
		if($this->check_if_exists($advise_id)) {
			$sql = sprintf("UPDATE %s SET advise_status = %d WHERE advise_id = %d",
			$this->table_name,
			$this->val_string($sus_id, "int"),
			$this->val_string($advise_id, "int"));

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
	
	// getting single records for table view
	public function get_advise_by_id($id) {
		if($this->check_if_exists($id)) {
			$sql = sprintf("SELECT * FROM %s WHERE advise_id = %d", 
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
	
	// Update record 
	public function update_advise($advise_id, $advise_author_name, $advise_email, $advise_topic, $advise_content) {
		if($this->check_if_exists($advise_id)) {
			$sql = sprintf("UPDATE %s SET advise_author_name = %s, advise_email = %s, advise_topic = %s, advise_content = %s WHERE advise_id = %d",
			$this->table_name,
			$this->val_string($advise_author_name),
			$this->val_string($advise_email),
			$this->val_string($advise_topic),
			$this->val_string($advise_content),
			$this->val_string($advise_id, "int"));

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
	public function delete_advise($del_id) {
		if($this->check_if_exists($del_id)) {
			$sql = sprintf("DELETE FROM %s WHERE advise_id = %d",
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
		$sql = sprintf("SELECT * FROM %s WHERE advise_id = %d", 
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