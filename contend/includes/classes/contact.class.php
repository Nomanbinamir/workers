<?php
include_once("config.php");
class Contact{
	private $table_name = CONTACT_TABLE;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
	
	// adding new record
	public function add_new_contact($contact_address, $contact_tel, $contact_fax, $contact_tollfree, $contact_email, $contact_web) {
				$sql = sprintf("INSERT INTO %s (contact_address, contact_tel, contact_fax, contact_tollfree, contact_email, contact_web) 
				VALUES (%s, %s, %s, %s, %s, %s)",
				$this->table_name,
				$this->val_string($contact_address),
				$this->val_string($contact_tel),
				$this->val_string($contact_fax),
				$this->val_string($contact_tollfree),
				$this->val_string($contact_email),
				$this->val_string($contact_web));

				$query = mysqli_query($this->connection, $sql)or die(mysqli_error($this->connection));
				
				if ($query) {
					return true;
				}
				else {
					return false;
				}
		
	}
	
	// getting all records for table view
	public function get_all_contact() {
		$sql = sprintf("SELECT * FROM %s ORDER BY contact_id DESC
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
	
	// getting all records for table view
	public function get_contact_by_id($id) {
		if($this->check_if_exists($id)) {
			$sql = sprintf("SELECT * FROM %s WHERE contact_id = %d", 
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
	public function update_contact($contact_id, $contact_address, $contact_tel, $contact_fax, $contact_tollfree, $contact_email, $contact_web,$contact_bank,$contact_trade_no) {
		if($this->check_if_exists($contact_id)) {
		$sql = sprintf("UPDATE %s SET contact_address = %s, contact_tel = %s, contact_fax = %s, contact_tollfree = %s, contact_email = %s, contact_web = %s, contact_bank = %s, contact_trade_no = %s WHERE contact_id = %d",
			$this->table_name,
			$this->val_string($contact_address),
			$this->val_string($contact_tel),
			$this->val_string($contact_fax),
			$this->val_string($contact_tollfree),
			$this->val_string($contact_email),
			$this->val_string($contact_web),
			$this->val_string($contact_bank),
			$this->val_string($contact_trade_no),
			$this->val_string($contact_id, "int"));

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
	public function update_trade_license($id, $prev_pic, $pic_upload, $pic_type) {
		if($this->check_if_exists($id)) {
			@unlink($prev_pic);
				
				$pic = "LICENSE_UPLOAD/TRADE_PIC".time().".".$pic_type;
				
				if(move_uploaded_file($pic_upload, $pic)) {
					 $sql = sprintf("UPDATE %s SET contact_trade_upload = %s "
                                                 . "WHERE contact_id = %d",
					$this->table_name,
					$this->val_string($pic),
					$this->val_string($id, "int"));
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

	public function update_company_profile($id, $prev_pic, $pic_upload, $pic_type) {
		if($this->check_if_exists($id)) {
			@unlink($prev_pic);

			$pic = "LICENSE_UPLOAD/COMPANY_PROFILE_".time().".".$pic_type;

			if(move_uploaded_file($pic_upload, $pic)) {
				$sql = sprintf("UPDATE %s SET contact_dowload_profile = %s "
					. "WHERE contact_id = %d",
					$this->table_name,
					$this->val_string($pic),
					$this->val_string($id, "int"));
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

	// deleting record of specific id
	public function delete_contact($del_id) {
		if($this->check_if_exists($del_id)) {
			$sql = sprintf("DELETE FROM %s WHERE contact_id = %d",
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
		$sql = sprintf("SELECT * FROM %s WHERE contact_id = %d", 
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