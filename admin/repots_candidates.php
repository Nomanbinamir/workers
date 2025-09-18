<?php
require_once("includes/classes/invoice.class.php");
require_once("includes/classes/countries.class.php");
require_once("includes/classes/category.class.php");
require_once("includes/classes/job.class.php");

if ($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
    ?>
    <!doctype html>
    <!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
    <!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
        <head>
            <?php
            $title        = "Candidates Reports";
            include_once("head_file.php");
            ?>

        </head>
        <body class="sidebar_main_open">
            <!-- main header -->
            <?php require_once("includes/header.php");?>
            <!-- main header end -->

            <!-- main sidebar -->
            <?php require_once("includes/sidebar.php");?>
            <!-- main sidebar end -->
            <?php
            $country      = new Countries();
            $country_data = "";
            $result       = $country->get_all_countries ();
            if ($result !== false)
            {
                foreach ($result as $key => $row)
                {
                    $country_data .= '<option value="' . $row['country_id'] . '">' . $row['country_name'] . '</option>';
                }
            }
            $category   = new Category();
            $data_cat   = "";
            $result_cat = $category->get_all_category ();
            if ($result_cat !== false)
            {
                foreach ($result_cat as $key => $row)
                {
                    $data_cat .= '<option value=' . $row['cat_id'] . '>' . $row['cat_name'] . '</option>';
                }
            }

            $Job           = new Job();
            $position_data = "";
            $result_pos    = $Job->get_all_jobs_by_position ();

            if ($result_pos !== false)
            {
                foreach ($result_pos as $key => $row)
                {
                    $position_data .= '<option value=' . $row['job_title'] . '>' . $row['job_title'] . '</option>';
                }
            }
            ?>
            <div id="page_content">
                <div id="page_content_inner" >
                    <h3 class="heading_b uk-margin-bottom">Candidates Reports</h3>
                    <div class="md-card" id="login_card">
                        <div class="md-card-content large-padding" id="login_form">
                            <div class="login_heading">
                                <div class="user_avatar"></div>
                            </div>
                            <div class="uk-grid data-uk-grid-margin">
                                <div class="uk-width-medium-1-3">
                                    <div class="uk-margin-medium-top">
                                        <a href="total_view_candidate.php?record=1" class="md-btn md-btn-primary md-btn-block md-btn-large">Total Candidates</a>
                                    </div>
                                </div>	
                                <div class="uk-width-medium-1-3">
                                    <div  class="uk-margin-medium-top">
                                        <a href="total_view_candidate.php?record=2" class="md-btn md-btn-primary md-btn-block md-btn-large">Male Candidates</a>
                                    </div>
                                </div>
                                <div class="uk-width-medium-1-3">
                                    <div  class="uk-margin-medium-top">
                                        <a href="total_view_candidate.php?record=3" class="md-btn md-btn-primary md-btn-block md-btn-large">Female Candidates</a>
                                    </div>
                                </div>	
                            </div>
                            <div class="uk-grid" data-uk-grid-margin>
                                <div class="uk-width-medium-1-3">
                                    <div  class="uk-margin-medium-top">
                                        <a href="total_view_candidate.php?record=4" class="md-btn md-btn-primary md-btn-block md-btn-large">Selected Candidates by industry</a>
                                    </div>
                                </div>
                                <div class="uk-width-medium-1-3">
                                    <div class="uk-margin-medium-top">
                                        <a href="total_view_candidate.php?record=5"  class="md-btn md-btn-primary md-btn-block md-btn-large">Rejected Candidates by industry</a>
                                    </div>
                                </div>	
                            </div>


                        </div>
                    </div>



                    <div class="md-card" >
                        <div class="md-card-content large-padding">
                            <form id="form_validation" class="uk-form-stacked" name="" action="total_view_candidate.php?record=6" method="POST">
                                <h3>By Position</h3>
                                <div class="uk-grid" data-uk-grid-margin>
                                    <div class="uk-width-medium-1-4">
                                        <div class="uk-form-row">
                                            <label for="start_date"> Position <span class="req">*</span></label>
                                            <select class="md-input" name="position_id" required class="select_custom">
                                                <option value=""></option>
                                                <?php echo $position_data;?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="uk-width-medium-1-4">
                                        <div class="uk-form-row">
                                            <label for="start_date"> Start Date <span class="req">*</span></label>
                                            <input class="md-input" type="text" id="invoices_date" name="start_date"
                                                   data-uk-datepicker="{format:'DD-MM-YYYY'}" required />
                                        </div>
                                    </div>
                                    <div class="uk-width-medium-1-4">
                                        <div class="uk-form-row">
                                            <label for="end_date"> End date <span class="req">*</span></label>
                                            <input class="md-input" type="text" id="invoices_date" name="end_date"
                                                   data-uk-datepicker="{format:'DD-MM-YYYY'}" required />

                                        </div>
                                    </div>
                                    <div class="uk-width-medium-1-4">
                                        <button type="submit"   value="search" class="md-btn md-btn-primary">search</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="md-card" >
                        <div class="md-card-content large-padding">
                            <form id="form_validation" class="uk-form-stacked" name="" action="total_view_candidate.php?record=7" method="POST">
                                <h3>By Nationality</h3>
                                <div class="uk-grid" data-uk-grid-margin>
                                    <div class="uk-width-medium-1-4">
                                        <div class="uk-form-row">
                                            <label for="start_date"> Nationality <span class="req">*</span></label>
                                            <select class="md-input" name="nationality_id" required class="select_custom">
                                                <option value=""></option>
                                                <?php echo $country_data;?>
                                            </select>

                                        </div>
                                    </div>
                                    <div class="uk-width-medium-1-4">
                                        <div class="uk-form-row">
                                            <label for="start_date"> Start Date <span class="req">*</span></label>
                                            <input class="md-input" type="text" id="invoices_date" name="start_date"
                                                   data-uk-datepicker="{format:'DD-MM-YYYY'}" required />
                                        </div>
                                    </div>
                                    <div class="uk-width-medium-1-4">
                                        <div class="uk-form-row">
                                            <label for="end_date"> End date <span class="req">*</span></label>
                                            <input class="md-input" type="text" id="invoices_date" name="end_date"
                                                   data-uk-datepicker="{format:'DD-MM-YYYY'}" required />

                                        </div>
                                    </div>
                                    <div class="uk-width-medium-1-4">
                                        <button type="submit"   value="search" class="md-btn md-btn-primary">search</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="md-card" >
                        <div class="md-card-content large-padding">                           
                            <form id="form_validation" class="uk-form-stacked" name="" action="total_view_candidate.php?record=8" method="POST">
                                <h3>By Category</h3>
                                <div class="uk-grid" data-uk-grid-margin>
                                    <div class="uk-width-medium-1-4">
                                        <div class="uk-form-row">
                                            <label for="start_date"> Category <span class="req">*</span></label>
                                            <select class="md-input" name="category_id" required class="select_custom">
                                                <option value=""></option>
                                                <?php echo $data_cat;?>
                                            </select>

                                        </div>
                                    </div>
                                    <div class="uk-width-medium-1-4">
                                        <div class="uk-form-row">
                                            <label for="start_date"> Start Date <span class="req">*</span></label>
                                            <input class="md-input" type="text" id="invoices_date" name="start_date"
                                                   data-uk-datepicker="{format:'DD-MM-YYYY'}" required />
                                        </div>
                                    </div>
                                    <div class="uk-width-medium-1-4">
                                        <div class="uk-form-row">
                                            <label for="end_date"> End date <span class="req">*</span></label>
                                            <input class="md-input" type="text" id="invoices_date" name="end_date"
                                                   data-uk-datepicker="{format:'DD-MM-YYYY'}" required />

                                        </div>
                                    </div>
                                    <div class="uk-width-medium-1-4">
                                        <button type="submit"   value="search" class="md-btn md-btn-primary">search</button>
                                    </div>
                                </div>
                            </form>                           
                        </div>
                    </div>
                </div>
            </div>

            <?php include_once("footer_script.php");?>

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
    header ("location: index.php");
}
?>