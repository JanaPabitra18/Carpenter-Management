<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['vehicle_expenceAdd']))
{
	$admin_id=$_SESSION['admin_session_uid'];
	$vehicle_expence_ammount=addslashes($_POST['vehicle_expence_ammount']);
	$vehicle_expence_date=addslashes($_POST['vehicle_expence_date']);
	$vehicle_expence_cause=addslashes($_POST['vehicle_expence_cause']);
	$vehicle_id=addslashes($_POST['vehicle_id']);
	$vehicle_expence_income=addslashes($_POST['vehicle_expence_income']);
	
	$insert_sql="INSERT INTO tb_vehicle_expence
	(admin_id, vehicle_expence_ammount, vehicle_expence_date, vehicle_expence_cause, vehicle_id, vehicle_expence_income)
	VALUES 
	('$admin_id','$vehicle_expence_ammount','$vehicle_expence_date','$vehicle_expence_cause','$vehicle_id','$vehicle_expence_income')";
	$insert_res=mysqli_query($con,$insert_sql) or die(mysqli_error($con));
	
	header('location:vehicle_expence_list.php?status=success');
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
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="vehicle_expence_date">
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Ammount</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="vehicle_expence_ammount" value="0" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 2 End-->
									<!--Coloumn 3 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Vehicle</label>
                                                    <select class="form-control select2" name="vehicle_id">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql12="select * from tb_vehicle where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res12=mysqli_query($con,$sql12) or die(mysqli_error($con));
                                                        while($fetch12=mysqli_fetch_array($res12))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch12['vehicle_id'];?>"><?php echo $fetch12['vehicle_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 3 End-->
									<!--Coloumn 4 Start-->
											<label class="col-md-2 control-label">Vehicle Income/Expense</label>
                                            <div class="radio radio-info radio-inline">
                                                <input type="radio" id="active" value="1" name="vehicle_expence_income" checked>
                                                <label for="active"> Income </label>
                                            </div>
                                            <div class="radio radio-inline  radio-danger">
                                                <input type="radio" id="inactive" value="0" name="vehicle_expence_income">
                                                <label for="inactive"> Expense </label>
                                            </div>
									<!--Coloumn 4 End-->
                                </div>
                                <!-- end row -->
                                <div class="row">
                                     <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Cause</label>
                                                    <textarea name="vehicle_expence_cause" class="form-control"></textarea>
                                                </div>
                                            </div>
                                     </div>
								</div>
                                <!-- end row -->
								<!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="vehicle_expenceAdd" class="btn btn-custom btn-bordered" value="Save">&nbsp;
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
		
        