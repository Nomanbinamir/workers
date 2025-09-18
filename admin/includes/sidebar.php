<aside id="sidebar_main">
	<a href="#" class="uk-close sidebar_main_close_button"></a>
	<div class="sidebar_main_header">
		<div class="sidebar_logo"><a href="../home.php"><img src="assets/img/logo_main.png" alt="" height="15" width="71"
														   style="width: 145px; margin-left: 10px;"
														   class="img img-responsive"></a></div>
	</div>
	<div class="menu_section">
		<ul>
			<?php
				if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin") {
					?>
					<li>
						<a href="dashboard.php">
							<span class=""><i class="material-icons">home</i></span>
							Dashboard
						</a>
					</li>
					<hr>
					<?php
					if ($_SESSION['category']['module_add_edit'] == 'yes') {
						?>
						<li>
							<a href="add_category.php">
								<span class=""><i class="material-icons">library_add</i></span>
								Add Category
							</a>
						</li>
						<?php
					}
					?>
					<?php
					if ($_SESSION['category']['module_view'] == 'yes') {
						?>
						<li>
							<a href="view_category.php">
								<span><i class="material-icons">chrome_reader_mode</i></span>
								View Category
							</a>
						</li>
						<?php
					}
					?>
					<?php
					if ($_SESSION['employer']['module_add_edit'] == 'yes') {
						?>
						<li>
							<a href="add_employer.php">
								<span class=""><i class="material-icons">person_add</i></span>
								Add Employer
							</a>
						</li>
						<?php
					}
					?>
					<?php
					if ($_SESSION['employer']['module_view'] == 'yes') {
						?>
						<li>
							<a href="view_employer.php">
								<span class=""><i class="material-icons">view_list</i></span>
								View Employers
							</a>
						</li>
						<?php
					}
					?>
					<?php
					if ($_SESSION['candidate']['module_add_edit'] == 'yes') {
						?>
						<li>
							<a href="add_candidate.php">
								<span class=""><i class="material-icons">group_add</i></span>
								Add Candidate
							</a>
						</li>
						<?php
					}
					?>
					<?php
					if ($_SESSION['candidate']['module_view'] == 'yes') {
						?>
						<li>
							<a href="view_candidate.php">
								<span class=""><i class="material-icons">view_headline</i></span>
								View Candidates
							</a>
							</a>
						</li>
						<?php
					}
					?>
					<?php
					if ($_SESSION['job']['module_add_edit'] == 'yes') {
						?>
						<li>
							<a href="add_job.php">
								<span class=""><i class="material-icons">assignment_ind</i></span>
								Add Job
							</a>
						</li>
						<?php
					}
					?>
					<?php
					if ($_SESSION['job']['module_view'] == 'yes') {
						?>
						<li>
							<a href="view_job.php">
								<span class=""><i class="material-icons">view_carousel</i></span>
								View Jobs
							</a>
						</li>
						<hr>
						<?php
					}
					?>
					<?php
					if ($_SESSION['job_application']['module_add_edit'] == 'yes') {
						?>
						<li>
							<a href="view_regd_applicant.php">
								<span class=""><i class="menu_icon uk-icon-flask"></i></span>
								Regd Job Applications
							</a>
						</li>
						<?php
					}
					?>
					<?php
					if ($_SESSION['interview_schedule']['module_add_edit'] == 'yes') {
						?>
						<li>
							<a href="view_interview.php">
								<span class=""><i class="material-icons">assignment_ind</i></span>
								View Interview Schedules
							</a>
						</li>
						<?php
					}
					?>
					<?php
					if ($_SESSION['selected_candidate']['module_add_edit'] == 'yes') {
						?>
						<li>
							<a href="view_selected_applicant.php">
								<span class=""><i class="menu_icon uk-icon-flask"></i></span>
								View Selected Candidates
							</a>
						</li>
						<?php
					}
					?>
					<?php
					if ($_SESSION['rejected_candidate']['module_add_edit'] == 'yes') {
						?>
						<li>
							<a href="view_rejected_applicant.php">
								<span class=""><i class="menu_icon uk-icon-flask"></i></span>
								View Rejected Candidates
							</a>
						</li>
						<hr>
						<?php
					}
					?>
					<?php
					if ($_SESSION['payment_invoice']['module_add_edit'] == 'yes') {
						?>
						<li>
							<a href="add_invoice.php">
								<span class=""><i class="material-icons">person</i></span>
								Add Payment Invoice
							</a>
						</li>
						<?php
					}
					?>
					<?php
					if ($_SESSION['payment_invoice']['module_view'] == 'yes') {
						?>
						<li>
							<a href="view_invoices.php">
								<span class=""><i class="material-icons">view_list</i></span>
								View Payment Invoices
							</a>
						</li>
						<hr>
						<?php
					}
					?>
					<?php
					if ($_SESSION['user']['module_add_edit'] == 'yes') {
						?>
						<li>
							<a href="add_user.php">
								<span class=""><i class="material-icons">person_add</i></span>
								Add New User
							</a>
						</li>
						<?php
					}
					?>
					<?php
					if ($_SESSION['user']['module_view'] == 'yes') {
						?>
						<li>
							<a href="view_user.php">
								<span class=""><i class="material-icons">view_list</i></span>
								View Users
							</a>
						</li>
						<hr>
						<?php
					}
					?>
					<li>
						&nbsp;
					</li>
					<?php
				}
			?>
			<?php
				if ($_SESSION['ADMIN_TYPE'] == "bdo") {
					?>
					<li>
						<a href="add_interaction.php">
							<span class=""><i class="material-icons">phone</i></span>
							Add Call
						</a>
					</li>
					<li>
						<a href="view_interaction.php">
							<span class=""><i class="material-icons">view_list</i></span>
							View Calls
						</a>
					</li>
					<li>
						<a href="add_todo.php">
							<span class=""><i class="material-icons">&#xE0B9;</i></span>
							Add Todo Task
						</a>
					</li>
					<li>
						<a href="view_todo.php">
							<span class=""><i class="material-icons">view_list</i></span>
							View Todo Tasks
						</a>
					</li>
					<?php
				}
			?>
		</ul>
	</div>
</aside>