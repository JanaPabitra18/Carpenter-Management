<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['billAdd']))
{
	$admin_id=$_SESSION['admin_session_uid'];
	$stock_date=addslashes($_POST['stock_date']);
	
	for($i=0;$i<count($_POST['stock_item_id']);$i++)
  	{
	$stock_item_id=addslashes($_POST['stock_item_id'][$i]);
	$stock_quantity=addslashes($_POST['stock_quantity'][$i]);
	$stock_unit=addslashes($_POST['stock_unit'][$i]);
	
	$insert_sql2="INSERT INTO tb_stock
	(admin_id, stock_item_id, stock_quantity, stock_unit, stock_date)
	VALUES 
	('$admin_id','$stock_item_id','$stock_quantity','$stock_unit','$stock_date')";
	$insert_res2=mysqli_query($con,$insert_sql2) or die(mysqli_error($con));
	}
	header('location:stock_list.php?status=success');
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
                                <h4 class="m-b-20 header-title">Add To Final Stock</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="stock_date">
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            
                                            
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
                                                    <select class="form-control select2" name="stock_item_id[]">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql="select * from tb_item where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and item_for='Final Product'";
                                                        $res=mysqli_query($con,$sql) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch=mysqli_fetch_array($res))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch['item_id'];?>"><?php echo $fetch['item_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Quantity</label>
                                                    <input type="text" class="form-control" name="stock_quantity[]" id="stock_quantity" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Unit</label>
                                                    <select class="form-control select2" name="stock_unit[]">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql="select * from tb_unit where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res=mysqli_query($con,$sql) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch=mysqli_fetch_array($res))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch['unit_id'];?>"><?php echo $fetch['unit_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
								</div>
                                <!--Add Here-->
			 					<span class="add_here"></span>
								<!-- end row -->
								<div class="row">
									<center>
                                    
                                        <input type="button" name="" class="btn btn-custom btn-bordered add_button" value="+ Add New Item">
										<input type="submit" name="billAdd" class="btn btn-custom btn-bordered" value="Save">&nbsp;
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
		
        
        
        
        <!--Copy From Here-->
        					<div class="col-lg-12 field_wrapper_copy" style="display:none">
                                <div class="row remove_this rate_cal">
									<!--Coloumn 3 Start-->
                                    <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Item</label>
                                                    <select class="form-control select2" name="stock_item_id[]">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql="select * from tb_item where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and item_for='Final Product'";
                                                        $res=mysqli_query($con,$sql) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch=mysqli_fetch_array($res))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch['item_id'];?>"><?php echo $fetch['item_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Quantity</label>
                                                    <input type="text" class="form-control" name="stock_quantity[]" id="stock_quantity" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Unit</label>
                                                    <select class="form-control select2" name="stock_unit[]">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql="select * from tb_unit where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res=mysqli_query($con,$sql) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch=mysqli_fetch_array($res))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch['unit_id'];?>"><?php echo $fetch['unit_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Remove</label>
                                                    <input type="button" name="" class="btn btn-danger btn-bordered remove_button" value="X">
                                                </div>
                                            </div>
                                     </div>
								</div>
                             </div>