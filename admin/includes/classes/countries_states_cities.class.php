<?php
include_once("config.php");
class Countries_states_cities {

    private $country_table = COUNTRIES;
    private $states_table  = STATES;
    private $cities_table  = CITIES;

    // constructor
    public function __construct ()
    {
        $this->connection = mysqli_connect (DB_SERVER, DB_USER, DB_PASSWORD, DB_NAME);
        if (mysqli_connect_errno ($this->connection))
        {
            die ("Failed to connect to MySQL: " . mysqli_connect_error ());
        }
    }

    public function get_all_country_cities ($country_id)
    {
//        $sql = sprintf ("SELECT cities.id,cities.name FROM %s as cities "
//                . " join %s as state on state.id = cities.state_id "
//                . " join %s as country on country.country_id = state.country_id "
//                . " where country.country_id = %d ORDER BY cities.name ",
//                        $this->cities_table ,
//                        $this->states_table ,
//                        $this->country_table ,
//                        $this->val_string ($country_id,'int')
//                        );
//        $ins_res = mysqli_query ($this->connection, $sql);
//        if (mysqli_num_rows ($ins_res) > 0)
//        {
//            return $this->get_all_rows ($ins_res);
//        }
//        else
//        {
//            return false;
//        }
    }

    public function get_all_countries ()
    {
        $sql = sprintf ("SELECT * FROM %s ORDER BY country_name", $this->country_table);
        $ins_res = mysqli_query ($this->connection, $sql);
        if (mysqli_num_rows ($ins_res) > 0)
        {
            return $this->get_all_rows ($ins_res);
        }
        else
        {
            return false;
        }
    }
    
    public function get_all_states ($country_id)
    {
        $sql = sprintf ("SELECT * FROM %s where country_id = %d ORDER BY name",
                        $this->states_table ,
                        $this->val_string ($country_id,'int')
                        );
        $ins_res = mysqli_query ($this->connection, $sql);
        if (mysqli_num_rows ($ins_res) > 0)
        {
            return $this->get_all_rows ($ins_res);
        }
        else
        {
            return false;
        }
    }
    
    public function get_all_cities ($state_id)
    {
        $sql = sprintf ("SELECT * FROM %s where state_id = %d ORDER BY name",
                        $this->cities_table ,
                        $this->val_string ($state_id,'int')
                        );
        $ins_res = mysqli_query ($this->connection, $sql);
        if (mysqli_num_rows ($ins_res) > 0)
        {
            return $this->get_all_rows ($ins_res);
        }
        else
        {
            return false;
        }
    }
    

    // getting all rows from resultset
    function get_all_rows ($result)
    {
        $rows = array ();
        while ($row  = $result->fetch_assoc ())
        {
            $rows[] = $row;
        }

        return $rows;
    }

    function val_string ($value, $type = "")
    {
        $value = (!get_magic_quotes_gpc ()) ? addslashes ($value) : $value;
        switch($type)
        {
            case "int":
                $value = ($value != "") ? intval ($value) : null;
                break;
            default:
                $value = ($value != "") ? "'" . $value . "'" : "''";
        }

        return $value;
    }

}

?>