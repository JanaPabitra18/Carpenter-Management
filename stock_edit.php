<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['stockEdit']))
{
	$stock_date=addslashes($_POST['stock_date']);
	$stock_item_id=addslashes($_POST['stock_item_id']);
	$stock_quantity=addslashes($_POST['stock_quantity']);
	$stock_unit=addslashes($_POST['stock_unit']);
	$status=$_POST['status'];
	
	$update_sql="UPDATE tb_stock SET
	stock_date='$stock_date', 
	stock_item_id='$stock_item_id', 
	stock_quantity='$stock_quantity', 
	stock_unit='$stock_unit',
	status='$status'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and stock_id='".$_REQUEST['id']."' and IsDel='0'";
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	
	header('location:stock_list.php?status=successEdit');
	exit;
}
$sql="SELECT * FROM tb_stock WHERE admin_id='".$_SESSION['admin_session_uid']."' and stock_id='".$_REQUEST['id']."' and IsDel='0'";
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
                                <h4 class="m-b-20 header-title">Edit This</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="stock_date" value="<?php echo $fetch['stock_date'];?>">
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
								<div class="row field_wrapper rate_cal">
									<!--Coloumn 3 Start-->
                                    <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Item</label>
                                                    <select class="form-control select2" name="stock_item_id">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql2="select * from tb_item where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and item_for='Final Product'";
                                                        $res2=mysqli_query($con,$sql2) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch2=mysqli_fetch_array($res2))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch2['item_id'];?>" <?php if($fetch['stock_item_id']==$fetch2['item_id']) echo "selected";?>><?php echo $fetch2['item_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Quantity</label>
                                                    <input type="text" class="form-control" name="stock_quantity" id="stock_quantity" placeholder="Some text value..." value="<?php echo $fetch['stock_quantity'];?>" required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Unit</label>
                                                    <select class="form-control select2" name="stock_unit">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql2="select * from tb_unit where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res2=mysqli_query($con,$sql2) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch2=mysqli_fetch_array($res2))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch2['unit_id'];?>" <?php if($fetch['stock_unit']==$fetch2['unit_id']) echo "selected";?>><?php echo $fetch2['unit_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
								</div>
								<!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="stockEdit" class="btn btn-custom btn-bordered" value="Update">&nbsp;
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
		
        
        