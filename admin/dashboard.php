<?php include_once("includes/classes/dashboard.class.php");
if($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin" || $_SESSION['ADMIN_TYPE'] == "bdo")
{
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php
	$title = "Dashboard";
	include_once("head_file.php");
	?>
</head>
<body class="sidebar_main_open">
    <!-- main header -->
		<?php require_once("includes/header.php"); ?>
	<!-- main header end -->

    <!-- main sidebar -->
		<?php require_once("includes/sidebar.php"); ?>
	<!-- main sidebar end -->
	<?php
	if($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
	{
	?>
    <div id="page_content">
        <div id="page_content_inner">
			<h3 class="md-card-toolbar-heading-text">Monthly Progress Report</h3>
            <!-- statistics (small charts) -->
			<div  class="uk-grid uk-grid-width-small-1-1 uk-grid-width-large-1-2 uk-grid-width-xlarge-1-4 uk-text-center" id="dashboard_sortable_cards"  data-uk-grid-margin>

                <div>
                    <div class="md-card md-card-hover md-card-overlay" style="background-color:rgb(245, 124, 0) !important;">
                        <div class="md-card-content">
                            <div class="epc_chart" data-percent="<?php echo $total_employer; ?>" data-bar-color="#039be5">
                                <span class="epc_chart_text"><span class="countUpMe"><?php echo $total_employer; ?></span></span>
                            </div>
                        </div>
                        <div class="md-card-overlay-content" >
                            <div class="uk-clearfix md-card-overlay-header">
                                <h3>
                                   <center> Employer Registered </center>
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
               <div>
                    <div class="md-card md-card-hover md-card-overlay" style="background-color:#039be5  !important;">
                        <div class="md-card-content">
                            <div class="epc_chart" data-percent="<?php echo $total_jobs; ?>" data-bar-color="#e53935">
                                <span class="epc_chart_text"><span class="countUpMe"><?php echo $total_jobs; ?></span></span>
                            </div>
                        </div>
                        <div class="md-card-overlay-content">
                            <div class="uk-clearfix md-card-overlay-header">
                                <h3>
                                     <center>Jobs Posted </center>
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
				<div>
                    <div class="md-card md-card-hover md-card-overlay" style="background-color:#7cb342 !important;">
                        <div class="md-card-content">
                            <div class="epc_chart" data-percent="<?php echo $total_selected; ?>" data-bar-color="#e53935">
                                <span class="epc_chart_text"><span class="countUpMe"><?php echo $total_selected; ?></span></span>
                            </div>
                        </div>
                        <div class="md-card-overlay-content">
                            <div class="uk-clearfix md-card-overlay-header">
                                <h3>
                                    <center> Selected Candidates </center>
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
				<div>
                    <div class="md-card md-card-hover md-card-overlay" style="background-color:#e53935 !important;">
                        <div class="md-card-content">
                            <div class="epc_chart" data-percent="<?php echo $total_rejected; ?>" data-bar-color="#039be5">
                                <span class="epc_chart_text"><span class="countUpMe"><?php echo $total_rejected; ?></span></span>
                            </div>
                        </div>
                        <div class="md-card-overlay-content">
                            <div class="uk-clearfix md-card-overlay-header">
                                <h3>
                                     <center>Rejected Candidates </center>
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- large chart -->

			 <div class="uk-grid" data-uk-grid-margin>
				 <div class="uk-width-1-1">
					<div class="md-card">
						<div class="md-card-content">
							<h4 class="heading_c uk-margin-bottom">Weekly Progress Chart</h4>
							<div id="c3_chart_spline" class="c3chart"></div>
						</div>
					</div>
				</div>
			</div>
            <!-- info cards -->
			<?php
			if($_SESSION['ADMIN_TYPE'] == "super_admin")
			{
			?>
            <div class="uk-grid uk-grid-medium" data-uk-grid-margin>
                <div class="uk-width-large-1-2">
					<h3 class="md-card-toolbar-heading-text">Calls By BDO</h3>
					<div class="md-card">
                        <div class="md-card-content" style="height: 269px; overflow-y: auto;">
                            <ul class="md-list">
                                <?php echo $call_data; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="uk-width-large-1-2">
				<h3 class="md-card-toolbar-heading-text">Pending Payments</h3>
                    <div class="md-card">
                        <div class="md-card-content" style="height: 269px; overflow-y: auto;">
                            <ul class="md-list">
                                <?php echo $data_invoice; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
			<?Php
			}
			?>
			<h3 class="md-card-toolbar-heading-text">
                                Interview Schedules
                            </h3>
		<div class="md-card">
                <div class="md-card-content">
                    <div id="calendar_selectable"></div>
                </div>
            </div>
        </div>
    </div>
	<?php
	}
	?>
	<!-- BDO Dashboard -->
	<?php
	if($_SESSION['ADMIN_TYPE'] == "bdo")
	{
	?>
    <div id="page_content">
        <div id="page_content_inner">
            <!-- info cards -->
            <div class="uk-grid uk-grid-medium" data-uk-grid-margin>
                <div class="uk-width-large-1-2">
					<h3 class="md-card-toolbar-heading-text">Today Calls Record</h3>
					<div class="md-card">
                        <div class="md-card-content" style="height: 600px; overflow-y: auto;">
                            <ul class="md-list">
                                <?php echo $call_data; ?>
                            </ul>
                        </div>
                    </div>
                </div>
				<div class="uk-width-large-1-2">
					<h3 class="md-card-toolbar-heading-text">Today Tasks List</h3>
					<div class="md-card">
                        <div class="md-card-content" style="height: 600px; overflow-y: auto;">
                            <ul class="md-list">
                                <?php echo $data_todo; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
	<?php
	}
	?>
	<!------------------->
    <?php include_once("footer_script.php"); ?>
	<!-- d3 -->
	<script src="bower_components/d3/d3.min.js"></script>
	<!-- metrics graphics (charts) -->
	<script src="bower_components/metrics-graphics/dist/metricsgraphics.min.js"></script>
	<!-- c3.js (charts) -->
	<script src="bower_components/c3js-chart/c3.min.js"></script>
	<!-- peity (small charts) -->
	<script src="bower_components/peity/jquery.peity.min.js"></script>
	<!-- easy-pie-chart (circular statistics) -->
	<script src="bower_components/jquery.easy-pie-chart/dist/jquery.easypiechart.min.js"></script>
	<!-- countUp -->
	<script src="bower_components/countUp.js/countUp.min.js"></script>
	<!--  dashbord functions -->
	<script src="assets/js/pages/dashboard.min.js"></script>
	<!--  calendar functions -->
	<script src="bower_components/fullcalendar/dist/fullcalendar.min.js"></script>
	<!--  graph functions -->
    <script>
	var o="#c3_chart_spline";if($(o).length){
		var i=c3.generate({bindto:o,data:{
			xs: {
				'Direct Applicant': 'x1',
				'Register Applicant': 'x1',
				'Number of Jobs Post': 'x1'
			},
			columns:[
			['x1', <?php echo $dates_week; ?>],
			["Register Applicant", <?php echo $total_regd_app_week; ?>],
			["Number of Jobs Post", <?php echo $total_jobs_week; ?>]
			],type:"spline"},
			axis: {
				x: {
					type: 'timeseries',
					tick: {
						count: 7,
						format: '%A/%d-%m-%Y'
					}
				}
			},color:{pattern:["#5E35B1","#FB8C00","#CD2D00"]}});$window.on("debouncedresize",function(){i.resize()})}
	</script>
	<!--  graph functions -->
	<!--  calendar functions -->
    <script>
	$(function(){altair_fullcalendar.calendar_selectable()}),
	altair_fullcalendar={
	calendar_selectable:function(){
	var t=$("#calendar_selectable");
	t.length&&t.fullCalendar({
	header:{
	left:"title",center:"",
	right:"month,agendaWeek,agendaDay prev,next"},
	buttonIcons:{
	prev:"md-left-single-arrow",next:"md-right-single-arrow",prevYear:"md-left-double-arrow",nextYear:"md-right-double-arrow"
	},
	buttonText:{today:" ",month:" ",week:" ",day:" "},
	aspectRatio:1.5,
	defaultDate: '<?php echo date("Y-m-d", time()); ?>',
	editable:0,
	eventLimit:!0,
	timeFormat:"(h:mm A)",
	defaultView:'agendaDay',
	displayEventEnd: !0,
	firstDay: 1,
	minTime: '09:00:00',
	maxTime: '18:00:00',
	events: [
		<?php echo $data_cal_view; ?>
	],
	viewRender: function(currentView){
		var minDate = moment([<?php echo date("Y", time()); ?>, <?php echo date("m", time()); ?> - 1]),
		maxDate = moment(minDate).endOf('month');
		// Past
		if (minDate >= currentView.start && minDate <= currentView.end) {
			$(".fc-prev-button").prop('disabled', true);
			$(".fc-prev-button").addClass('fc-state-disabled');
		}
		else {
			$(".fc-prev-button").removeClass('fc-state-disabled');
			$(".fc-prev-button").prop('disabled', false);
		}
		// Future
		if (maxDate >= currentView.start && maxDate <= currentView.end) {
			$(".fc-next-button").prop('disabled', true);
			$(".fc-next-button").addClass('fc-state-disabled');
		} else {
			$(".fc-next-button").removeClass('fc-state-disabled');
			$(".fc-next-button").prop('disabled', false);
		}
	}
	})}};
	</script>
</body>
</html>
<?php
}
else
{
	header("location: index.php");
}
?>