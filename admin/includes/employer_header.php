<header id="header_main">
	<div class="header_main_content">
		<nav class="uk-navbar">
			<!-- main sidebar switch -->
			<a href="#" id="sidebar_main_toggle" class="sSwitch sSwitch_left hide-show">
				<span class="sSwitchIcon"></span>
			</a>
			<!-- secondary sidebar switch -->
			<a href="#" id="sidebar_secondary_toggle" class="sSwitch sSwitch_right sidebar_secondary_check">
				<span class="sSwitchIcon"></span>
			</a>
                
			<div class="uk-navbar-flip">
				<ul class="uk-navbar-nav user_actions">
					<li data-uk-dropdown="{mode:'click'}">
						<a href="#" class="user_action_icon"><i class="material-icons md-24 md-light">&#xE878;</i></a>
						<div class="uk-dropdown uk-dropdown-xlarge uk-dropdown-flip uk-dropdown-scrollable">
							<h3 class="heading_c uk-margin-bottom">Reports</h3>
							<ul class="md-list md-list-addon">
								<li>
									<a href="reports_jobs_employer.php">
										<div class="md-list-addon-element">
											<i class="md-list-addon-icon material-icons uk-text-primary">&#xE8F9;</i>
										</div>
										<div class="md-list-content">
											<span class="md-list-heading">JOB's</span>
											<span class="uk-text-small uk-text-muted uk-text-truncate">Click here for JOB Reports</span>
										</div>
									</a>
								</li>
								<li>
									<a href="reports_job_candidate_employer.php">
										<div class="md-list-addon-element">
											<i class="md-list-addon-icon material-icons uk-text-primary">&#xE7F0;</i>
										</div>
										<div class="md-list-content">
											<span class="md-list-heading">Job Candidates</span>
											<span class="uk-text-small uk-text-muted uk-text-truncate">Click here for Job Candidates Reports</span>
										</div>
									</a>
								</li>
							</ul>
						</div>
					</li>
					<li data-uk-dropdown="{mode:'click'}">
						<a href="#" class="user_action_icon"><i class="material-icons md-24 md-light">&#xE7F4;</i><span
								class="uk-badge">0</span></a>
						<div class="uk-dropdown uk-dropdown-xlarge uk-dropdown-flip uk-dropdown-scrollable">
							<ul class="md-list md-list-addon">
								<li>
									<div class="md-list-addon-element">
										<i class="md-list-addon-icon material-icons uk-text-primary"></i>
									</div>
									<div class="md-list-content">
										<span class="md-list-heading">Notification</span>
										<span
											class="uk-text-small uk-text-muted uk-text-truncate">No New Notifications...</span>
									</div>
								</li>
							</ul>
						</div>
					</li>
					<li data-uk-dropdown="{mode:'click'}">
						<a href="#" class="user_action_image">
							<?php
							if (isset($_SESSION['session_emp_pic']) && $_SESSION['session_emp_pic'] != '') { ?>
								<img class="md-user-image" src="<?php echo $_SESSION['session_emp_pic']; ?>" alt=""/>
							<?php } else { ?>
								<img class="md-user-image" src="assets/img/logo_main1.png" alt=""/>
							<?php } ?>
						</a>
						<div class="uk-dropdown uk-dropdown-small uk-dropdown-flip">
							<ul class="uk-nav js-uk-prevent">
								<li><a href="employer_profile.php">Profile</a></li>
								<li><a href="employer_logout.php">Logout</a></li>
							</ul>
						</div>
					</li>
				</ul>
			</div>
		</nav>
	</div>
	<div class="header_main_search_form">
		<i class="md-icon header_main_search_close material-icons">&#xE5CD;</i>
		<form class="uk-form">
			<input type="text" class="header_main_search_input"/>
			<button class="header_main_search_btn uk-button-link"><i class="md-icon material-icons">&#xE8B6;</i>
			</button>
		</form>
	</div>
</header><!-- main header end -->