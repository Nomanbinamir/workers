<?php include_once("config.php");
include_once("email.php");
class Employer extends Email {
	private $table_name = EMPLOYER_TABLE;

	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}

	// adding new record
	public function add_new_emp($emp_name, $emp_contact_person, $emp_mobile, $emp_phone, $emp_address, $emp_site, $emp_email, $emp_password, $emp_status, $emp_trade_upload_path, $emp_trade_type, $emp_trade_upload, $emp_pic_type, $emp_pic_upload,$emp_invoice_info,$contact_email) {
		if($this->check_if_email_exists($emp_email)) {

                    	$emp_pic = "TRADE_UPLOAD/TRADE_PIC".time().".".$emp_pic_type;
                        move_uploaded_file($emp_pic_upload, trim($emp_trade_upload_path.$emp_pic));

                        $emp_trade = "TRADE_UPLOAD/TRADE_".time().".".$emp_trade_type;
			if(move_uploaded_file($emp_trade_upload, trim($emp_trade_upload_path.$emp_trade)))
                                {
			$sql = sprintf("INSERT INTO %s (emp_name, emp_contact_person, emp_mobile, emp_phone, emp_address, emp_site, emp_email, emp_password, emp_trade_upload,emp_pic_upload, emp_status,emp_invoice_info) 
			VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s,%s, %d,%s)",
			$this->table_name,
			$this->val_string($emp_name),
			$this->val_string($emp_contact_person),
			$this->val_string($emp_mobile),
			$this->val_string($emp_phone),
			$this->val_string($emp_address),
			$this->val_string($emp_site),
			$this->val_string($emp_email),
			$this->val_string($emp_password),
			$this->val_string($emp_trade),
			$this->val_string($emp_pic),
			$this->val_string($emp_status, "int"),
    			nl2br($this->val_string($emp_invoice_info))
                            );

			$query = mysqli_query($this->connection, $sql);

				if ($query) {
                                if(parent::employer_registration($emp_email, base64_decode($emp_password), $emp_name, $emp_contact_person, $emp_site, $contact_email))
                                       return true;
                                       else
                                       return false;
				}
				else {
					return false;
				}
			}
		}
		else {
			return "email_error";
		}
	}
		// deleting record of specific id
	public function delete_employers($int_id, $emp_trade_upload) {
		if($this->check_if_exists($int_id)) {
			if(unlink($emp_trade_upload))
			{
				$sql = sprintf("DELETE FROM %s WHERE emp_id = %d",
				$this->table_name,
				$this->val_string($int_id, "int"));

				$query = mysqli_query($this->connection, $sql);

				if ($query) {
					return true;
				}
				else {
					return false;
				}
			}
		}
		else {
			return false;
		}
	}
	// getting all records for table view
	public function get_all_employers() {
		$sql = sprintf("SELECT * FROM %s WHERE emp_status in(1,0) order by emp_id desc",
		$this->table_name);

        $ins_res = mysqli_query($this->connection, $sql);

        if(mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		}
		else {
			return false;
		}
	}

	// getting all records for job view
	public function get_all_active_employers() {
		$sql = sprintf("SELECT * FROM %s WHERE emp_status = 1",
		$this->table_name);

        $ins_res = mysqli_query($this->connection, $sql);

        if(mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		}
		else {
			return false;
		}
	}
	// updating Employer Trade
	public function update_employer_pic($emp_id, $emp_prev_pic, $emp_pic_upload, $emp_pic_type) {
		if($this->check_if_exists($emp_id)) {
			@unlink($emp_prev_pic);

				$emp_pic = "TRADE_UPLOAD/TRADE_PIC".time().".".$emp_pic_type;

				if(move_uploaded_file($emp_pic_upload, $emp_pic)) {
					 $sql = sprintf("UPDATE %s SET emp_pic_upload = %s WHERE emp_id = %d",
					$this->table_name,
					$this->val_string($emp_pic),
					$this->val_string($emp_id, "int"));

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

        public function update_employer_trade($emp_id, $emp_prev_trade, $emp_trade_upload, $emp_trade_type) {
		if($this->check_if_exists($emp_id)) {
			@unlink($emp_prev_trade);


				$emp_trade = "TRADE_UPLOAD/TRADE_".time().".".$emp_trade_type;

				if(move_uploaded_file($emp_trade_upload, $emp_trade)) {
					 $sql = sprintf("UPDATE %s SET emp_trade_upload = %s WHERE emp_id = %d",
					$this->table_name,
					$this->val_string($emp_trade),
					$this->val_string($emp_id, "int"));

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
	// getting all records for table view
	public function get_emp_by_id($id) {
		if($this->check_if_exists($id)) {
			$sql = sprintf("SELECT * FROM %s WHERE emp_id = %d",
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
	public function update_employer($emp_id, $emp_name, $emp_contact_person, $emp_mobile, $emp_phone, $emp_address, $emp_site, $emp_email, $emp_password, $emp_status,$emp_invoice_info) {
		if($this->check_if_exists($emp_id)) {
			$sql = sprintf("UPDATE %s SET emp_name = %s, emp_contact_person =%s, emp_mobile = %s, emp_phone = %s, emp_address = %s, emp_site = %s, emp_email = %s, emp_password = %s, emp_invoice_info=%s  , emp_status = %d WHERE emp_id = %d",
			$this->table_name,
			$this->val_string($emp_name),
			$this->val_string($emp_contact_person),
			$this->val_string($emp_mobile),
			$this->val_string($emp_phone),
			$this->val_string($emp_address),
			$this->val_string($emp_site),
			$this->val_string($emp_email),
			$this->val_string($emp_password),
			nl2br($this->val_string($emp_invoice_info)),
			$this->val_string($emp_status, "int"),
			$this->val_string($emp_id, "int"));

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

	// suspending user of specific id
	public function suspend_emp($emp_id, $sus_id) {
		if($this->check_if_exists($emp_id)) {
			$sql = sprintf("UPDATE %s SET emp_status = %d WHERE emp_id = %d",
			$this->table_name,
			$this->val_string($sus_id, "int"),
			$this->val_string($emp_id, "int"));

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
		$sql = sprintf("SELECT * FROM %s WHERE emp_id = %d",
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

	// checking if email already exists
	public function check_if_email_exists($email) {
		$sql = sprintf("SELECT * FROM %s WHERE emp_email = %s",
		$this->table_name,
		$this->val_string($email));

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

		// checking if email and password matches
	public function check_if_login_employer_forget($email) {
		$sql = sprintf("SELECT * FROM %s WHERE emp_email = %s",
		$this->table_name,
		$this->val_string($email));

        $ins_res = mysqli_query($this->connection, $sql);

        if(mysqli_num_rows($ins_res) > 0)
		{
			$row = mysqli_fetch_array($ins_res);
			  $emp_id = $row['emp_id'];
			  $emp_password = $row['emp_password'];
			  $emp_name = $row['emp_name'];
			  parent::employer_forget_password($email, $emp_password, $emp_name);
			return true;
		}
		else
		{
			return false;
		}
	}
	//----------------------------------------//

	// getting all records for dashboard view
	public function get_all_employers_this_month() {
		$sql = sprintf("SELECT * FROM %s WHERE MONTH(emp_add_datetime) = MONTH(NOW()) AND YEAR(emp_add_datetime) = YEAR(NOW())",
		$this->table_name);

        $ins_res = mysqli_query($this->connection, $sql);

		return mysqli_num_rows($ins_res);
	}

	//----------------------------------------//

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