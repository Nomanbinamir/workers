<?php
require_once("admin/includes/classes/job.class.php");
require_once("admin/includes/classes/contact.class.php");
require_once("admin/includes/classes/news.class.php");
require_once("admin/includes/classes/industry.class.php");
require_once("admin/includes/classes/gov.class.php");
require_once("admin/includes/classes/block.class.php");
require_once("admin/includes/classes/video.class.php");
require_once("admin/includes/classes/quotation.class.php");
$job         = new Job();
$message     = "";
$data        = "";
$data_lates  = "";
$data_advice = "";
$record      = 0;
$hot_jobs = array();
if ($record == 0) {
	$main_tital = "Latest Jobs";
	$result     = $job->get_all_active_jobs();
	$result1    = $job->get_last_three_active_jobs();
	if (count($result1)>0  && $result1 !== false) {
		$hot_jobs   = array_column($result1, 'job_id');
		if ($result1 !== false) {
			foreach ($result1 as $key => $row) {
				$data_lates .= '<li><a href="job-description.php?job_id=' . htmlentities(base64_encode($row['job_id'])) . '">' . $row['job_title'] . '</a></li>';
			}
		}
	}
	
	if ($result !== false) {
		foreach ($result as $key => $row) {
			if (in_array($row['job_id'], $hot_jobs)) {
				continue;
			}
			$data .= '
			<tr>
                            <td><a href="job-description.php?job_id=' . htmlentities(base64_encode($row['job_id'])) . '">' . $row['job_title'] . '</a></td>
                            <td><a href="job-description.php?job_id=' . htmlentities(base64_encode($row['job_id'])) . '">' . $row['job_location'] . '</a></td>';
			$data .= '<td><a href="job-description.php?job_id=' . htmlentities(base64_encode($row['job_id'])) . '">' . $row['job_salary'] . '</a></td>
							 
<td><a href="job-description.php?job_id=' . htmlentities(base64_encode($row['job_id'])) . '">' . date("M d, Y", strtotime($row['job_expiry_date'])) . '</a></td>
							
<td><a href="job-description.php?job_id=' . htmlentities(base64_encode($row['job_id'])) . '">' . $row['job_desig'] . '</a></td>
		    </tr>';
		}
	}
	
	
}
$contact = new Contact();
$result  = $contact->get_all_contact();
if ($result !== false) {
	foreach ($result as $key => $row) {
		$contact_address        = $row['contact_address'];
		$contact_tel            = $row['contact_tel'];
		$contact_fax            = $row['contact_fax'];
		$contact_tollfree       = $row['contact_tollfree'];
		$contact_email          = $row['contact_email'];
		$contact_web            = $row['contact_web'];
		$contact_trade_no       = $row['contact_trade_no'];
		$contact_trade_upload   = $row['contact_trade_upload'];
		$contact_profile_upload = $row['contact_dowload_profile'];
	}
}
$news   = new News();
$data_1 = "";
$result = $news->get_all_news();
if ($result !== false) {
	foreach ($result as $key => $row) {
		$data_1 .= '<div>
                          <li><span>' . $row['news_name'] . ' : ' . $row['news_detail'] . '</span></li>
                        </div>';
	}
}
$data_industry = "";
$industry      = new Industry();
$result        = $industry->get_all_industry();
if ($result !== false) {
	$i = 1;
	$data_industry .= '<div class="row">';
	foreach ($result as $key => $row) {
		$data_industry .= '<li><a target="_blank" href="' . $row['industry_detail'] . '"><img src="contend/' . $row['industry_img'] . '" alt="Al Seer" class="responsive-img"></a></li>';
	}
}
$data_gov_job = "";
$gov          = new Gov();
$result       = $gov->get_all_gov();
if ($result !== false) {
	foreach ($result as $key => $row) {
		$data_gov_job .= '<li><a target="_blank" href="' . $row['gov_url'] . '">' . $row['gov_name'] . '</a></li>';
	}
}
$data_video = "";
$video      = new Video();
$result     = $video->get_all_video();
if ($result !== false) {
	foreach ($result as $key => $row) {
		$video_id = $video->get_youtube_id_from_url($row['video_url']);
		$data_video .= '<iframe class="vdo" src="https://www.youtube.com/embed/' . $video_id . '?rel=0" allowfullscreen="" frameborder="0" allowfullscreen>
		</iframe>';
	}
}
$data_quotation = "";
$quotation      = new quotation();
$result         = $quotation->get_all_quotation();
if ($result !== false) {
	foreach ($result as $key => $row) {
		if ($row['quotation_states']) {
			$data_quotation .= '<img src="contend/' . $row['quotation_img'] . '" class="responsive-img qoute-img  center-block">';
		} else {
			$data_quotation .= $row['quotation_detail'];
		}
	}
}
if (isset($_POST['search_job'])) {
	$data           = "";
	$keyword_search = $_POST['keyword_search'];
	$result         = $job->get_all_jobs_by_keyword($keyword_search);
	if ($result !== false) {
		foreach ($result as $row) {
			$data .= '	<tr>
                            <td><a href="job-description.php?job_id=' . htmlentities(base64_encode($row['job_id'])) . '">' . $row['job_title'] . '</a></td>
                            <td>' . $row['job_location'] . '</td>';
			$data .= '<td>' . $row['job_salary'] . '</td>
							 <td>' . date("M d, Y", strtotime($row['job_expiry_date'])) . '</td>
							<td>' . $row['job_desig'] . '</td>
		    </tr>';
		}
	} else {
		$data .= '<tr><td colspan="4" style="color: red;">Record Not Found</td></tr>';
	}
}
$data_social = "";
$block       = new Block();
$result      = $block->get_all_block();
if ($result !== false) {
	foreach ($result as $key => $row) {
		if ($row['block_name'] == "social icon") {
			$data_social .= $row['block_detail'];
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<?php include('include/head_files.php'); ?>

</head>
<body>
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
						<li><a href="home.php" class="active waves-effect waves-royal-blue">Home</a></li>
						<li><a class="dropdown-button waves-effect waves-royal-blue" href="#"
							   data-activates="dropdown1">About Us<i
									class="material-icons right">arrow_drop_down</i></a></li>
						<li><a href="jobs.php" class="waves-effect waves-royal-blue">Jobs</a></li>
						<li><a href="employee-registration.php" class="waves-effect waves-royal-blue">Upload CV</a></li>
						<li><a href="clients.php" class="waves-effect waves-royal-blue">Clients</a></li>
						<li><a href="contact.php" class="waves-effect waves-royal-blue">Contact</a></li>
<!--						<li><a href="contend/--><?php //echo $contact_profile_upload; ?><!--"-->
<!--							   class="waves-effect waves-royal-blue" target="_blank">Download Profile</a></li>-->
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
						<li><a class="waves-effect waves-royal-blue active" href="index.php">Home</a></li>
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
						<!--<li><a class="waves-effect waves-royal-blue"
							   href="contend/<?php /*echo $contact_profile_upload; */?>" target="_blank">Download
								Profile</a></li>-->
						<?php echo $data_social; ?>
					</ul>
				</div>

			</div>

		</div>
	</nav>
</div>

<div class="row noBMargin">
	<div id="home" class="col s12">
		<div class="row noBMargin">
			<div class="col s12 m2">

				


				<div class="card hoverable withBorder">
					<div class="card-content lightBlue">
						<span class="card-title">Applicants</span>
						<ul>
							<li><a href="employee-registration.php">Upload CV</a></li>
							<li><a target="_black" href="admin/emp_login.php">Login</a></li>

						</ul>
					</div>
				</div>

				<div class="card hoverable withBorder">
					<div class="card-content lightBlue">
						<span class="card-title">Employers</span>
						<ul>
							<li><a href="employer-registration.php">Register</a></li>
							<li><a target="_black" href="admin/employer_login.php">Login</a></li>

						</ul>
					</div>
				</div>

				<div class="card hoverable withBorder height-coming">
					<div class="card-content">
						<span class="card-title">Domestic Manpower</span>

						<div class="center-align">
							</br>
							<a><p>&nbsp;Coming Soon</p></a>
							<p>&nbsp;</p>
						</div>
					</div>
				</div>

				<div class="card hoverable withBorder">
					<div class="card-content lightBlue">
						<span class="card-title">Dear Others</span>
						<ul>
							<li><a href="post-advise.php">Post advise</a></li>
							<li><a href="seek-advise.php">FAQ'S</a></li>

						</ul>
					</div>
				</div>
			</div>

			<div class="col s12 m8">
				<div class="row">
					<div class="col s12 m6">
						<div class="card hoverable quotesW valign-wrapper">
							<?php echo $data_video; ?> <!-- <?php echo $data_quotation; ?> -->
						</div>
					</div>

					<div class="col s12 m6 noPadding">
						<div class="hjobsW valign-wrapper center-align" id="circlesBG">
							<div class="valign" style="width:100%;margin-top: -10%;">
								<p class="ftexb hotjobtext">HOT JOBS</p>
								<p class="blue-grey-text lighten-3 hjobsWdate" style=" margin-top: -6px;"></p>

								<hr class="customHR">

								<div class="center-align hotjobslist">
									<ul class="left-align">
										<?php echo $data_lates; ?>

									</ul>
								</div>


							</div>
						</div>
					</div>

					<div class="col s12">
						<div class="card hoverable withBorder">
							<div class="card-content lightBlue">
                    <span class="card-title text-alignment">Jobs Available <span class="dateOnTable right-align"><form
								method="post" action="#" class="hidem">
								<div class="input-group">

									<input type="text" class="form-control search-txt" id="searchJobInput"
										   placeholder="    Job Title, Keywords" name="keyword_search"
										   style="height: 2.5rem;">

									<button style="margin-top:-6px;" class="btn form-control" type="submit"
											id="searchJobBtn" name="search_job">Search
									</button>

									<a href="home.php" class="btn form-control"
									   style="MARGIN-TOP: -6PX;COLOR: #f5f5f5;">All</a>

								</div><!-- /input-group -->
							</form></span>
					
                   </span>
								</span>
								<div class="tableW">
									<table class="bordered highlight responsive-table">
										<thead class="fixme">
										<tr>
											<th data-field="title">Title</th>
											<th data-field="location">Location</th>

											<th data-field="approx-package" style='width:124px;'>Package
											</th>
											<th data-field="deadline">Deadline</th>
											<th data-field="requirements">Requirements</th>
										</tr>
										</thead>

										<tbody>
										<?php echo $data; ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>

					<div class="col s12">
						<div class="card hoverable withBorder">
							<div class="card-content">
								<div class="ticker-container">
									<div class="ticker-caption">
										<p class="customH1">Recruiting News: </p>
									</div>
									<ul>
										<?php echo $data_1; ?>

									</ul>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>

			<div class="col s12 m2">

				<div class="card hoverable withBorder">
					<div class="card-image img-card">
						<?php echo $data_quotation; ?>

					</div>
				</div>
				<div class="card hoverable withBorder">
					<div class="card-image flag-card">
						<a href="http://info.flagcounter.com/VJop"><img class="center-block"
																		src="http://s07.flagcounter.com/count2/VJop/bg_FFFFFF/txt_000000/border_262AAB/columns_3/maxflags_12/viewers_0/labels_0/pageviews_1/flags_0/percent_0/"
																		alt="Flag Counter" border="0"></a>
						<!-- <?php echo $data_video; ?> -->
					</div>
				</div>

				<div class="card hoverable withBorder">
					<div class="card-content">
						<span class="card-title">Our Clients</span>
						<ul id="ourClientsW">
							<?php echo $data_industry; ?>
						</ul>
					</div>
				</div>
				<div class="card hoverable withBorder">
					<div class="card-content">
						<span class="card-title">Government sites</span>
						<ul id="ourClientsW" class="gov-site ourClientsG">
							<?php echo $data_gov_job; ?>
						</ul>
					</div>
				</div>


			</div>

		</div>
	</div>

	<!-- <div class="fixed-action-btn horizontal click-to-toggle" style="bottom: 40px; right: 25px;">
	  <a class="btn-floating btn-large darkBg"><i class="material-icons">search</i></a>
	  <div class="search-field">
		<input type="text">
	  </div>
	</div> -->


	<!--  Scripts-->
	<?php include('include/footer_file.php'); ?>

</body>
</html>
