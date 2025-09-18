<?php
require_once("contend/includes/classes/block.class.php");
require_once("contend/includes/classes/contact.class.php");
$block       = new Block();
$data_1      = "";
$data_2      = "";
$data_social = "";
$result      = $block->get_all_block();
if ($result !== false) {
	foreach ($result as $key => $row) {
		if ($row['block_name'] == "Services Header") {
			$data_1 .= $row['block_detail'];
		}
		if ($row['block_name'] == "Services1") {
			$data_2 .= '<div class="col s12 m3">
        <div class="card hoverable withBorder royalBlueBg">
            <div class="card-image">
              <img class="responsive-img" src="contend/' . $row['block_img'] . '" alt="' . $row['block_detail'] . '">
            </div>
            <div class="card-content padding0-20 white-text servicesSameHeight">
              <h4>' . $row['block_detail'] . '</h4>
            </div>
          </div>
      </div>';
		}
		if ($row['block_name'] == "Services2") {
			$data_2 .= '<div class="col s12 m3">
        <div class="card hoverable withBorder royalBlueBg">
            <div class="card-image">
              <img class="responsive-img" src="contend/' . $row['block_img'] . '" alt="' . $row['block_detail'] . '">
            </div>
            <div class="card-content padding0-20 white-text servicesSameHeight">
              <h4>' . $row['block_detail'] . '</h4>
            </div>
          </div>
      </div>';
		}
		if ($row['block_name'] == "Services3") {
			$data_2 .= '<div class="col s12 m3">
        <div class="card hoverable withBorder royalBlueBg">
            <div class="card-image">
              <img class="responsive-img" src="contend/' . $row['block_img'] . '" alt="' . $row['block_detail'] . '">
            </div>
            <div class="card-content padding0-20 white-text servicesSameHeight">
              <h4>' . $row['block_detail'] . '</h4>
            </div>
          </div>
      </div>';
		}
		if ($row['block_name'] == "Services4") {
			$data_2 .= '<div class="col s12 m3">
        <div class="card hoverable withBorder royalBlueBg">
            <div class="card-image">
              <img class="responsive-img" src="contend/' . $row['block_img'] . '" alt="' . $row['block_detail'] . '">
            </div>
            <div class="card-content padding0-20 white-text servicesSameHeight">
              <h4>' . $row['block_detail'] . '</h4>
            </div>
          </div>
      </div>';
		}
		if ($row['block_name'] == "Services footer") {
			$data_1 .= $row['block_detail'];
		}
		if ($row['block_name'] == "social icon") {
			$data_social .= $row['block_detail'];
		}
	}
}
$contact     = new Contact();
$result      = $contact->get_all_contact();
$profile_doc = $result[0]['contact_dowload_profile'];
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/php; charset=UTF-8"/>
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no"/>
	<title>Services - ServU Manpower</title>

	<!-- CSS  -->
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
	<link href="css/materialize-orig.css" type="text/css" rel="stylesheet" media="screen,projection"/>
	<link href="css/style.css" type="text/css" rel="stylesheet" media="screen,projection"/>
	<style>
		.datadiv ul li {
			list-style-type: circle;
		}
	</style>
</head>
<body class="inner-page-w">
<div class="navbar-fixed">
	<nav>
		<div class="nav-wrapper">
			<div class="row">
				<div class="col s12 m2">
					<a href="#" data-activates="mobile-demo" class="button-collapse"><i class="material-icons">menu</i></a>

					<a href="home.php" class="brand-logo">
						<img src="img/servu-small.jpg" class="responsive-img">
					</a>
				</div>

				<div class="col s12 m10 offset-m2">
					<ul class="left hide-on-med-and-down topmenu">
						<li><a href="home.php" class="waves-effect waves-royal-blue">Home</a></li>
						<li class="active"><a class="dropdown-button waves-effect waves-royal-blue" href="#"
											  data-activates="dropdown1">About Us<i class="material-icons right">arrow_drop_down</i></a>
						</li>
						<li><a href="jobs.php" class="waves-effect waves-royal-blue">Jobs</a></li>
						<li><a href="employee-registration.php" class="waves-effect waves-royal-blue">Upload CV</a></li>
						<li><a href="clients.php" class="waves-effect waves-royal-blue">Clients</a></li>
						<li><a href="contact.php" class="waves-effect waves-royal-blue">Contact</a></li>
						<li><a href="contend/<?php echo $profile_doc; ?>" class="waves-effect waves-royal-blue"
							   target="_blank">Download Profile</a></li>
						<?php echo $data_social; ?>
					</ul>

					<ul id="dropdown1" class="dropdown-content">
						<li><a class="waves-effect waves-royal-blue" href="about.php">About</a></li>
						<li><a class="waves-effect waves-royal-blue" href="vision.php">Vision</a></li>
						<li><a class="waves-effect waves-royal-blue" href="mission.php">Mission</a></li>
						<li><a class="waves-effect waves-royal-blue" href="promise.php">Promise</a></li>
						<li><a class="waves-effect waves-royal-blue" href="services.php">Services</a></li>
						<li><a class="waves-effect waves-royal-blue" href="leader.php">Leader</a></li>
						<li><a class="waves-effect waves-royal-blue" href="team.php">Team</a></li>
					</ul>

					<ul class="side-nav" id="mobile-demo">
						<li><a class="waves-effect waves-royal-blue" href="index.php">Home</a></li>
						<li><a class="waves-effect waves-royal-blue" href="about.php">About</a></li>
						<li><a class="waves-effect waves-royal-blue" href="jobs.php">Jobs</a></li>
						<li><a class="waves-effect waves-royal-blue" href="employee-registration.php">Upload CV</a></li>
						<li><a class="waves-effect waves-royal-blue" href="vision.php">Vision</a></li>
						<li><a class="waves-effect waves-royal-blue" href="mission.php">Mission</a></li>
						<li><a class="waves-effect waves-royal-blue" href="promise.php">Promise</a></li>
						<li><a class="waves-effect waves-royal-blue active" href="services.php">Services</a></li>
						<li><a class="waves-effect waves-royal-blue" href="leader.php">Leader</a></li>
						<li><a class="waves-effect waves-royal-blue" href="team.php">Team</a></li>
						<li><a class="waves-effect waves-royal-blue" href="clients.php">Clients</a></li>
						<li><a class="waves-effect waves-royal-blue" href="contact.php">Contact</a></li>
						<li><a class="waves-effect waves-royal-blue" href="contend/<?php echo $profile_doc; ?>"
							   target="_blank">Download Profile</a></li>
						<?php echo $data_social; ?>
					</ul>
				</div>

			</div>

		</div>
	</nav>

</div>

<div id="about-submenu" class="hide-on-small-only">
	<nav>
		<div class="nav-wrapper">
			<ul id="nav-mobile" class="left">
				<li><a href="about.php">About</a></li>
				<li><a href="vision.php">Vision</a></li>
				<li><a href="mission.php">Mission</a></li>
				<li><a href="promise.php">Promise</a></li>
				<li><a class="sub-active" href="services.php">Services</a></li>
				<li><a href="leader.php">Leader</a></li>
				<li><a href="team.php">Team</a></li>
			</ul>
		</div>
	</nav>
</div>

<div class="page-content-w datadiv">
	<div class="row">
		<div class="col s12">
			<div class="padding20">
				<h1>Our Services</h1>
			</div>
		</div>
		<?php echo $data_2; ?>
		<?php echo $data_1; ?>
	</div>
</div>

<!-- <div class="fixed-action-btn horizontal click-to-toggle" style="bottom: 40px; right: 25px;">
  <a class="btn-floating btn-large darkBg"><i class="material-icons">search</i></a>
  <div class="search-field">
	<input type="text">
  </div>
</div> -->


<!--  Scripts-->
<script src="https://code.jquery.com/jquery-2.1.1.min.js"></script>
<script src="js/materialize.js"></script>
<script src="js/ticker.js"></script>
<script src="js/init.js"></script>

</body>
</html>
