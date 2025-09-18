<?php
require_once("includes/classes/gov.class.php");
if($_SESSION['contant_id'])
{
$gov = new Gov();
$message = "";
$data = "";
$gov_data ="";
$result = $gov->get_all_gov();
if($result !== false)
{
	foreach($result as $key => $row)
	{
		$gov_data .= '<option value="'.$row['gov_id'].'">'.$row['gov_name'].'</option>';
	}
}
if($result !== false)
{
	foreach($result as $key => $row)
	{
		$data .= '<tr>
		<td>'.$row['gov_id'].'</td>
		<td>
		<a href="edit_gov_image.php?gov_id='.$row['gov_id'].'" class="edit_val" title="Update Image"><i class="material-icons md-24 uk-text-default">&#xE2C6;</i></a>
		&nbsp;|&nbsp;
		<a href="edit_gov.php?gov_id='.$row['gov_id'].'" class="edit_val" title="edit"><i class="material-icons md-24 uk-text-primary">&#xE3C9;</i></a>
		&nbsp;|&nbsp;
		<a href="javascript:;" onClick="return delete_val('.$row['gov_id'].');" title="delete"><i class="material-icons md-24 uk-text-danger">&#xE872;</i></a>
		</td>
		
		<td>'.$row['gov_name'].'</td>
		<td ><div style=" width: 150px;height: 50px;overflow: hidden;">'.$row['gov_url'].'</div></td>
		<td><img     height= "50px" width="50px" src="'.$row['gov_img'].'"/></td>
		</tr>';
	}
}
if(isset($_GET['del_id']))
{

	$gov_id = $_GET['del_id'];
	if($gov->delete_gov($gov_id))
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
$gov_1 = $_POST['gov_1'];	
$gov_2 = $_POST['gov_2'];	
$result = $gov->get_gov_by_id($gov_1);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			 $gov_id_1	 = $row['gov_id'];
			 $gov_name_1 = $row['gov_name'];
			 $gov_url_1 = $row['gov_url'];
			 $gov_img_1 = $row['gov_img'];
		}
	}
$result = $gov->get_gov_by_id($gov_2);
	if($result !== false)
	{
		foreach($result as $key => $row)
		{
			 $gov_id_2	 = $row['gov_id'];
			 $gov_name_2 = $row['gov_name'];
			 $gov_url_2 = $row['gov_url'];
			 $gov_img_2 = $row['gov_img'];
		}
	}
$result = $gov->update_gov_soap($gov_id_1, $gov_name_2, $gov_url_2,$gov_img_2);	
$result = $gov->update_gov_soap($gov_id_2, $gov_name_1, $gov_url_1,$gov_img_1);
	if($result !== true)
	{
		$message = show_error_msg("Error Occured. Please try again.");
	}
	else 
	{
		$message = show_success_msg("Data Update Successfully","");
	}	
}
?>
<!doctype html>
<!--[if lte IE 9]> <html class="lte-ie9" lang="en"> <![endif]-->
<!--[if gt IE 9]><!--> <html lang="en"> <!--<![endif]-->
<head>
    <?php 
	$title = "View gov";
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
					<h3 class="heading_b uk-margin-bottom">View Government sites Details</h3>
					<!-- Messages -->
					<?php echo $message; ?>
					<!-- Messages -->
					<form id="form_validation" name="" action="<?php echo PHP_SELF; ?>" method="POST">
                    <div class="uk-grid" data-uk-grid-margin>
					 
					
					
					<div class="uk-width-1-3">
						<select class="select_custom" name="gov_1" data-placeholder="-----Select------" required >
						<?php echo $gov_data; ?>
						</select>
					</div>
					<div class="uk-width-1-3">	 
						<select  name="gov_2" class="select_custom" data-placeholder="-----Select------" required >
						<?php echo $gov_data; ?>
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