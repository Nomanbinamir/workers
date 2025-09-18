<?php
include_once("config.php");
class Todo{
	private $table_name = TODO_TABLE;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}

	// adding new record
	public function add_new_todo($todo_bdo_id, $todo_task_date_start, $todo_task_name, $todo_task_detail) {
		$sql = sprintf("INSERT INTO %s (todo_bdo_id	, todo_task_date_start, todo_task_name, todo_task_detail) 
		VALUES (%d, %s, %s, %s)",
		$this->table_name,
		$this->val_string($todo_bdo_id, "int"),
		$this->val_string($todo_task_date_start),
		$this->val_string($todo_task_name),
		$this->val_string($todo_task_detail));

		$query = mysqli_query($this->connection, $sql);
		
		if ($query) {
			return true;
		}
		else {
			return false;
		}
	}
	
	// getting all records for table view
	public function get_all_todo($id) {
		$sql = sprintf("SELECT * FROM %s WHERE todo_bdo_id = %d",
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
	public function get_daily_todo_task($id) {
		$sql = sprintf("SELECT * FROM %s WHERE DATE_FORMAT(todo_task_date_start, %s) = DATE_FORMAT(NOW(), %s) AND todo_bdo_id = %d",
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
	public function get_todo_by_id($id) {
		if($this->check_if_exists($id)) {
			$sql = sprintf("SELECT * FROM %s WHERE todo_id = %d", 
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
	public function delete_todo($del_id) {
		if($this->check_if_exists($del_id)) {
			$sql = sprintf("DELETE FROM %s WHERE todo_id = %d",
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
		$sql = sprintf("SELECT * FROM %s WHERE todo_id = %d", 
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