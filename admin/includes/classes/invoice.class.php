<?php
include_once("config.php");
class Invoices{
	private $table_name = INVOICE_TABLE;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
	
	// adding new record
	public function add_new_invoices($invoices_emp, $invoices_project, $invoices_date, $invoices_due_date, $invoices_due_amount, $invoices_paid_amount, $invoices_total_amount, $invoices_comment,$invoice_sr) {
		$sql = sprintf("INSERT INTO %s (invoices_emp_id, invoices_project, invoices_date, invoices_due_date, invoices_due_amount, invoices_paid_amount, invoices_total_amount, invoices_comment, invoice_sr) 
		VALUES (%d, %s, %s, %s, %d, %d, %d, %s, %d)",
		$this->table_name,
		$this->val_string($invoices_emp, "int"),
		$this->val_string($invoices_project),
		$this->val_string($invoices_date),
		$this->val_string($invoices_due_date),
		$this->val_string($invoices_due_amount, "int"),
		$this->val_string($invoices_paid_amount, "int"),
		$this->val_string($invoices_total_amount, "int"),
		$this->val_string($invoices_comment),
		$this->val_string($invoice_sr, "int"));
		$query = mysqli_query($this->connection, $sql);
		
		if ($query) {
			return mysqli_insert_id($this->connection);
		}
		else {
			return false;
		}
	}
	
	// getting all records for table view
	public function get_all_invoices() {
		$sql = sprintf("SELECT * FROM %s JOIN ".EMPLOYER_TABLE." ON %s.invoices_emp_id = ".EMPLOYER_TABLE.".emp_id", 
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
		// get last date of invoice view
	public function get_last_date_invoices() {
		$sql = sprintf("SELECT * FROM %s ORDER BY invoices_id  DESC LIMIT 1", 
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
	public function get_all_invoices_by_employer_id($id) {
		$sql = sprintf("SELECT * FROM %s WHERE invoices_emp_id = %d",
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
		// deleting record of specific id
	public function delete_invoice($invoice_id) {
		if($this->check_if_exists($invoice_id)) {
			$sql = sprintf("DELETE FROM %s WHERE invoices_id = %d",
			$this->table_name,
			$this->val_string($invoice_id, "int"));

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
	// getting all records for dashboard view
	public function get_all_invoices_this_week($week_start, $week_end) {
		$sql = sprintf("SELECT * FROM %s JOIN ".EMPLOYER_TABLE." ON %s.invoices_emp_id = ".EMPLOYER_TABLE.".emp_id WHERE %s.invoices_date BETWEEN '".$week_start."' AND '".$week_end."' AND %s.invoices_status = 0",
		$this->table_name,
		$this->table_name,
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
	
	// upate the record
	public function update_invoices($invoices_emp, $invoices_date, $invoices_due_date, $invoices_due_amount, $invoices_paid_amount, $invoices_total_amount, $invoices_comment ,$invoices_id) {
		if($this->check_if_exists($invoices_id)) {
			$sql = sprintf("UPDATE %s SET invoices_emp_id = %d, invoices_date = %s, invoices_due_date = %s, invoices_due_amount = %s, invoices_paid_amount = %s, invoices_total_amount = %s, invoices_comment = %s WHERE invoices_id = %d",
			$this->table_name,
			$this->val_string($invoices_emp, "int"),
			$this->val_string($invoices_date),
			$this->val_string($invoices_due_date),
			$this->val_string($invoices_due_amount),
			$this->val_string($invoices_paid_amount),
			$this->val_string($invoices_total_amount),
			$this->val_string($invoices_comment),
			$this->val_string($invoices_id, "int"));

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
	// getting all records for job deatail page view
	public function get_invoices_by_id_for_view($id) {
		if($this->check_if_exists($id)) {
			$sql = sprintf("SELECT * FROM %s JOIN ".EMPLOYER_TABLE." ON %s.	invoices_emp_id = ".EMPLOYER_TABLE.".emp_id WHERE invoices_id = %d", 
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
	
	// Paid and unpaid user of specific id
	public function suspend_invoices($invoices_id, $sus_id) {
		if($this->check_if_exists($invoices_id)) {
			$sql = sprintf("UPDATE %s SET invoices_status = %d WHERE invoices_id = %d",
			$this->table_name,
			$this->val_string($sus_id, "int"),
			$this->val_string($invoices_id, "int"));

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
		$sql = sprintf("SELECT * FROM %s WHERE invoices_id = %d", 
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