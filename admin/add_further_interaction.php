<?php
require_once("includes/classes/further_interaction.class.php");
$further = new Further();
$message = "";
$interaction_id_fk = "";
$id = (isset($_GET['interaction_id_fk']) ? $_GET['interaction_id_fk'] : "");

if(isset($_POST['save_interaction']))
{
	$interaction_id_fk = $_POST['interaction_id_fk'];
	$further_interaction_states = $_POST['further_interaction_states'];
	$further_interaction_amount = (isset($_POST['further_interaction_amount']) ? $_POST['further_interaction_amount'] : "");
	$further_interaction_time_date = date("Y-m-d H:i:s", strtotime($_POST['further_interaction_time_date']));	
	$further_interaction_comment = $_POST['further_interaction_comment'];
	
	if($further->add_new_further($interaction_id_fk, $further_interaction_states, $further_interaction_amount, $further_interaction_time_date, $further_interaction_comment))
	{
		$message = show_success_msg("Data Updated Successfully", "view_interaction.php");
	}
	else
	{
		$message = show_error_msg("Error Occured. Please Try Again");
	}
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "Edit BDO Call";
	include_once("head_file.php"); 
	?>
	<!-- Time picker -->
	<link rel="stylesheet" href="assets/css/jquery.timepicker.css">
	<!-- additional styles for plugins -->
    <!-- kendo UI -->
    <link rel="stylesheet" href="bower_components/kendo-ui-core/styles/kendo.common-material.min.css"/>
    <link rel="stylesheet" href="bower_components/kendo-ui-core/styles/kendo.material.min.css"/>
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
			<h3 class="heading_b uk-margin-bottom">Further Interaction</h3>
				<div class="uk-grid" data-uk-grid-margin>
					<div class="uk-width-medium-1-2">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" class="uk-form-stacked" name="" action="<?php echo PHP_SELF; ?>" method="POST">
                               <div class="uk-form-row">
                                    <label for="intrection_states"> States <span class="req">*</span></label>
                                    <select name="further_interaction_states" id="intrection_states" class="select_custom" required>
										<option value="">--Select--</option>
										<option value="Close">Close</option>
										<option value="Converted">Converted</option>
										<option value="Contact Again">Contact Again</option>
									</select>
                                </div>
								<div class="uk-form-row" id="amount_close" style="display: none;">
                                    <label for="further_interaction_amount"> Amount <span class="req">*</span></label>
                                    <input type="number" name="further_interaction_amount" class="md-input" />
                                </div>
								<div class="uk-form-row" id="contact_agin_date_time" style="display: none;">
									<div class="uk-input-group">
										<label for="kUI_datetimepicker_basic" class="uk-form-label">Date & Time*</label>
										<input name="further_interaction_time_date" id="kUI_datetimepicker_basic" />
									</div>
                                </div>
								
								
								 
								<div class="uk-form-row">
                                    <label for="interaction_comment"> Comments <span class="req">*</span></label>
                                    <textarea name="further_interaction_comment" required class="md-input" /></textarea>
                                </div>
                                <div class="uk-form-row">
									<input type="hidden" name="interaction_id_fk" value="<?php echo $id; ?>">
                                    <button type="submit" name="save_interaction" value="save_interaction" class="md-btn md-btn-primary">Save</button>
                                </div>
                            </form>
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
	<!--  Time picker -->
	<script src="assets/js/jquery.timepicker.min.js"></script>
	<!--  forms_validation functions -->
	<script src="assets/js/pages/forms_validation.min.js"></script>
	<!-- uikit functions -->
    <script src="assets/js/uikit_custom.min.js"></script>
    <!-- altair common functions/helpers -->
    <script src="assets/js/altair_admin_common.min.js"></script>
	    <!-- page specific plugins -->
    <!-- kendo UI -->
    <script src="assets/js/kendoui.custom.min.js"></script>
	    <!--  kendoui functions -->
    <script src="assets/js/pages/kendoui.min.js"></script>
	<script>
	
	$(document).ready(function() {
		$(input).kendoDateTimePicker({
  value: new Date()
			});
	});
	$('#intrection_states').on("change", function() {
			if($(this).val() == "Converted")
			{
				$('#amount_close').css('display', 'block');
				$('#amount_close').prop('required', true);
				$('#contact_agin_date_time').css('display', 'none');
				$('#contact_agin_date_time').prop('required', false);
			}
			else if($(this).val() == "Contact Again")
			{
				$('#contact_agin_date_time').css('display', 'block');
				$('#contact_agin_date_time').prop('required', true);
				$('#amount_close').css('display', 'none');
				$('#amount_close').prop('required', false);
			}
			else
				{
				$('#contact_agin_date_time').css('display', 'none');
				$('#contact_agin_date_time').prop('required', false);
				$('#amount_close').css('display', 'none');
				$('#amount_close').prop('required', false);
			}
		});
	</script>
</body>
</html>