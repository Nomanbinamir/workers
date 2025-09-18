<?php
	include_once("config.php");

	class Countries
	{
		private $table_name = COUNTRIES_TABLE;

		// constructor
		public function __construct()
		{
			$this->connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
			if (mysqli_connect_errno($this->connection)) {
				die("Failed to connect to MySQL: " . mysqli_connect_error());
			}
		}

		public function add_other_country($name)
		{
			$sql = sprintf("INSERT INTO %s (country_name, country_added) VALUES(%s, %d)",
				$this->table_name,
				$this->val_string($name),
				$this->val_string(1, 'int'));
			mysqli_query($this->connection, $sql);

			return mysqli_insert_id($this->connection);
		}

		// getting all records for table view
		public function get_all_countries($edit = '')
		{
			$q = '';
			if (!$edit) {
				$q = 'WHERE country_added = 0';
			}
			$sql = sprintf("SELECT * FROM %s " . $q . " ORDER BY country_name",
				$this->table_name);

			$ins_res = mysqli_query($this->connection, $sql);

			if (mysqli_num_rows($ins_res) > 0) {
				return $this->get_all_rows($ins_res);
			} else {
				return false;
			}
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
	}

?>