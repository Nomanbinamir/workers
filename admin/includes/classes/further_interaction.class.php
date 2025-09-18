<?php
include_once("config.php");
class Further{
	private $table_name = FURTHER_TABLE;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
	
	// adding new record
	public function add_new_further($interaction_id_fk, $further_interaction_states, $further_interaction_amount, $further_interaction_time_date, $further_interaction_comment) {
		
			$sql = sprintf("INSERT INTO %s (interaction_id_fk, further_interaction_states, further_interaction_amount, further_interaction_time_date, further_interaction_comment) 
			VALUES (%d, %s, %s, %s, %s)",
			$this->table_name,
			$this->val_string($interaction_id_fk, "int"),
			$this->val_string($further_interaction_states),
			$this->val_string($further_interaction_amount),
			$this->val_string($further_interaction_time_date),
			$this->val_string($further_interaction_comment));

		 $query = mysqli_query($this->connection, $sql);
			
			if ($query) {
				return true;
			}
			else {
				return false;
			}
		
	}
	
	
	// getting all records for table view
	public function get_all_further($id) {
		$sql = sprintf("SELECT * FROM %s WHERE interaction_id_fk = %d",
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