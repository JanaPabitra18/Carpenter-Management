<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['expenceEdit']))
{
	$expence_ammount=addslashes($_POST['expence_ammount']);
	$expence_date=addslashes($_POST['expence_date']);
	$expence_cause=addslashes($_POST['expence_cause']);
	
	$update_sql="UPDATE tb_expence SET
	expence_ammount='$expence_ammount', 
	expence_date='$expence_date', 
	expence_cause='$expence_cause'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and expence_id='".$_REQUEST['id']."' and IsDel='0'";
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	
	
	header('location:expence_list.php?status=successEdit');
	exit;
}
$sql="SELECT * FROM tb_expence WHERE admin_id='".$_SESSION['admin_session_uid']."' and expence_id='".$_REQUEST['id']."' and IsDel='0'";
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
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="expence_date" value="<?php echo $fetch['expence_date'];?>">
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Ammount</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="expence_ammount" placeholder="Some text value..." value="<?php echo $fetch['expence_ammount'];?>" required>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 2 End-->
                                </div>
                                <!-- end row -->
                                <div class="row">
                                     <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Cause</label>
                                                    <textarea name="expence_cause" class="form-control"><?php echo $fetch['expence_cause'];?></textarea>
                                                </div>
                                            </div>
                                     </div>
								</div>
								<!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="expenceEdit" class="btn btn-custom btn-bordered" value="Update">&nbsp;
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
		