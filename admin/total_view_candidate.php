<?php
require_once("includes/classes/candidate.class.php");
require_once("includes/classes/countries.class.php");
if($_SESSION['ADMIN_TYPE'] == "super_admin" || $_SESSION['ADMIN_TYPE'] == "admin")
{
$candidate = new Candidate();
$message = "";
$data = "";
if($_GET['record'] == 1)
{
		$result = $candidate->get_all_candidates();
		if($result !== false)
		{
			foreach($result as $key => $row)
			{
				$data .= '<tr>
				<td>'.$row['cand_id'].'</td>'; 
				$data .='<td>'.$row['cand_name'].' '. $row['cand_name_last'].'</td>';
				$data .='<td>'.$row['cand_gender'].'</td>';
				$data .='<td>'.$row['cand_edu'].'</td>
				<td>'.$row['cat_name'].'</td>
				<td>'.$row['cand_skill'].'</td>
				<td>'.$row['cand_spec'].'</td>
				<td>'.$row['cand_exp'].'</td>
				<td>'.$row['country_name'].'</td>
				<td>'.$row['cand_mobile'].'</td>
				<td>'.$row['cand_email'].'</td>';
				$data .= '</tr>';
			}
		}
}
else if($_GET['record'] == 2)
{
	$result = $candidate->get_all_candidates_gender('M');
	if($result !== false)
		{
			foreach($result as $key => $row)
			{
				$data .= '<tr>
				<td>'.$row['cand_id'].'</td>
				<td>'.$row['cand_name'].' '. $row['cand_name_last'].'</td>';
				$data .='<td>'.$row['cand_gender'].'</td>
				<td>'.$row['cand_edu'].'</td>
				<td>'.$row['cat_name'].'</td>
				<td>'.//$row['cand_skill'].
					'</td>
				<td>'.$row['cand_spec'].'</td>
				<td>'.$row['cand_exp'].'</td>
				<td>'.$row['country_name'].'</td>
				<td>'.$row['cand_mobile'].'</td>
				<td>'.$row['cand_email'].'</td>';
				$data .= '</tr>';
			}
		}
	
}
elseif($_GET['record'] == 3)
{
	$result = $candidate->get_all_candidates_gender('F');
	if($result !== false)
		{
			foreach($result as $key => $row)
			{
				$data .= '<tr>
				<td>'.$row['cand_id'].'</td>'; 
				$data .='<td>'.$row['cand_name'].' '. $row['cand_name_last'].'</td>';
				$data .='<td>'.$row['cand_gender'].'</td>';
				$data .='<td>'.$row['cand_edu'].'</td>
				<td>'.$row['cat_name'].'</td>
				<td>'.//$row['cand_skill'].
				'</td>
				<td>'.$row['cand_spec'].'</td>
				<td>'.$row['cand_exp'].'</td>
				<td>'.$row['country_name'].'</td>
				<td>'.$row['cand_mobile'].'</td>
				<td>'.$row['cand_email'].'</td>';
				$data .= '</tr>';
			}
		}
	
}
elseif($_GET['record'] == 4)
{
	$result = $candidate->get_all_candidates_states(1);
	if($result !== false)
		{
			foreach($result as $key => $row)
			{
				$data .= '<tr>
				<td>'.$row['cand_id'].'</td>'; 
				$data .='<td>'.$row['cand_name'].' '. $row['cand_name_last'].'</td>';
				$data .='<td>'.$row['cand_gender'].'</td>';
				$data .='<td>'.$row['cand_edu'].'</td>
				<td>'.$row['cat_name'].'</td>
				<td>'.$row['cand_skill'].'</td>
				<td>'.$row['cand_spec'].'</td>
				<td>'.$row['cand_exp'].'</td>
				<td>'.$row['country_name'].'</td>
				<td>'.$row['cand_mobile'].'</td>
				<td>'.$row['cand_email'].'</td>';
				$data .= '</tr>';
			}
		}
	
}
elseif($_GET['record'] == 5)
{
	$result = $candidate->get_all_candidates_states(0);
	if($result !== false)
		{
			foreach($result as $key => $row)
			{
				$data .= '<tr>
				<td>'.$row['cand_id'].'</td>'; 
				$data .='<td>'.$row['cand_name'].' '. $row['cand_name_last'].'</td>';
				$data .='<td>'.$row['cand_gender'].'</td>';
				$data .='<td>'.$row['cand_edu'].'</td>
				<td>'.$row['cat_name'].'</td>
				<td>'.$row['cand_skill'].'</td>
				<td>'.$row['cand_spec'].'</td>
				<td>'.$row['cand_exp'].'</td>
				<td>'.$row['country_name'].'</td>
				<td>'.$row['cand_mobile'].'</td>
				<td>'.$row['cand_email'].'</td>';
				$data .= '</tr>';
			}
		}
	
}
elseif($_GET['record'] == 6)
{
    $position_id = $_POST['position_id'];
     $result = $candidate->get_all_candidates_by_position_id($position_id);
    if($result !== false)
        {
            foreach($result as $key => $row)
            {
                $data .= '<tr>
                <td>'.$row['cand_id'].'</td>'; 
                $data .='<td>'.$row['job_title'].'</td>';
                $data .='<td>'.$row['cand_name'].' '. $row['cand_name_last'].'</td>';
                $data .='<td>'.$row['cand_gender'].'</td>';
                $data .='<td>'.$row['cand_edu'].'</td>


                <td>'.$row['cand_spec'].'</td>
                <td>'.$row['cand_exp'].'</td>
                <td>'.$row['country_name'].'</td>
                <td>'.$row['cand_mobile'].'</td>
                <td>'.$row['cand_email'].'</td>';
                $data .= '</tr>';
            }
        }

}
elseif($_GET['record'] == 7)
{
    $nationality_id = $_POST['nationality_id'];
     $result = $candidate->get_all_candidates_by_nationality('1',$nationality_id);
    if($result !== false)
        {
            foreach($result as $key => $row)
            {
                    $data .= '<tr>
                    <td>'.$row['cand_id'].'</td>'; 
                    $data .='<td>'.$row['cand_name'].' '. $row['cand_name_last'].'</td>';
                    $data .='<td>'.$row['cand_gender'].'</td>';
                    $data .='<td>'.$row['cand_edu'].'</td>
                   
                    
                    <td>'.$row['cand_spec'].'</td>
                    <td>'.$row['cand_exp'].'</td>
                    <td>'.$row['country_name'].'</td>
                    <td>'.$row['cand_mobile'].'</td>
                    <td>'.$row['cand_email'].'</td>';
                    $data .= '</tr>';
            }
        }

}
elseif($_GET['record'] == 8)
{
    $category_id = $_POST['category_id'];
    $result = $candidate->get_all_candidates_by_category_id($category_id,1);
    if($result !== false)
        {
            foreach($result as $key => $row)
            {
                $data .= '<tr>
                <td>'.$row['cand_id'].'</td>
                <td>'.$row['category_name'].'</td>
                <td>'.$row['cand_name'].' '. $row['cand_name_last'].'</td>
                <td>'.$row['cand_gender'].'</td>
                <td>'.$row['cand_edu'].'</td>
                
                <td>'.$row['cand_exp'].'</td>
                <td>'.$row['country_name'].'</td>
                <td>'.$row['cand_mobile'].'</td>
                <td>'.$row['cand_email'].'</td>';
                $data .= '</tr>';
            }
        }

}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "View Candidate";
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

            <div class="md-card">
                <div class="md-card-content">
					<h3 class="heading_b uk-margin-bottom">View Candidate Details</h3>
					<!-- Messages -->
					<?php echo $message; ?>
					<!-- Messages -->
                     <div class="uk-grid" data-uk-grid-margin>
                        <div class="uk-width-1-1">
                            <div class="md-card uk-margin-medium-bottom">
                                <div class="md-card-content">
                                    <table id="dt_tableTools" class="uk-table" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                    <?php if($_GET['record'] == 6) { ?><th>Job Title</th><?php } ?>
                                                    <?php if($_GET['record'] == 8) { ?><th>Category Name</th><?php } ?>
                                                <th>Name</th>
                                                <th>Gender</th>
                                                <th>Education</th>
                                                <?php if($_GET['record'] != 7 && $_GET['record'] != 6 && $_GET['record'] != 8) { ?>
                                                <th>Industry</th>
                                                <th>Skill</th>
                                                <?php } ?>

                                                <?php if($_GET['record'] != 8) { ?>
                                                <th>Speciality</th>
                                                <?php } ?>
                                                <th>Experience</th>
                                                <th>Nationality</th>
                                                <th>Mobile#</th>
                                                <th>Email</th>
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
                </div>
            </div>
			
        </div>
    </div>

    <?php include_once("footer_script.php"); ?>
	<!-- datatables -->
    <script src="bower_components/datatables/media/js/jquery.dataTables.min.js"></script>
    <!-- datatables custom integration -->
    <script src="assets/js/custom/datatables_uikit.min.js"></script>
    <!--  datatables functions -->
    <script src="assets/js/pages/plugins_datatables.min.js"></script>
	<!-- datatables tableTools-->
    <script src="bower_components/datatables-tabletools/js/dataTables.tableTools.js"></script>
	<!-- datatables custom integration -->
    <script src="assets/js/custom/datatables_uikit.min.js"></script>
	<script>
	$.fn.dataTable.TableTools.defaults.aButtons = [ "pdf","xls" ];
 
		$(document).ready(function() {
			$('#example').DataTable( {
				dom: 'T<"clear">lfrtip'
			} );
		} );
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