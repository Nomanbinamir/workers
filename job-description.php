<?php
require_once("admin/includes/classes/job.class.php");
require_once("admin/includes/classes/block.class.php");
require_once("admin/includes/classes/category.class.php");
$job         = new Job();
$block       = new Block();
$category    = new Category();
$cat_data    = "";
$result_3    = $category->get_all_category();
$result1     = $block->get_all_block();
$data_social = "";
if ($result1 !== false) {
	foreach ($result1 as $key => $row1) {
		if ($row1['block_name'] == "social icon") {
			$data_social .= $row1['block_detail'];
		}
	}
}
$id = (isset ($_GET['job_id']) ? base64_decode($_GET['job_id']) : "");
if ($id !== "") {
	$result = $job->get_job_by_id_for_view($id);
	if ($result !== false) {
		foreach ($result as $key => $row) {
			?>
			<!DOCTYPE html>
			<html lang="en">
			<head>
				<meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
				<meta name="viewport"
					  content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no"/>
				<title>Job Description - ServU Manpower</title>

				<!-- CSS  -->
				<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
				<link rel="stylesheet"
					  href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
				<link href="css/materialize-orig.css" type="text/css" rel="stylesheet" media="screen,projection"/>
				<link href="css/style.css" type="text/css" rel="stylesheet" media="screen,projection"/>
				<style>
					@media print {
						body * {
							visibility: hidden;

						}

						#section-to-print, #section-to-print * {
							visibility: visible;
						}

						#no-section-to-print, #no-section-to-print * {
							display: none;
						}

						.print_only {
							display: block !important;
						}

						#section-to-print {
							position: absolute;
							left: 0;
							top: 0;
						}
					}

					.print_only {
						display: none;
					}
				</style>
			</head>
			<body class="inner-page-w">
			<div class="navbar-fixed" id="no-section-to-print">
				<nav>
					<div class="nav-wrapper">
						<div class="row">
							<div class="col s12 m2">
								<a href="#" data-activates="mobile-demo" class="button-collapse"><i
										class="material-icons">menu</i></a>

								<a href="home.php" class="brand-logo">
									<img src="img/servu-small.jpg" class="responsive-img">
								</a>
							</div>

							<div class="col s12 m10 offset-m2">
								<ul class="left hide-on-med-and-down topmenu">
									<li><a href="home.php" class="waves-effect waves-royal-blue">Home</a></li>
									<li><a class="dropdown-button waves-effect waves-royal-blue" href="#"
										   data-activates="dropdown1">About Us<i class="material-icons right">arrow_drop_down</i></a>
									</li>
									<li><a href="jobs.php" class="waves-effect waves-royal-blue">Jobs</a></li>
									<li><a href="employee-registration.php" class="waves-effect waves-royal-blue">Upload
											CV</a></li>
									<li><a href="clients.php" class="waves-effect waves-royal-blue">Clients</a></li>
									<li><a href="contact.php" class="waves-effect waves-royal-blue">Contact</a></li>
									<li><a href="contend/PROFILE_UPLOAD/Servu-Profile.pdf"
										   class="waves-effect waves-royal-blue">Download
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
									<li><a class="waves-effect waves-royal-blue"
										   href="contend/PROFILE_UPLOAD/Servu-Profile.pdf" target="_blank">Download
											Profile</a></li>
									<?php echo $data_social; ?>
								</ul>
							</div>

						</div>

					</div>
				</nav>

			</div>

			<div class="page-content-w">
				<div class="row" id="no-section-to-print">
					<div class="col s12">
						<div class="padding20">
							<h1 class="ftexb">Job Vacancy</h1>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col s12 m6">
						<div class="paddingLR20">
							<div id="section-to-print">
								<h2>Job Category</h2>
								<p>
									<?php
									if ($result_3 !== false) {
										foreach ($result_3 as $key => $row_3) {
											if ($row_3['cat_id'] == $row['job_ind']) {
												echo $row_3['cat_name'];
											}
										}
									}
									?>
								</p>
								<h2>Job Position</h2>
								<p><?php echo $row['job_title']; ?></p>

								<h2>Job Location</h2>
								<p><?php echo $row['job_location']; ?></p>

								<h2>Job  Competence</h2>
								<p><?php echo $row['job_desig']; ?></p>


								<h2>Experience Required</h2>
								<p><?php echo $row['job_exp_req']; ?></p>

								<!-- <h2>Total Positions</h2>
                                        <p><?php //echo $row['job_tot_pos'];
								?></p> -->


								<!--<h2>Job Timings</h2>
                                        <p><?php //echo $row['job_timing'];
								?></p>-->

								<h2>Package</h2>
								<p><?php echo $row['job_salary']; ?></p>

								<h2>Job Description</h2>
								<p><?php echo $row['job_details']; ?></p>

								<h2 class="print_only">Job Post Date</h2>
								<p class="print_only"><?php echo date("M d, Y", strtotime($row['job_post_date'])); ?></p>


								<!-- <h2 class="print_only" >Employer Details</h2>
                                        <p class="print_only" >
                                            <?php
								// if ($row['job_emp_detail'])
								//{
								//  echo '
								//  <h4 class="print_only">Name : ' . $row['emp_name'] . '<br>
								// Address : ' . $row['emp_address'] . '<br></h4>';
								//}
								// else
								// {
								//echo '<h4>Confidential</h4>';
								//  }
								?>
                                        </p>-->
								<!-- <h2>How To Apply</h2>
								<p>You can apply for this job by clicking the buttons below.We recommend you to apply as
									registered applicant to view your interview schedules and application process
									details.</p> -->
							</div>

							<div class="input-field col s12" style="text-align: center;" id="no-section-to-print">
								<a class="btn btn-primary"
								   href="admin/apply_regd_job.php?job_id=<?php echo htmlentities(base64_encode($row['job_id'])); ?>">Apply</a>
							</div>
						</div>
					</div>

					<div class="col s12 m5" id="no-section-to-print">
						<h2>Share this Job</h2>


						<a href="https://www.facebook.com/sharer/sharer.php?u=http://servuae.com/job-description.php?job_id=<?php echo $_GET['job_id']; ?>"
						   class="center-align social" target="blank"><i class="fa fa-facebook fa-2x"></i></a>

						<a href="http://www.linkedin.com/shareArticle?mini=true&url=https%3A%2F%2Fwww.facebook.com%2FServU-Manpower-Supply-1628167820847191%2Finfo%2F%3Ftab%3Dpage_info%26edited%3Dofficial_page&title=ServU%20Manpower&summary=ServU%20Manpower&source=https%3A%2F%2Fwww.facebook.com%2FServU-Manpower-Supply-1628167820847191%2Finfo%2F%3Ftab%3Dpage_info%26edited%3Dofficial_page"
						   class="center-align social" target="blank"><i class="fa fa-linkedin fa-2x"></i></a>
						<a href="https://twitter.com/intent/tweet?url=URL&text=TEXT&via=YOURTWITTERACCOUNTNAME"
						   class="center-align social" target="blank"><i class="fa fa-twitter-square fa-2x"></i></a>

						<a href="mailto:?subject=ServU%20Manpower&body=ServU%20Manpower%20-%20Job%20Vacancy%20(Related%20to%20you):%20http%3A%2F%2Fservuae.com/job-description.php?job_id=<?php echo $_GET['job_id']; ?>"
						   class="center-align social" target="blank"><i class="fa fa-envelope fa-2x"></i></a>


						<!-- &nbsp;

						 <a href="https://web.facebook.com">
							 <svg version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg"
								  xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
								  viewBox="0 0 112.196 112.196" style="enable-background:new 0 0 112.196 112.196;"
								  xml:space="preserve" width="32px" height="32px">
				   <circle style="fill:#00aeef;" cx="56.098" cy="56.098" r="56.098"/>
								 <path style="fill:#FFFFFF;" d="M70.201,58.294h-10.01v36.672H45.025V58.294h-7.213V45.406h7.213v-8.34
						 c0-5.964,2.833-15.303,15.301-15.303L71.56,21.81v12.51h-8.151c-1.337,0-3.217,0.668-3.217,3.513v7.585h11.334L70.201,58.294z"/>
						 </a>

						 &nbsp;


						 <a href="https://www.linkedin.com">
							 <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
								  version="1.1" id="Capa_1" x="0px" y="0px" viewBox="0 0 486.392 486.392"
								  style="enable-background:new 0 0 486.392 486.392;" xml:space="preserve" width="32px"
								  height="32px">
								   <path
					   d="M243.196,0C108.891,0,0,108.891,0,243.196s108.891,243.196,243.196,243.196     s243.196-108.891,243.196-243.196C486.392,108.861,377.501,0,243.196,0z M182.397,360.994h-60.799V148.197h60.799V360.994z      M153.882,135.156c-15.747,0-28.484-12.768-28.484-28.515s12.768-28.515,28.484-28.515c15.747,0.03,28.515,12.798,28.515,28.515     C182.397,122.388,169.629,135.156,153.882,135.156z M395.193,360.994h-60.799V229.425c0-15.413-4.408-26.204-23.347-26.204 c-31.403,0-37.452,26.204-37.452,26.204v131.569h-60.799V148.197h60.799v20.337c8.694-6.657,30.399-20.307,60.799-20.307     c19.699,0,60.799,11.795,60.799,83.051V360.994z"
					   fill="#00aeef"/>
						 </a> -->


					</div>
					<div class="col s12 m6" id="no-section-to-print">
						<h2>Print</h2>


						<a href="javascript:window.print()" id="no-section-to-print">
							<svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
								 xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
								 viewBox="0 0 24 24" enable-background="new 0 0 24 24" xml:space="preserve" width="32px"
								 height="32px">
                                    <path d="M18,8c-0.3,0-0.7,0-1,0V4H7v4C4.7,8,3,8,3,8v6c0,1.7,1.3,3,3,3h1v3h10v-3h4v-6C21,9.3,19.7,8,18,8z M8,5h8v3
                                          c-2.5,0-5.5,0-8,0V5z M16,19H8v-6h6h2V19z" fill="#047bc1"/>
                                    </svg>
						</a>

						<h2>Job Post Date</h2>
						<p><?php echo date("M d, Y", strtotime($row['job_post_date'])); ?></p>

					</div>
					<div class="col s12 m6">
						<h2>Employer Details</h2>
						<?php
						if ($row['job_emp_detail']) {
							echo '
                                <h4>Name : ' . $row['emp_name'] . '<br>
				Address : ' . $row['emp_address'] . '<br></h4>';
						} else {
							echo '<h4>Confidential</h4>';
						}
						?>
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
			<?php
		}
	}
}
?>