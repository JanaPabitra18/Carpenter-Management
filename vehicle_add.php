<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['vehicleAdd']))
{
	$admin_id=$_SESSION['admin_session_uid'];
	$vehicle_name=addslashes($_POST['vehicle_name']);
	$vehicle_number=addslashes($_POST['vehicle_number']);
	$type=addslashes($_POST['type']);
	
	$insert_sql="INSERT INTO tb_vehicle
	(admin_id, vehicle_name, vehicle_number, type)
	VALUES 
	('$admin_id','$vehicle_name','$vehicle_number','$type')";
	$insert_res=mysqli_query($con,$insert_sql) or die(mysqli_error($con));
	
	header('location:vehicle_list.php?status=success');
	exit;
}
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
                                <h4 class="m-b-20 header-title">Add New Expense</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 3 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Vehicle Name</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="vehicle_name" value="0" placeholder="Some text value..." required>
                                                </div>
                                            </div>
											<label class="col-md-2 control-label">Vehicle Type</label>
                                            <div class="radio radio-info radio-inline">
                                                <input type="radio" id="active" value="1" name="type">
                                                <label for="active"> JCB </label>
                                            </div>
                                            <div class="radio radio-inline  radio-danger">
                                                <input type="radio" id="inactive" value="0" name="type">
                                                <label for="inactive"> Others </label>
                                            </div>
                                    </div>
									<!--Coloumn 3 End-->
									<!--Coloumn 4 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Vehicle Number</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="vehicle_number" value="0" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 4 End-->
                                </div>
                                <!-- end row -->
								<!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="vehicleAdd" class="btn btn-custom btn-bordered" value="Save">&nbsp;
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
		
        