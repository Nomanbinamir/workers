<?php
include_once("config.php");
class Category
{
	private $table_name = CATEGORY_TABLE;

	// constructor
	public function __construct()
	{
		$this->connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this->connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}

	// adding new record
	public function add_new_category($category_name)
	{
		$sql   = sprintf("INSERT INTO %s (cat_name) VALUES (%s)",
			$this->table_name,
			$this->val_string($category_name));
		$query = mysqli_query($this->connection, $sql);
		if ($query) {
			return true;
		} else {
			return false;
		}
	}

	// adding new record
	public function add_new_category_by_candidate($category_name)
	{
		$sql   = sprintf("INSERT INTO %s (cat_name, cat_status) VALUES (%s, 3)",
			$this->table_name,
			$this->val_string($category_name));
		$query = mysqli_query($this->connection, $sql);
		if ($query) {
			return mysqli_insert_id($this->connection);
		} else {
			return false;
		}
	}

	// getting all records for table view
	public function get_all_category()
	{
		$sql     = sprintf("SELECT * FROM %s WHERE cat_status in(1,0) ORDER BY cat_name ASC",
			$this->table_name);
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return $this->get_all_rows($ins_res);
		} else {
			return false;
		}
	}

	// getting all records for table view
	public function get_cat_by_id($id)
	{
		if ($this->check_if_exists($id)) {
			$sql     = sprintf("SELECT * FROM %s WHERE cat_id = %d AND cat_status in(1,0)",
				$this->table_name,
				$this->val_string($id, "int"));
			$ins_res = mysqli_query($this->connection, $sql);
			if (mysqli_num_rows($ins_res) > 0) {
				return $this->get_all_rows($ins_res);
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	// deleting record of specific id
	public function update_cat($cat_id, $cat_name)
	{
		if ($this->check_if_exists($cat_id)) {
			$sql   = sprintf("UPDATE %s SET cat_name = %s WHERE cat_id = %d",
				$this->table_name,
				$this->val_string($cat_name),
				$this->val_string($cat_id, "int"));
			$query = mysqli_query($this->connection, $sql);
			if ($query) {
				return true;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	// deleting record of specific id
	public function delete_cat($del_id)
	{
		if ($this->check_if_exists($del_id)) {
			$sql   = sprintf("DELETE FROM %s WHERE cat_id = %d",
				$this->table_name,
				$this->val_string($del_id, "int"));
			$query = mysqli_query($this->connection, $sql);
			if ($query) {
				return true;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	// checking if record exists
	public function check_if_exists($id)
	{
		$sql     = sprintf("SELECT * FROM %s WHERE cat_id = %d",
			$this->table_name,
			$this->val_string($id, "int"));
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			return true;
		} else {
			return false;
		}
	}

	// suspending user of specific id
	public function suspend_cat($cat_id, $sus_id)
	{
		if ($this->check_if_exists($cat_id)) {
			$sql   = sprintf("UPDATE %s SET cat_status = %d WHERE cat_id = %d",
				$this->table_name,
				$this->val_string($sus_id, "int"),
				$this->val_string($cat_id, "int"));
			$query = mysqli_query($this->connection, $sql);
			if ($query) {
				return true;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

//get all categories with id and name 
	public function get_all_category_with_ids()
	{
		$sql     = sprintf("SELECT * FROM %s",
			$this->table_name);
		$ins_res = mysqli_query($this->connection, $sql);
		if (mysqli_num_rows($ins_res) > 0) {
			while ($row = $ins_res->fetch_assoc()) {
				$rows[$row['cat_id']] = $row['cat_name'];
			}

			return $rows;
		} else {
			return false;
		}
	}

	// validate string
	function val_string($value, $type = "")
	{
		$value = (!get_magic_quotes_gpc()) ? addslashes($value) : $value;
		switch ($type) {
			case "int":
				$value = ($value != "") ? intval($value) : null;
				break;
			default:
				$value = ($value != "") ? "'" . $value . "'" : "''";
		}

		return $value;
	}

	// getting all rows from resultset
	function get_all_rows($result)
	{
		$rows = array();
		while ($row = $result->fetch_assoc()) {
			$rows[] = $row;
		}

		return $rows;
	}
}
?>