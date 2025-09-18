<?php
include_once("config.php");
class Flight{
	private $table_name = FLIGHT_TABLE;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
	
	// adding new record
	public function add_new_flight($flight_name, $flight_number, $flight_time, $flight_arrival_airport, $flight_candidate_no, $flight_arrival_id) {
		 $sql = sprintf("INSERT INTO %s (flight_name, flight_number, flight_time, flight_arrival_airport, flight_candidate_no, flight_arrival_id) 
		VALUES (%s, %s, %s, %s, %d, %d)",
		$this->table_name,
		$this->val_string($flight_name),
		$this->val_string($flight_number),
		$this->val_string($flight_time),
		$this->val_string($flight_arrival_airport),
		$this->val_string($flight_candidate_no, "int"),
		$this->val_string($flight_arrival_id, "int"));
		
		$query = mysqli_query($this->connection, $sql);
		
		if ($query) {
			return true;
		}
		else {
			return false;
		}
	}
	// upate the record
	public function update_item($itemName, $quantity, $price, $item_detail, $invoice_id, $item_id) {
		if($this->check_if_exists($item_id)) {
			$sql = sprintf("UPDATE %s SET item_name = %s, item_qty = %s, item_price = %s, item_detail =%s, item_invoice_id = %d WHERE item_id = %d",
			$this->table_name,
			$this->val_string($itemName),
			$this->val_string($quantity),
			$this->val_string($price),
			$this->val_string($item_detail),
			$this->val_string($invoice_id, "int"),
			$this->val_string($item_id, "int"));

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
	public function get_flight_by_id($id) {
		if($this->check_if_exists($id)) {
			 $sql = sprintf("SELECT * FROM %s WHERE flight_id = %d", 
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
		// getting all records for table view
	public function get_flight_by_id_from_single($id) {
		if($this->check_if_exists($id)) {
			 $sql = sprintf("SELECT * FROM %s WHERE flight_arrival_id = %d", 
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
		$sql = sprintf("SELECT * FROM %s WHERE flight_id = %d", 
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