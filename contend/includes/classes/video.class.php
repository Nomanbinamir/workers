<?php
include_once("config.php");
class Video{
	private $table_name = VIDEO_TABLE;
	
	// constructor
	public function __construct() {
		$this -> connection = mysqli_connect(DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
		if (mysqli_connect_errno($this -> connection)) {
			die("Failed to connect to MySQL: " . mysqli_connect_error());
		}
	}
	
	// adding new record
	public function add_new_video($video_name, $video_url) {
				
				$sql = sprintf("INSERT INTO %s (video_name, video_url) 
				VALUES (%s, %s)",
				$this->table_name,
				$this->val_string($video_name),
				$this->val_string($video_url));

				$query = mysqli_query($this->connection, $sql)or die(mysqli_error($this->connection));
				
				if ($query) {
					return true;
				}
				else {
					return false;
				}
		
	}
	
	// getting all records for table view
	public function get_all_video() {
		$sql = sprintf("SELECT * FROM %s ORDER BY video_id DESC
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
		function get_youtube_id_from_url($url)
		{
			if (stristr($url,'youtu.be/'))
				{preg_match('/(https:|http:|)(\/\/www\.|\/\/|)(.*?)\/(.{11})/i', $url, $final_ID); 
			return $final_ID[4]; }
			else 
				{@preg_match('/(https:|http:|):(\/\/www\.|\/\/|)(.*?)\/(embed\/|watch.*?v=|)([a-z_A-Z0-9\-]{11})/i', $url, $IDD); 
			return $IDD[5]; }
		}

	// getting all records for table view
	public function get_video_by_id($id) {
		if($this->check_if_exists($id)) {
			$sql = sprintf("SELECT * FROM %s WHERE video_id = %d", 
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
	public function update_video($video_id, $video_name, $video_url) {
		if($this->check_if_exists($video_id)) {
			$sql = sprintf("UPDATE %s SET video_name = %s, video_url = %s WHERE video_id = %d",
			$this->table_name,
			$this->val_string($video_name),
			$this->val_string($video_url),
			$this->val_string($video_id, "int"));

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
	public function delete_video($del_id) {
		if($this->check_if_exists($del_id)) {
			$sql = sprintf("DELETE FROM %s WHERE video_id = %d",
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
		$sql = sprintf("SELECT * FROM %s WHERE video_id = %d", 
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