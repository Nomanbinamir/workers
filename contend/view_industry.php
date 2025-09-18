<?php
require_once("includes/classes/industry.class.php");
if($_SESSION['contant_id'])
{
$industry = new Industry();
$message = "";
$data = "";
$industry_data ="";
$result = $industry->get_all_industry();
if($result !== false)
{
	foreach($result as $key => $row)
	{
		$industry_data .= '<option value="'.$row['industry_id'].'">'.$row['industry_name'].'</option>';
	}
}
if($result !== false)
{
	foreach($result as $key => $row)
	{
		$data .= '<tr>
		<td>'.$row['industry_id'].'</td>
		<td>
		<a href="edit_industry_image.php?industry_id='.$row['industry_id'].'" class="edit_val" title="Update Image"><i class="material-icons md-24 uk-text-default">&#xE2C6;</i></a>
		&nbsp;|&nbsp;
		<a href="edit_industry.php?industry_id='.$row['industry_id'].'" class="edit_val" title="edit"><i class="material-icons md-24 uk-text-primary">&#xE3C9;</i></a>
		&nbsp;|&nbsp;
		<a href="javascript:;" onClick="return delete_val('.$row['industry_id'].');" title="delete"><i class="material-icons md-24 uk-text-danger">&#xE872;</i></a>
		</td>
		
		<td>'.$row['industry_name'].'</td>
		<td ><div style=" width: 150px;height: 50px;overflow: hidden;">'.$row['industry_detail'].'</div></td>
		<td><img     height= "50px" width="50px" src="'.$row['industry_img'].'"/></td>
		</tr>';
	}
}
if(isset($_GET['del_id']))
{

	$industry_id = $_GET['del_id'];
	if($industry->delete_industry($industry_id))
	{
		$message = show_success_msg("Data Deleted Successfully", PHP_SELF);
	}
	else
	{
		$message = show_error_msg("Error Occured. Please Try Again");
	}
}
if(isset($_POST['save_sort']))
{
$industry_1 = $_POST['industry_1'];	
$industry_2 = $_POST['industry_2'];	
$result = $industry->get_industry_by_id($industry_1);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			 $industry_id_1	 = $row['industry_id'];
			 $industry_name_1 = $row['industry_name'];
			 $industry_detail_1 = $row['industry_detail'];
			 $industry_img_1 = $row['industry_img'];
		}
	}
$result = $industry->get_industry_by_id($industry_2);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			 $industry_id_2	 = $row['industry_id'];
			 $industry_name_2 = $row['industry_name'];
			 $industry_detail_2 = $row['industry_detail'];
			 $industry_img_2 = $row['industry_img'];
		}
	}
$result = $industry->update_industry_soap($industry_id_1, $industry_name_2, $industry_detail_2,$industry_img_2);	
$result = $industry->update_industry_soap($industry_id_2, $industry_name_1, $industry_detail_1,$industry_img_1);
	if($result !== true)
	{
		$message = show_error_msg("Error Occured. Please try again.");
	}
	else 
	{
		$message = show_success_msg("Data Update Successfully","view_industry.php");
	}	
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "View Clients";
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
					<h3 class="heading_b uk-margin-bottom">View Clients Details</h3>
					<!-- Messages -->
					<?php echo $message; ?>
					<!-- Messages -->
					<form id="form_validation" name="" action="<?php echo PHP_SELF; ?>" method="POST">
                    <div class="uk-grid" data-uk-grid-margin>
					 
					
					
					<div class="uk-width-1-3">
						<select class="select_custom" name="industry_1" data-placeholder="-----Select------" required >
						<?php echo $industry_data; ?>
						</select>
					</div>
					<div class="uk-width-1-3">	 
						<select  name="industry_2" class="select_custom" data-placeholder="-----Select------" required >
						<?php echo $industry_data; ?>
						</select>
					</div>	
					<div class="uk-width-1-3">	
							<button type="submit" name="save_sort" id="save_sort" value="Sort" class="md-btn md-btn-primary">Swap</button>
						
				    </div>
						</form>
					
					 </div>
					 <div class="uk-grid" data-uk-grid-margin>
                        <div class="uk-width-1-1">
						
							<div class="md-card uk-margin-medium-bottom">
								<div class="md-card-content">
									<table id="dt_default"  class="uk-table" cellspacing="0" width="100%">
										<thead>
										<tr>
											<th>#</th>
											<th>Action</th>
											<th>Name</th>
											<th>URL</th>
											<th>Image</th>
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
	
	<!-- page specific plugins -->
    <!-- datatables -->
    <script src="bower_components/datatables/media/js/jquery.dataTables.min.js"></script>
    <!-- datatables custom integration -->
    <script src="assets/js/custom/datatables_uikit.min.js"></script>
    <!--  datatables functions -->
    <script src="assets/js/pages/plugins_datatables.min.js"></script>
	
	<script>
	function delete_val(id)
	{
		var answer = confirm("Do you want to continue!");
		if(answer)
		{
			window.location="<?php echo PHP_SELF; ?>?del_id="+id;
		}
	}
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