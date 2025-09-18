<?php
require_once("includes/classes/candidate.class.php");
require_once("includes/classes/category.class.php");
require_once("includes/classes/countries.class.php");
require_once("includes/classes/countries_states_cities.class.php");
$csc = new Countries_states_cities();
if (isset ($_POST['country_id'])) {
	$states_data = "<option>Select State</option>";
	$result      = $csc->get_all_states($_POST['country_id']);
	if ($result !== false) {
		foreach ($result as $key => $row) {
			$states_data .= '<option value="' . $row['name'] . '"  id="' . $row['id'] . '">' . $row['name'] . '</option>';
		}
	}
	echo $states_data;
}
if (isset ($_POST['state_id'])) {
	$states_data = "<option>Select City</option>";
	$result      = $csc->get_all_cities($_POST['state_id']);
	if ($result !== false) {
		foreach ($result as $key => $row) {
			$states_data .= '<option value="' . $row['name'] . '"  id="' . $row['id'] . '">' . $row['name'] . '</option>';
		}
	}
	echo $states_data;
}
?>