<?php
require_once("includes/classes/interaction.class.php");
require_once("includes/classes/further_interaction.class.php");
if($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin" || $_SESSION['ADMIN_TYPE'] == "bdo")
{
$interaction = new Interaction();
$further = new Further();
$message = "";
$data_further_intrection="";
$interaction_id = "";
$interaction_company_name = "";
$interaction_email = "";
$interaction_contact_no = "";
$interaction_address = "";
$interaction_person_name = "";
$interaction_person_designation = "";
$interaction_medium = "";
$interaction_date = "";
$interaction_time = "";
$interaction_comment = "";

$id = (isset($_GET['interaction_id']) ? $_GET['interaction_id'] : "");
if($id !== "") 
{
	$result = $interaction->get_interaction_by_id($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			$interaction_id = $row['interaction_id'];
			$interaction_company_name = $row['interaction_company_name'];
			$interaction_email = strtolower($row['interaction_email']);
			$interaction_contact_no = $row['interaction_contact_no'];
			$interaction_address = $row['interaction_address'];
			$interaction_person_name = $row['interaction_person_name'];
			$interaction_person_designation = $row['interaction_person_designation'];
			$interaction_medium = $row['interaction_medium'];
			$interaction_time = date("h:i A", strtotime($row['interaction_time']));
			$interaction_date_mon = date("M", strtotime($row['interaction_date']));
			$interaction_date_year = date("Y", strtotime($row['interaction_date']));
			$interaction_date_day = date("d", strtotime($row['interaction_date']));
			$interaction_comment = $row['interaction_comment'];
		}
	}
	$result = $further->get_all_further($id);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			if($row['further_interaction_states']== "Close")
			{
			$interaction_further_time = date("h:i A", strtotime($row['further_interaction_time_date']));
			$interaction_further_date_mon = date("M", strtotime($row['further_interaction_time_date']));
			$interaction_further_date_year = date("Y", strtotime($row['further_interaction_time_date']));
			$interaction_further_date_day = date("d", strtotime($row['further_interaction_time_date']));	
			$data_further_intrection .='<div class="timeline_item">
                                            <div class="timeline_icon timeline_icon_danger"><i class="material-icons">&#xE5CD;</i></div>
                                            <div class="timeline_date">'.$interaction_further_date_day.' <span>'.$interaction_further_date_mon.' </span>
											<span>'.$interaction_further_time.'</span>
                                            </div>
                                            <div class="timeline_content">
                                               Close Intreaction
                                                <div class="timeline_content_addon">
                                                    <ul class="md-list md-list-addon">
                                                        <li>
                                                           <div class="md-list-addon-element">
                                                                <img class="md-user-image md-list-addon-avatar" src="assets/img/avatars/avatar_02_tn.png" alt=""/>
                                                            </div>
                                                            <div class="md-list-content">
                                                                <span class="md-list-heading">Comment</span>
                                                                <span class="uk-text-small uk-text-muted">'.$row['further_interaction_comment'].'</span>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>';	
			}
			else if($row['further_interaction_states']== "Converted")
			{
			$interaction_further_time = date("h:i A", strtotime($row['further_interaction_time_date']));
			$interaction_further_date_mon = date("M", strtotime($row['further_interaction_time_date']));
			$interaction_further_date_year = date("Y", strtotime($row['further_interaction_time_date']));
			$interaction_further_date_day = date("d", strtotime($row['further_interaction_time_date']));
			$data_further_intrection.=	'<div class="timeline_item">
                                            <div class="timeline_icon timeline_icon_success"><i class="material-icons">&#xE876;</i></div>
                                            <div class="timeline_date">'.$interaction_further_date_day.' <span>'.$interaction_further_date_mon.' </span>
											<span>'.$interaction_further_time.'</span>
                                            </div>
                                            <div class="timeline_content">
                                                Person Converted in amount <span style="color:green;"><strong>'.$row['further_interaction_amount'].
                                                '</strong></span><div class="timeline_content_addon">
                                                    <ul class="md-list md-list-addon">
                                                        <li>
                                                            <div class="md-list-addon-element">
                                                                <img class="md-user-image md-list-addon-avatar" src="assets/img/avatars/avatar_02_tn.png" alt=""/>
                                                            </div>
                                                            <div class="md-list-content">
                                                                <span class="md-list-heading">Comment</span>
                                                                <span class="uk-text-small uk-text-muted">'.$row['further_interaction_comment'].'</span>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>';
			}
			else
			{
			$interaction_further_time = date("h:i A", strtotime($row['further_interaction_time_date']));
			$interaction_further_date_mon = date("M", strtotime($row['further_interaction_time_date']));
			$interaction_further_date_year = date("Y", strtotime($row['further_interaction_time_date']));
			$interaction_further_date_day = date("d", strtotime($row['further_interaction_time_date']));
			$interaction_further_full_date = date("d-M-Y", strtotime($row['further_interaction_time_date']));
			$data_further_intrection.=	'<div class="timeline_item">
                                            <div class="timeline_icon timeline_icon_warning"><i class="material-icons">&#xE7FE;</i></div>
                                             <div class="timeline_date">'.$interaction_further_date_day.' <span>'.$interaction_further_date_mon.' </span>
											<span>'.$interaction_further_time.'</span>
                                            </div>
                                            <div class="timeline_content">
                                                Contact me again on '. $interaction_further_full_date.' at '.$interaction_further_time.'
                                                <div class="timeline_content_addon">
                                                    <ul class="md-list md-list-addon">
                                                        <li>
                                                            <div class="md-list-addon-element">
                                                                <img class="md-user-image md-list-addon-avatar" src="assets/img/avatars/avatar_02_tn.png" alt=""/>
                                                            </div>
                                                            <div class="md-list-content">
                                                                <span class="md-list-heading">Comment</span>
                                                                <span class="uk-text-small uk-text-muted">'.$row['further_interaction_comment'].'</span>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>';
				
			}
	
		}
	}
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "View BDO Call Details";
	include_once("head_file.php"); 
	?>
	<!-- Time picker -->
	<link rel="stylesheet" href="assets/css/jquery.timepicker.css">
</head>
<body class="sidebar_main_open">
    <!-- main header -->
		<?php require_once("includes/header.php"); ?>
	<!-- main header end -->

    <!-- main sidebar -->
		<?php require_once("includes/sidebar.php"); ?>
	<!-- main sidebar end -->
 <div id="page_content">
        <div id="page_content_inner">
			<h3 class="heading_b uk-margin-bottom">View BDO Call Details</h3>
            <div class="md-card">
                <div class="md-card-content">
				<div class="timeline">
				<div class="timeline_item">
					<div class="timeline_icon timeline_icon_success"><i class="material-icons">&#xE85D;</i></div>
					<div class="timeline_date">
						<?php echo $interaction_date_day; ?>
						<span><?php echo $interaction_date_mon; ?></span>
						<span><?php echo $interaction_date_year; ?></span>
						<br>
						<span><?php echo $interaction_time;?></span>
					</div>
					<div class="timeline_content">
					<div >
					
							<ul class="md-list ">
							<li>
									<div class="md-list-content">
										<span class="md-list-heading">Company Name</span>
										<span class="uk-text-small uk-text-muted"><?php echo $interaction_company_name; ?></span>
									</div>
								</li>
								<li>
									<div class="md-list-content">
										<span class="md-list-heading">Email</span>
										<span class="uk-text-small uk-text-muted"><?php echo $interaction_email; ?></span>
									</div>
								</li>
								<li>
									<div class="md-list-content">
										<span class="md-list-heading">Telephone#</span>
										<span class="uk-text-small uk-text-muted"><?php echo $interaction_contact_no; ?></span>
									</div>
								</li>
								<li>
									<div class="md-list-content">
										<span class="md-list-heading">Address</span>
										<span class="uk-text-small uk-text-muted"><?php echo $interaction_address; ?></span>
									</div>
								</li>
								<li>
									<div class="md-list-content">
										<span class="md-list-heading">Person Called</span>
										<span class="uk-text-small uk-text-muted"><?php echo $interaction_person_name; ?></span>
									</div>
								</li>
								<li>
									<div class="md-list-content">
										<span class="md-list-heading">Designation</span>
										<span class="uk-text-small uk-text-muted"><?php echo $interaction_person_designation; ?></span>
									</div>
								</li>
								<li>
									<div class="md-list-content">
										<span class="md-list-heading">Communicated through</span>
										<span class="uk-text-small uk-text-muted"><?php echo $interaction_medium; ?></span>
									</div>
								</li>
								<li>
									<div class="md-list-content">
										<span class="md-list-heading">Comments</span>
										<span class="uk-text-small uk-text-muted"><?php echo $interaction_comment; ?></span>
									</div>
								</li>
							</ul>
						</div>
					</div>
                </div>
				<?php echo $data_further_intrection;?>
			</div>
			</div>
		</div>
	</div>
  </div>  

    <?php include_once("footer_script.php"); ?>

</body>
</html>
<?php
}
else
{
	header("location: index.php");
}
?>