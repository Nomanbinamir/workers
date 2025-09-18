<?php
include_once("config.php");
class News{
	private $table_name = NEWS_TABLE;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
	
	// adding new record
	public function add_new_news($news_name, $news_detail) {
				$news_date = date("Y-m-d h:i:s");
				$sql = sprintf("INSERT INTO %s (news_name, news_detail, news_date) 
				VALUES (%s, %s, %s)",
				$this->table_name,
				$this->val_string($news_name),
				$this->val_string($news_detail),
				$this->val_string($news_date));

				$query = mysqli_query($this->connection, $sql)or die(mysqli_error($this->connection));
				
				if ($query) {
					return true;
				}
				else {
					return false;
				}
		
	}
	
	// getting all records for table view
	public function get_all_news() {
		$sql = sprintf("SELECT * FROM %s ORDER BY news_id DESC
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
	public function get_news_by_id($id) {
		if($this->check_if_exists($id)) {
			$sql = sprintf("SELECT * FROM %s WHERE news_id = %d", 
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
	public function update_news($news_id, $news_name, $news_detail) {
		if($this->check_if_exists($news_id)) {
			$sql = sprintf("UPDATE %s SET news_name = %s, news_detail = %s WHERE news_id = %d",
			$this->table_name,
			$this->val_string($news_name),
			$this->val_string($news_detail),
			$this->val_string($news_id, "int"));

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
	public function delete_news($del_id) {
		if($this->check_if_exists($del_id)) {
			$sql = sprintf("DELETE FROM %s WHERE news_id = %d",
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
		$sql = sprintf("SELECT * FROM %s WHERE news_id = %d", 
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