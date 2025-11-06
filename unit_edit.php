<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['unitEdit']))
{
	$admin_id=$_SESSION['admin_session_uid'];
	$unit_name=addslashes($_POST['unit_name']);
	$status=$_POST['status'];
	
	$update_sql="UPDATE tb_unit SET
	unit_name='$unit_name', 
	status='$status'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and unit_id='".$_REQUEST['id']."' and IsDel='0'";
	
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	header('location:unit_list.php?status=successEdit');
	exit;
}
$sql="SELECT * FROM tb_unit WHERE admin_id='".$_SESSION['admin_session_uid']."' and unit_id='".$_REQUEST['id']."' and IsDel='0'";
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
                                <h4 class="m-b-20 header-title">Edit Unit</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Unit Name</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="unit_name" placeholder="Some text value..." value="<?=$fetch['unit_name'];?>" required>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
											<label class="col-md-2 control-label">Status</label>
                                            <div class="radio radio-info radio-inline">
                                                <input type="radio" id="active" value="1" name="status" <?php if($fetch['status']==1) echo "checked";?>>
                                                <label for="active"> Active </label>
                                            </div>
                                            <div class="radio radio-inline  radio-danger">
                                                <input type="radio" id="inactive" value="0" name="status" <?php if($fetch['status']==0) echo "checked";?>>
                                                <label for="inactive"> Inactive </label>
                                            </div>
                                    </div>
									<!--Coloumn 2 End-->
                                </div>
                                <!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="unitEdit" class="btn btn-custom btn-bordered" value="Save">&nbsp;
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