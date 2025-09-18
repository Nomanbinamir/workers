<?php
require_once("admin/includes/classes/candidate.class.php");
require_once("admin/includes/classes/category.class.php");
require_once("admin/includes/classes/countries.class.php");
require_once("admin/includes/classes/block.class.php");
require_once("admin/includes/classes/countries_states_cities.class.php");
require_once("admin/includes/classes/contact.class.php");
$block       = new Block();
$result1     = $block->get_all_block();
$data_social = "";
if ($result1 !== false) {
	foreach ($result1 as $key => $row1) {
		if ($row1['block_name'] == "social icon") {
			$data_social .= $row1['block_detail'];
		}
	}
}
$category = new Category();
$cat_data = "";
$result   = $category->get_all_category();
if ($result !== false) {
	foreach ($result as $key => $row) {
		$cat_data .= '<option value="' . $row['cat_id'] . '">' . $row['cat_name'] . '</option>';
	}
}
$csc          = new Countries_states_cities();
$country_data = "";
$result       = $csc->get_all_countries();
if ($result !== false) {
	foreach ($result as $key => $row) {
		$country_data .= '<option value="' . $row['country_id'] . '" >' . $row['country_name'] . '</option>';
	}
}
//$country      = new Countries();
//$country_data = "";
//$result       = $country->get_all_countries ();
//if ($result !== false)
//{
//    foreach ($result as $key => $row)
//    {
//        $country_data .= '<option value="' . $row['country_id'] . '">' . $row['country_name'] . '</option>';
//    }
//    $country_data .= '<option value="other">Other</option>';
//}
# origional
$countries_data = "";
$result         = $csc->get_all_countries();
if ($result !== false) {
	foreach ($result as $key => $row) {
		$countries_data .= '<option value="' . $row['country_name'] . '"  id="' . $row['country_id'] . '">' . $row['country_name'] . '</option>';
	}
}
$candidate = new Candidate();
$message   = "";
if (isset ($_POST['save_cand'])) {
	$cand_name      = $_POST['cand_name'];
	$cand_name_last = $_POST['cand_name_last'];
	$cand_gender    = $_POST['cand_gender'];
	$cand_dob       = date("Y-m-d", strtotime($_POST['cand_dob']));
	$cand_edu       = $_POST['cand_edu'];
	$cand_ind       = $_POST['cand_ind'];
	if (in_array('other', $cand_ind)) {
		$other_ind            = $category->add_new_category_by_candidate($_POST['cand_other_pro']);
		$other_key            = array_search('other', $cand_ind); // returns the first key whose value is 'other'
		$cand_ind[$other_key] = $other_ind; // replace 'other' with 'new id'
	}
	$cand_major = $_POST['cand_major'];
	//$cand_other_pro = (isset($_POST['cand_other_pro']) ? ",".$_POST['cand_other_pro'] : "");
	//$cand_spec = $_POST['cand_spec'].''.$cand_other_pro;
	$cand_spec = "";
	$cand_spec = rtrim($cand_spec, ',');
	$cand_exp  = $_POST['cand_exp'];
	$cand_nat  = $_POST['cand_nat'];
	if ($cand_nat == 'other') {
		$country   = new Countries();
		$other_nat = $_POST['other_country'];
		$cand_nat  = $country->add_other_country($other_nat);
	}
	$cand_mobile = $_POST['cand_mobile'];
	//$cand_phone = (isset($_POST['cand_phone']) ? $_POST['cand_phone'] : "");
	$cand_phone = "";
	//$cand_address = $_POST['cand_address'];
	$cand_address    = "";
	$cand_email      = strtolower($_POST['cand_email']);
	$cand_password   = base64_encode($_POST['cand_password']);
	$cand_status     = 1;
	$cv_upload_path  = "admin/";
	$loction_country = $_POST['loction_country'];
	$loction_state   = '';
//    $loction_city    = $_POST['loction_city'];
	$loction_city    = '';
	$cand_cv         = $_FILES['cand_cv']['name'];
	$cand_cv_upload  = $_FILES['cand_cv']['tmp_name'];
	$cv_type         = pathinfo($cand_cv, PATHINFO_EXTENSION);
	$file_array      = explode(".", $cand_cv);
	$file_type       = $file_array[1];
	$cand_pic        = $_FILES['cand_pic']['name'];
	$cand_pic_upload = $_FILES['cand_pic']['tmp_name'];
	$cand_pic_type   = pathinfo($cand_pic, PATHINFO_EXTENSION);
	if (count($file_array) !== 2) {
		if ($file_type == "php") {
			echo '<script>alert("Please upload only *.doc/*.docx/*.pdf");</script>';
		} else {
			echo '<script>alert("No periods allowed in filename, please try again.");</script>';
		}
	} else if ($file_type !== "doc" && $file_type !== "DOC" && $file_type !== "docx" && $file_type !== "DOCX" && $file_type !== "pdf" && $file_type !== "PDF") {
		echo '<script>alert("Please upload only doc/docx/pdf");</script>';
	} else if ($cand_pic_type !== "jpeg" && $cand_pic_type !== "JPEG" && $cand_pic_type !== "png" && $cand_pic_type !== "PNG" && $cand_pic_type !== "png" && $cand_pic_type !== "jpg" && $cand_pic_type !== "JPG") {
		$message = show_error_msg("Please upload only jpg/jpeg/png/gif");
	} else {
		$contact       = new Contact();
		$contact_email = $contact->get_all_contact();
		$contact_email = $contact_email[0]['contact_email'];
		$result        = $candidate->add_new_candidate($cand_name, $cand_name_last, $cand_gender, $cand_dob, $cand_edu, $cand_ind, $cand_spec, $cand_exp, $cand_nat, $cand_mobile, $cand_phone, $cand_address, $cand_email, $cand_password, $cand_cv_upload, $cv_type, $cand_pic_upload, $cand_pic_type, $cand_status, $cv_upload_path, $loction_country, $loction_state, $loction_city, $contact_email, $cand_major);
		if ($result !== true) {
			if ($result == "email_error") {
				echo '<script>alert("Error Occured. Email already exists. Please enter another email id");</script>';
			} else {
				echo '<script>alert("Error Occured. Please try again.");</script>';
			}
		} else {
			echo '<script>
			alert("Applicant Register successfully");
			window.location.replace("admin/emp_login.php")</script>';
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
	<title>Employee Registration - ServU Manpower</title>
	<!-- uikit -->
	<link rel="stylesheet" href="admin/bower_components/uikit/css/uikit.almost-flat.min.css"/>
	<!-- CSS  -->
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
	<link href="css/materialize-orig.css" type="text/css" rel="stylesheet" media="screen,projection"/>
	<link href="css/style.css" type="text/css" rel="stylesheet" media="screen,projection"/>
	<style>
		.parsley-required, .parsley-errors-list {
			color: red;
		}
	</style>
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
						<li class="active"><a href="employee-registration.php" class="waves-effect waves-royal-blue">Upload CV</a></li>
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
						<?php echo $data_social; ?>
					</ul>
				</div>

			</div>

		</div>
	</nav>

</div>

<div class="page-content-w">
	<div class="row">
		<div class="col s12">
			<div class="padding20">
				<h1 class="ftexb">Register as Applicant</h1>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col s12 m6">
			<div class="row">
				<form id="form_validation" role="form" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>"
					  style="margin-left: -16px;" enctype="multipart/form-data" class="col s12">
					<div class="row">
						<div class="input-field col s12">
							<input type="text" id="cand_name" name="cand_name" required autofocus
								   class="md-input validate"/>
							<label for="cand_name">First Name</label>
						</div>
					</div>
					<div class="row">
						<div class="input-field col s12">
							<input type="text" id="cand_name_last" name="cand_name_last" required
								   class="md-input validate"/>
							<label for="cand_name_last">Last Name</label>
						</div>
					</div>
					<div class="row">
						<div class="col s12">
							<label for="val_radio_male" class="uk-form-label">Gender<span class="req">*</span></label>
							<p>
								<input type="radio" name="cand_gender" id="val_radio_male" class="validate" value="M"
									   data-md-icheck required/>
								<label for="val_radio_male" class="inline-label">Male</label>
							</p>
							<input type="radio" name="cand_gender" id="val_radio_female" class="validate" value="F"
								   data-md-icheck required/>
							<label for="val_radio_female" class="inline-label">Female</label>
						</div>
					</div>
					<div class="row">
						<div class="input-field col s12">

							<label for="cand_dob">Date of Birth</label>
						</div>
					</div>
					<div class="row">
						<div class="input-field col s12">
							<input id="cand_dob" name="cand_dob" type="date" class="md-input datepicker"
								   required>
						</div>
					</div>
					<div class="row">
						<div class="input-field col s12">
							<select name="cand_edu" class="browser-default validate" required class="form-control">
								<option value="">--Select Last Degree Title--</option>
								<option value="High school">High school</option>
								<option value="Diploma">Diploma</option>
								<option value="Bachelor">Bachelor</option>
								<option value="Master">Master</option>
								<option value="PHD">PHD</option>
							</select>
						</div>
					</div>
					<div class="row">
						<div class="input-field col s12">
							<textarea name="cand_major" id="textarea1" class="materialize-textarea" required></textarea>
							<label for="textarea1">Last degree Major</label>
						</div>
					</div>
					<div class="row">
						<div class="input-field col s12">
							<select id="Category_other" name="cand_ind[]" class="browser-default validate" required
									multiple class="form-control" style="height: 150px;">
								<option value="">--Select Your Category--</option>
								<?php echo $cat_data; ?>
								<option value="other">other</option>
							</select>
						</div>
						<label>Note:Please hold the ctrl key for selecting multiple Category</label>
					</div>
					<!--<div class="input-field col s12" style="margin-bottom: 15px; display: none;" id="other_view_sector">

						<input id="cand_other_sector" name="cand_ind[]" type="text" class="validate">
						<label for="cand_other_sector">Other Category</label>
					</div>-->
					<!-- <div class="row">
							  <div class="input-field col s12">
							   <select name="cand_spec" class="browser-default validate" id="profession_other" required class="form-control">
									  <option value="">--Select Your Profession--</option>
									  <option value="Owner">Owner</option>
									  <option value="Director">Director</option>
									  <option value="Department Manager">Department Manager</option>
									  <option value="HR">HR</option>
									  <option value="Marketing/Sales">Marketing/Sales</option>
									  <option value="Accountant/ Finance">Accountant/ Finance</option>
									  <option value="Administration">Administration</option>
									  <option value="IT">IT</option>
									  <option value="Business Development">Business Development</option>
									  <option value="Production">Production</option>
									  <option value="Procurement">Procurement</option>
									  <option value="Logistic">Logistic</option>
									  <option value="Personal Assistant/Secretary">Personal Assistant/Secretary</option>
									  <option value="Engineering">Engineering</option>
									  <option value="Office Support">Office Support</option>
									  <option value="other">other</option>
									</select>
							  </div>
					</div>-->
					<div class="input-field col s12" style="margin-bottom: 15px; display: none;" id="other_view">

						<input id="cand_other_pro" name="cand_other_pro" type="text" class="validate">
						<label for="cand_other_pro">Other Category</label>
					</div>
					<div class="row">
						<div class="input-field col s12">
							<input id="cand_exp" name="cand_exp" type="text" class="validate" required>
							<label for="cand_exp">Current Job title</label>
						</div>
					</div>
					<div class="row">
						<div class="input-field col s12">
							<label for="cand_nat">Nationality</label>
						</div>
					</div>
					<div class="row">
						<div class="input-field col s12">
							<select name="cand_nat" id="cand_nat" class="browser-default validate" required>
								<option value="">--Select Your Nationality--</option>
								<?php echo $country_data; ?>
								<option value="other">Other</option>
							</select>
						</div>
					</div>
					<div class="row" id="other_country_div" style="display: none;">
						<div class="input-field col s12">
							<input name="other_country" id="other_country" type="text" class="validate">
							<label for="other_country">Enter Your Nationality</label>
						</div>
					</div>
					<div class="row">
						<div class="input-field col s12">
							<label for="country">Current Location</label>
						</div>
					</div>
					<div class="row">
						<div class="input-field col s12">
							<select name="loction_country" class="countries browser-default validate" id="country"
									required>
								<option value="">--Select Country--</option>
								<?php echo $countries_data; ?>
							</select>
						</div>
						<!--                                <div class="input-field col s4">
															<select name="loction_state" class="states browser-default validate" id="state" required>
																<option value="">Select State</option>
															</select>
														</div>-->
						<!--<div class="input-field col s6">

							<input id="icon_prefix" name="loction_city" type="text" class="validate" required>
							<label for="icon_prefix">Enter City</label>

						</div>-->
					</div>
					<div class="row">
						<div class="input-field col s12">
							<input id="cand_mobile" name="cand_mobile" type="text" class="validate" required>
							<label for="cand_mobile">Mobile Number</label>
						</div>
					</div>
					<!-- <div class="row">
					  <div class="input-field col s12">
							<input id="icon_prefix" name="cand_phone" type="text" class="validate" required>
							<label for="icon_prefix">Enter Your Phone Number</label>
					  </div>
					</div>
					 <div class="row">
					  <div class="input-field col s12">
							<textarea name="cand_address" id="textarea1" class="materialize-textarea" required></textarea>
							<label for="textarea1">Enter Your Address</label>
					  </div>
					</div>-->
					<div class="row">
						<div class="input-field col s12">
							<input name="cand_email" id="cand_email" type="email" class="validate" required>
							<label for="cand_email">Email Address</label>
						</div>
					</div>
					<div class="row">
						<div class="input-field col s12">
							<input name="cand_password" id="password" type="password" class="validate"
								   placeholder="Min. Six Characters Password (xxxxxx)" required>
							<label for="password">Password</label>
						</div>
					</div>
					<div class="row">
						<div class="input-field col s12">
							<div class="file-field input-field">
								<div class="btn">
									<span>Upload CV</span>
									<input name="cand_cv" type="file" required>
								</div>
								<div class="file-path-wrapper">
									<input class="file-path validate" type="text">
								</div>
							</div>
							<span style="font-size: 14px;">Special characters like ) ( . / \ @ are not allowed in file name</span>
						</div>
					</div>

					<div class="row">
						<div class="input-field col s12">
							<div class="file-field input-field">
								<div class="btn">
									<span>Upload Photo</span>
									<input name="cand_pic" type="file" required>
								</div>
								<div class="file-path-wrapper">
									<input class="file-path validate" type="text">
								</div>
							</div>
							<span style="font-size: 14px;">Special characters like ) ( . / \ @ are not allowed in file name</span>
						</div>
					</div>


					<div class="row">
						<div class="input-field col s12 right-align">
							<button class="btn-large waves-effect waves-royal-blue waves-light" type="submit"
									name="save_cand">Apply &nbsp; <i class="material-icons right">send</i>
							</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>

</div>

<!--  Scripts-->
<script src="https://code.jquery.com/jquery-2.1.1.min.js"></script>
<script src="js/materialize.js"></script>
<script src="js/ticker.js"></script>
<script src="js/init.js"></script>
<!-- page specific plugins -->
<script src="admin/bower_components/parsleyjs/dist/parsley.min.js"></script>

<!--  forms_validation functions -->
<script src="admin/assets/js/pages/forms_validation.min.js"></script>
<script>
	$('#Category_other').on("click", function () {
		if ($("#Category_other option[value=other]:selected").length > 0) {
			$('#other_view').css('display', 'block');
			$('#cand_other_pro').prop('required', true);
		} else {
			$('#other_view').css('display', 'none');
			$('#cand_other_pro').prop('required', false);
		}
	});
	//            $('#profession_other').on("change", function () {
	//                if ($(this).val() == "other") {
	//                    $('#other_view').css('display', 'block');
	//                    $('#cand_other_pro').prop('required', true);
	//                } else {
	//                    $('#other_view').css('display', 'none');
	//                    $('#cand_other_pro').prop('required', false);
	//                }
	//            });
	//            $('#sector_other').on("change", function () {
	//                if ($(this).val() == "other") {
	//                    $('#other_view_sector').css('display', 'block');
	//                    $('#cand_other_sector').prop('required', true);
	//                } else {
	//                    $('#other_view_sector').css('display', 'none');
	//                    $('#cand_other_sector').prop('required', false);
	//                }
	//            });
	/*
	 * Candidate Nationality Other Field
	 */
	$('#cand_nat').on("change", function () {
		if ($(this).val() == "other") {
			$('#other_country_div').css('display', 'block');
			$('#other_country').prop('required', true);
		} else {
			$('#other_country_div').css('display', 'none');
			$('#other_country').prop('required', false);
		}
	});
</script>
<script>
	$(document).ready(function () {

//                $('#country').change(function () {
//                    var id = $('#country option:selected').attr('id');
//
//                    $.ajax({
//                        type: 'POST',
//                        url: 'admin/ajax_calls.php',
//                        data: {country_id: id},
//                        success: function (data)
//                        {
//
//                            $('#city').html(data);
//                        },
//                        error: function (data)
//                        {
//                            console.log(data);
//                        }
//                    });
//
//                });
//                $('#state').change(function () {
//                    var id = $('#state option:selected').attr('id');
//                    $.ajax({
//                        type: 'POST',
//                        url: 'admin/ajax_calls.php',
//                        data: {state_id: id},
//                        success: function (data)
//                        {
//                            $('#city').html(data);
//                        },
//                        error: function (data)
//                        {
//                            console.log(data);
//                        }
//                    });
//
//                });
	});
</script>
<script>
	$('.datepicker').pickadate({
		selectMonths: true, // Creates a dropdown to control month
		selectYears : true, // Creates a dropdown to control month
		format      : 'dd-mm-yyyy',
		selectYears : 80,
		onClose     : function () {
			if ($("#cand_dob").hasClass('invalid')) {
				$("#cand_dob").removeClass('invalid').addClass('valid');
			} else {
				$("#cand_dob").addClass('valid');
			}
		}
	});
</script>
</body>
</html>
