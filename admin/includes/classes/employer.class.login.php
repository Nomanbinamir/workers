<?php
include_once("config.php");
class Login {
	private $table_name = EMPLOYER_TABLE;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
	
	// checking if email and password matches
	public function check_if_login_employer($email, $pass) {
		$sql = sprintf("SELECT * FROM %s WHERE emp_email = %s AND emp_password = %s AND emp_status = %d", 
		$this->table_name,
		$this->val_string($email),
		$this->val_string($pass),
		$this->val_string(1, "int"));

        $ins_res = mysqli_query($this->connection, $sql);
        
        if(mysqli_num_rows($ins_res) > 0)
		{  
			$row = mysqli_fetch_array($ins_res);
			session_regenerate_id(TRUE);
			$_SESSION['session_emp_id'] =  $row['emp_id'];
			$_SESSION['session_emp_pic'] =  $row['emp_pic_upload'];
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
}
?>