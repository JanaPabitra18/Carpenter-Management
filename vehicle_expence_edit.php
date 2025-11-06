<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['vehicle_expenceEdit']))
{
	$vehicle_expence_ammount=addslashes($_POST['vehicle_expence_ammount']);
	$vehicle_expence_date=addslashes($_POST['vehicle_expence_date']);
	$vehicle_expence_cause=addslashes($_POST['vehicle_expence_cause']);
	$vehicle_id=addslashes($_POST['vehicle_id']);
	$vehicle_expence_income=addslashes($_POST['vehicle_expence_income']);
	
	$update_sql="UPDATE tb_vehicle_expence SET
	vehicle_expence_ammount='$vehicle_expence_ammount', 
	vehicle_expence_date='$vehicle_expence_date', 
	vehicle_expence_cause='$vehicle_expence_cause', 
	vehicle_id='$vehicle_id', 
	vehicle_expence_income='$vehicle_expence_income'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and vehicle_expence_id='".$_REQUEST['id']."' and IsDel='0'";
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	
	
	header('location:vehicle_expence_list.php?status=successEdit');
	exit;
}
$sql="SELECT * FROM tb_vehicle_expence WHERE admin_id='".$_SESSION['admin_session_uid']."' and vehicle_expence_id='".$_REQUEST['id']."' and IsDel='0'";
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
									<!--Coloumn 1 Start-->

                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="vehicle_expence_date" value="<?php echo $fetch['vehicle_expence_date'];?>">
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Ammount</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="vehicle_expence_ammount" placeholder="Some text value..." value="<?php echo $fetch['vehicle_expence_ammount'];?>" required>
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
                                                        <option value="<?php echo $fetch12['vehicle_id'];?>" <?php if($fetch12['vehicle_id']==$fetch['vehicle_id']) echo "selected";?>><?php echo $fetch12['vehicle_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 3 End-->
									<!--Coloumn 4 Start-->
                                    
											<label class="col-md-2 control-label">Vehicle Income/Expense</label>
                                            <div class="radio radio-info radio-inline">
                                                <input type="radio" id="active" value="1" name="vehicle_expence_income"  <?php if($fetch['vehicle_expence_income']==1) echo "checked";?>>
                                                <label for="active"> Income </label>
                                            </div>
                                            <div class="radio radio-inline  radio-danger">
                                                <input type="radio" id="inactive" value="0" name="vehicle_expence_income"  <?php if($fetch['vehicle_expence_income']==0) echo "checked";?>>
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
                                                    <textarea name="vehicle_expence_cause" class="form-control"><?php echo $fetch['vehicle_expence_cause'];?></textarea>
                                                </div>
                                            </div>
                                     </div>
								</div>
								<!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="vehicle_expenceEdit" class="btn btn-custom btn-bordered" value="Update">&nbsp;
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
		