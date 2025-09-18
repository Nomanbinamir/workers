<?php
require_once("includes/classes/invoice.class.php");
if($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{

?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "Candidates Reports";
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

    <div id="page_content">
        <div id="page_content_inner" >
			<h3 class="heading_b uk-margin-bottom">Revenue Reports</h3>
             <div class="md-card" id="login_card">
            <div class="md-card-content large-padding" id="login_form">
                <div class="login_heading">
                    <div class="user_avatar"></div>
                </div>
				 <div class="uk-grid data-uk-grid-margin">
				 <div class="uk-width-medium-1-3">
					 <div  class="uk-margin-medium-top">
                        <a href="total_view_invoices.php?record=1" class="md-btn md-btn-primary md-btn-block md-btn-large">Total bill</a>
                    </div>
				</div>
				<div class="uk-width-medium-1-3">	
					 <div  class="uk-margin-medium-top">
                        <a href="total_view_invoices.php?record=2" class="md-btn md-btn-primary md-btn-block md-btn-large">Total PAID</a>
                    </div>
				</div>
				<div class="uk-width-medium-1-3">
                    <div  class="uk-margin-medium-top">
                        <a href="total_view_invoices.php?record=3" class="md-btn md-btn-primary md-btn-block md-btn-large">Total UNPAID</a>
                    </div>
				</div>	
				<div class="uk-width-medium-1-3">	
					 <div class="uk-margin-medium-top">
					    <a href="total_view_invoices.php?record=4" class="md-btn md-btn-primary md-btn-block md-btn-large">Overdue Bill</a>
						</div>
					</div>	
				</div>		
           
            
        </div>
            </div>
		</div>
    </div>

    <?php include_once("footer_script.php"); ?>
	
	<!-- page specific plugins -->
	<!-- parsley (validation) -->
	<script>
	// load parsley config (altair_admin_common.js)
	altair_forms.parsley_validation_config();
	</script>
	<script src="bower_components/parsleyjs/dist/parsley.min.js"></script>

	<!--  forms_validation functions -->
	<script src="assets/js/pages/forms_validation.min.js"></script>
	
	<!-- page specific plugins -->
	<script src="assets/js/ajax.js"></script>
</body>
</html>
<?php
}
else
{
	header("location: index.php");
}
?>