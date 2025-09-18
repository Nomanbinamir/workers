<?php
include_once("config.php");
class Login {
	private $table_name = TABLE_LOGIN;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
	
	// adding new record
	public function add_new_login($pers_name, $user_name, $password, $type) {
		if($this->check_if_username_exists($user_name))
		{
			$sql = sprintf("INSERT INTO %s (person_name, user_name, password, admin_type) 
			VALUES (%s, %s, %s, %s)",
			$this->table_name,
			$this->val_string($pers_name),
			$this->val_string($user_name),
			$this->val_string($password),
			$this->val_string($type));

			$query = mysqli_query($this->connection, $sql);
			
			if ($query) {
				return true;
			}
			else {
				return false;
			}
		}
		else
		{
			return "username_error";
		}
	}
	
	// getting all records for table view
	public function get_all_login_users() {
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
	public function get_user_by_id($id) {
		if($this->check_if_exists($id)) {
			$sql = sprintf("SELECT * FROM %s WHERE id = %d", 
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
	public function update_login($login_id, $login_username, $login_password) {
		if($this->check_if_exists($login_id)) {
			$sql = sprintf("UPDATE %s SET login_username = %s, login_password = %s WHERE login_id = %d",
			$this->table_name,
			$this->val_string($login_username),
			$this->val_string($login_password),
			$this->val_string($login_id, "int"));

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
	
	// checking if email and password matches
	public function check_if_login_user($email, $pass) {
		$sql = sprintf("SELECT * FROM %s WHERE login_username = %s AND login_password = %s", 
		$this->table_name,
		$this->val_string($email),
		$this->val_string($pass));

        $ins_res = mysqli_query($this->connection, $sql);
        
        if(mysqli_num_rows($ins_res) > 0)
		{
			return $this->get_all_rows($ins_res);
			
		}
		else
		{
			return false;
		}
	}
	
	function check_if_username_exists($user_name) {
		$sql = sprintf("SELECT * FROM %s WHERE BINARY user_name = %s", 
		$this->table_name,
		$this->val_string($user_name));

        $ins_res = mysqli_query($this->connection, $sql);
        
        if(mysqli_num_rows($ins_res) > 0)
		{
			return false;
		}
		else
		{
			return true;
		}
	}
	
	// deleting record of specific id
	public function delete_user($del_id) {
		if($this->check_if_exists($del_id)) {
			$sql = sprintf("DELETE FROM %s WHERE id = %d",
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
		$sql = sprintf("SELECT * FROM %s WHERE login_id = %d", 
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