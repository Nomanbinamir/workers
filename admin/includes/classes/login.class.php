<?php
	include_once("config.php");

	class Login
	{
		private $table_name  = TABLE_LOGIN;
		private $table_roles = USER_ROLES_TABLE;

		// constructor
		public function __construct()
		{
			$this->connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
			if (mysqli_connect_errno($this->connection)) {
				die("Failed to connect to MySQL: " . mysqli_connect_error());
			}
		}

		// adding new record
		public function add_new_login($pers_name, $user_name, $password, $admin_email, $type)
		{
			if ($this->check_if_username_exists($user_name)) {
				$sql = sprintf("INSERT INTO %s (person_name, user_name, password, admin_email, admin_type) 
			VALUES (%s, %s, %s, %s, %s)",
					$this->table_name,
					$this->val_string($pers_name),
					$this->val_string($user_name),
					$this->val_string($password),
					$this->val_string($admin_email),
					$this->val_string($type));

				$query = mysqli_query($this->connection, $sql);

				if ($query) {
					return mysqli_insert_id($this->connection);
				} else {
					return false;
				}
			} else {
				return "username_error";
			}
		}

		// getting all records for table view
		public function get_all_login_users()
		{
			$sql = sprintf("SELECT * FROM %s",
				$this->table_name);

			$ins_res = mysqli_query($this->connection, $sql);

			if (mysqli_num_rows($ins_res) > 0) {
				return $this->get_all_rows($ins_res);
			} else {
				return false;
			}
		}

		// getting all records for table view
		public function get_user_by_id($id)
		{
			if ($this->check_if_exists($id)) {
				$sql = sprintf("SELECT * FROM %s WHERE id = %d",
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
		public function update_user($user_id, $person_name, $username, $user_password, $admin_email, $user_type)
		{
			if ($this->check_if_exists($user_id)) {
				$sql = sprintf("UPDATE %s SET person_name = %s, user_name = %s, password = %s, admin_email = %s, admin_type = %s WHERE id = %d",
					$this->table_name,
					$this->val_string($person_name),
					$this->val_string($username),
					$this->val_string($user_password),
					$this->val_string($admin_email),
					$this->val_string($user_type),
					$this->val_string($user_id, "int"));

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

		// checking if email and password matches
		public function check_if_login_user($email, $pass)
		{
			$sql = sprintf("SELECT * FROM %s WHERE user_name = %s AND password = %s",
				$this->table_name,
				$this->val_string($email),
				$this->val_string($pass));

			$ins_res = mysqli_query($this->connection, $sql);

			if (mysqli_num_rows($ins_res) > 0) {
				return $this->get_all_rows($ins_res);
			} else {
				return false;
			}
		}

		function check_if_username_exists($user_name)
		{
			$sql = sprintf("SELECT * FROM %s WHERE BINARY user_name = %s",
				$this->table_name,
				$this->val_string($user_name));

			$ins_res = mysqli_query($this->connection, $sql);

			if (mysqli_num_rows($ins_res) > 0) {
				return false;
			} else {
				return true;
			}
		}

		// deleting record of specific id
		public function delete_user($del_id)
		{
			if ($this->check_if_exists($del_id)) {
				$sql = sprintf("DELETE FROM %s WHERE id = %d",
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
			$sql = sprintf("SELECT * FROM %s WHERE id = %d",
				$this->table_name,
				$this->val_string($id, "int"));

			$ins_res = mysqli_query($this->connection, $sql);

			if (mysqli_num_rows($ins_res) > 0) {
				return true;
			} else {
				return false;
			}
		}

		public function add_new_user_role($user_id, $module, $add_edit, $view)
		{
			for ($i = 0; $i < count($module); $i++) {
				$sql = sprintf("INSERT INTO %s (user_id, module_name, module_add_edit, module_view) 
			VALUES (%d, %s, %s, %s)",
					$this->table_roles,
					$this->val_string($user_id, 'int'),
					$this->val_string($module[$i]),
					$this->val_string($add_edit[$i]),
					$this->val_string($view[$i]));
				mysqli_query($this->connection, $sql);
			}

			return true;
		}

		public function delete_user_role($del_id)
		{
			$sql = sprintf("DELETE FROM %s WHERE user_id = %d",
				$this->table_roles,
				$this->val_string($del_id, "int"));

			$query = mysqli_query($this->connection, $sql);

			if ($query) {
				return true;
			} else {
				return false;
			}
		}

		// checking if email and password matches
		public function get_user_roles_by_id($id)
		{
			$sql = sprintf("SELECT * FROM %s WHERE user_id = $id",
				$this->table_roles);

			$ins_res = mysqli_query($this->connection, $sql);

			if (mysqli_num_rows($ins_res) > 0) {
				return $this->get_all_rows($ins_res);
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