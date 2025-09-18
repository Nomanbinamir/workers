<?php
require_once("includes/classes/contact.class.php");
if($_SESSION['contant_id'])
{
$contact = new Contact();
$message = "";
if(isset($_POST['save_contact']))
{
	$contact_address = $_POST['contact_address'];
	$contact_tel = $_POST['contact_tel'];
	$contact_fax = $_POST['contact_fax'];
	$contact_tollfree = $_POST['contact_tollfree'];
	$contact_email = $_POST['contact_email'];
	$contact_web = $_POST['contact_web'];
	
	
				$result = $contact->add_new_contact($contact_address, $contact_tel, $contact_fax, $contact_tollfree, $contact_email, $contact_web);
				if($result !== true)
				{
					$message = show_error_msg("Error Occured. Please try again.");
				}
				else 
				{
					$message = show_success_msg("Data Inserted Successfully");
				}
		
	
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "Add contact";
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
        <div id="page_content_inner">
			<h3 class="heading_b uk-margin-bottom">Add New contact</h3>
				<div class="uk-grid" data-uk-grid-margin="">
					<div class="uk-width-medium-1-1">
						<!-- Messages -->
							<?php echo $message; ?>
						<!-- Messages -->
						<div class="md-card">
							<div class="md-card-content">
                            <form id="form_validation" name="" action="<?php echo PHP_SELF; ?>" method="POST" enctype="multipart/form-data">
							<div class="uk-form-row">
                                    <label for="contact_web">Website<span class="req">*</span></label>
                                    <input type="text" name="contact_web" required autofocus class="md-input" />
                            </div>
                                <div class="uk-form-row">
                                    <label for="contact_email">Email<span class="req">*</span></label>
                                    <input type="text" name="contact_email" required autofocus class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="contact_tollfree">Telephone<span class="req">*</span></label>
                                    <input type="text" name="contact_tollfree" required autofocus class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="contact_fax">Fax<span class="req">*</span></label>
                                    <input type="text" name="contact_fax" required autofocus class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="contact_tel">Mobile<span class="req">*</span></label>
                                    <input type="text" name="contact_tel" required autofocus class="md-input" />
                                </div>
								<div class="uk-form-row">
                                    <label for="contact_address"> Address <span class="req">*</span></label>
                                    <textarea class="ckeditor" name="contact_address" required class="md-input" /></textarea>
                                </div>
                                <div class="uk-form-row">
                                    <button type="submit" name="save_contact" value="save_contact" class="md-btn md-btn-primary">Save</button>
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
	<script type="text/javascript" src="ckeditor/ckeditor.js"></script>
</body>
</html>
<?php
}
else
{
	header("location: index.php");
}
?>