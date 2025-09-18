<?php
require_once("contend/includes/classes/advise.class.php");
require_once("contend/includes/classes/block.class.php");
require_once("contend/includes/classes/contact.class.php");
$block            = new Block();
$result1          = $block->get_all_block();
$data_social      = "";
$data_full_advise = "";
if ($result1 !== false) {
	foreach ($result1 as $key => $row1) {
		if ($row1['block_name'] == "social icon") {
			$data_social .= $row1['block_detail'];
		}
	}
}
$advise  = new Advise();
$result1 = $advise->get_all_advise();
if ($result1 !== false) {
	foreach ($result1 as $key => $row1) {
		if ($row1['advise_status'] == 1) {
			$data_full_advise .= '<div class="col s10">
          <div class="card hoverable transparent">
            <div class="card-content" style="padding: 20px;">
              <h2><a href="seek-advise-read-more.php?id=' . $row1['advise_id'] . '">' . $row1['advise_topic'] . '</a></h2>
              <h4>' . $row1['advise_author_name'] . '</h4>

              <p>
                ' . $row1['advise_content'] . '
              </p>
            </div>
            <div class="card-action">
              <a href="seek-advise-read-more.php?id=' . $row1['advise_id'] . '">Read more</a>
            </div>
          </div>
        </div>';
		}
	}
}
$contact     = new Contact();
$result      = $contact->get_all_contact();
$profile_doc = $result[0]['contact_dowload_profile'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no"/>
	<title>FAQ's - ServU Manpower</title>

	<!-- CSS  -->
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
	<link href="css/materialize-orig.css" type="text/css" rel="stylesheet" media="screen,projection"/>
	<link href="css/style.css" type="text/css" rel="stylesheet" media="screen,projection"/>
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
						<li><a class="dropdown-button waves-effect waves-royal-blue" href="#"
							   data-activates="dropdown1">About Us<i
									class="material-icons right">arrow_drop_down</i></a></li>
						<li><a href="jobs.php" class="waves-effect waves-royal-blue">Jobs</a></li>
						<li><a href="employee-registration.php" class="waves-effect waves-royal-blue">Upload CV</a></li>
						<li><a href="clients.php" class="waves-effect waves-royal-blue">Clients</a></li>
						<li><a href="contact.php" class="waves-effect waves-royal-blue">Contact</a></li>
						<li><a href="contend/<?php echo $profile_doc; ?>" class="waves-effect waves-royal-blue">Download
								Profile</a></li>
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
						<li><a class="waves-effect waves-royal-blue" href="services.php">Services</a></li>
						<li><a class="waves-effect waves-royal-blue" href="leader.php">Leader</a></li>
						<li><a class="waves-effect waves-royal-blue" href="team.php">Team</a></li>
						<li><a class="waves-effect waves-royal-blue" href="clients.php">Clients</a></li>
						<li><a class="waves-effect waves-royal-blue" href="contact.php">Contact</a></li>
						<li><a class="waves-effect waves-royal-blue" href="contend/<?php echo $profile_doc; ?>">Download
								Profile</a></li>
						<?php $data_social; ?>
					</ul>
				</div>

			</div>

		</div>
	</nav>

</div>

<div class="page-content-w">
	<div class="row noMarB">
		<div class="col s12">
			<div class="padding20">
				<h1 class="ftexb">FAQ's</h1>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="paddingLR20 seek-advise-w">


			<?php echo $data_full_advise; ?>
		</div>

	</div>

</div>

<!--  Scripts-->
<script src="https://code.jquery.com/jquery-2.1.1.min.js"></script>
<script src="js/materialize.js"></script>
<script src="js/ticker.js"></script>
<script src="js/init.js"></script>

</body>
</html>
