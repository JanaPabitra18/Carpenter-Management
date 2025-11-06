<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['vehicleEdit']))
{
	$vehicle_name=addslashes($_POST['vehicle_name']);
	$vehicle_number=addslashes($_POST['vehicle_number']);
	$type=addslashes($_POST['type']);
	
	$update_sql="UPDATE tb_vehicle SET
	vehicle_name='$vehicle_name', 
	type='$type', 
	vehicle_number='$vehicle_number'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and vehicle_id='".$_REQUEST['id']."' and IsDel='0'";
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	
	
	header('location:vehicle_list.php?status=successEdit');
	exit;
}
$sql="SELECT * FROM tb_vehicle WHERE admin_id='".$_SESSION['admin_session_uid']."' and vehicle_id='".$_REQUEST['id']."' and IsDel='0'";
$res=mysqli_query($con,$sql) or die(mysqli_error($con));
$fetch=mysqli_fetch_array($res);
?>
<!--====================================================php Code Section End====================================================================-->
        <div class="page-contentbar">

                <!--left navigation start-->
                <?php include("common/leftSidebar.php");?>
                <!--left navigation end-->

                <!-- START PAGE CONTENT -->
                <div id="page-right-content">

                    <div class="container">
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="m-b-20 header-title">Edit Expense</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 3 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Vehicle Name</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="vehicle_name" value="<?php echo $fetch['vehicle_name'];?>" placeholder="Some text value..." required>
                                                </div>
                                            </div>
											<label class="col-md-2 control-label">Vehicle Type</label>
                                            <div class="radio radio-info radio-inline">
                                                <input type="radio" id="active" value="1" name="type" <?php if($fetch['type']==1) echo "checked";?>>
                                                <label for="active"> JCB </label>
                                            </div>
                                            <div class="radio radio-inline  radio-danger">
                                                <input type="radio" id="inactive" value="0" name="type" <?php if($fetch['type']==0) echo "checked";?>>
                                                <label for="inactive"> Others </label>
                                            </div>
                                    </div>
									<!--Coloumn 3 End-->
									<!--Coloumn 4 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Vehicle Number</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="vehicle_number" value="<?php echo $fetch['vehicle_number'];?>" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 4 End-->
                                </div>
                                <!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="vehicleEdit" class="btn btn-custom btn-bordered" value="Update">&nbsp;
										<input type="reset" class="btn btn-dark btn-bordered" onclick="window.history.back()" value="Back">
									</center>
								</div>
								<!-- end row -->
                                </form>
								
                            </div> <!-- end col -->
                        </div> <!-- end row -->
                    </div>
                    <!-- end container -->

                    <?php include("common/footerCopyight.php");?> <!-- end footer -->

                </div>
                <!-- End #page-right-content -->

            </div>
		<?php include("common/footer.php");?>
		