<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['cutAdd']))
{
	$admin_id=$_SESSION['admin_session_uid'];
	$cut_raw_date=addslashes($_POST['cut_raw_date']);
	$cut_raw_employee=implode(",",$_POST['cut_raw_employee']);
	
	for($i=0;$i<count($_POST['cut_raw_item']);$i++)
  	{
	$cut_raw_item=addslashes($_POST['cut_raw_item'][$i]);
	$cut_raw_quantity=addslashes($_POST['cut_raw_quantity'][$i]);
	$cut_raw_available=addslashes($_POST['cut_raw_available'][$i]);
	$cut_raw_available_after_cut=addslashes($_POST['cut_raw_available_after_cut'][$i]);
	$cut_raw_wastage=addslashes($_POST['cut_raw_wastage'][$i]);
	$cut_raw_quantity_actual=addslashes($_POST['cut_raw_quantity_actual'][$i]);
	$cut_raw_unit=addslashes($_POST['cut_raw_unit'][$i]);
	
	$insert_sql2="INSERT INTO tb_cut_raw
	(admin_id, cut_raw_date, cut_raw_employee, cut_raw_item, cut_raw_quantity, cut_raw_unit, cut_raw_available, cut_raw_available_after_cut, cut_raw_wastage, cut_raw_quantity_actual)
	VALUES 
	('$admin_id','$cut_raw_date','$cut_raw_employee','$cut_raw_item','$cut_raw_quantity','$cut_raw_unit','$cut_raw_available','$cut_raw_available_after_cut','$cut_raw_wastage','$cut_raw_quantity_actual')";
	$insert_res2=mysqli_query($con,$insert_sql2) or die(mysqli_error($con));
	}
	
	header('location:bill_cut_stock_list.php?status=success');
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
                                <h4 class="m-b-20 header-title">Cut From Stock</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Cutting Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="cut_raw_date">
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Select Employee</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" name="cut_raw_employee[]" multiple>
                                                        <?php
                                                        $sql="select * from tb_employee where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res=mysqli_query($con,$sql) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch=mysqli_fetch_array($res))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch['employee_id'];?>"><?php echo $fetch['employee_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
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
                                                    <select class="form-control select2" name="cut_raw_item[]" id="cut_raw_item">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql="select * from tb_item where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and item_for='Raw Material'";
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
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Available</label>
                                                    <input type="text" class="form-control" name="cut_raw_available[]" id="cut_raw_available" value="0" placeholder="Some text value..." readonly>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Available (After Cut)</label>
                                                    <input type="text" class="form-control" name="cut_raw_available_after_cut[]" id="cut_raw_available_after_cut" value="0" placeholder="Some text value..." readonly>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Wastage</label>
                                                    <input type="text" class="form-control" name="cut_raw_wastage[]" id="cut_raw_wastage" value="0" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label> Cut Quantity (Actual)</label>
                                                    <input type="text" class="form-control" name="cut_raw_quantity_actual[]" id="cut_raw_quantity_actual" value="0" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label> Cut Quantity</label>
                                                    <input type="text" class="form-control" name="cut_raw_quantity[]" id="cut_raw_quantity" value="0" placeholder="Some text value..." readonly>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Unit</label>
                                                    <select class="form-control select2" name="cut_raw_unit[]">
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
										<input type="submit" name="cutAdd" class="btn btn-custom btn-bordered" value="Save">&nbsp;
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
                                                    <select class="form-control select2" name="cut_raw_item[]" id="cut_raw_item">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql="select * from tb_item where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and item_for='Raw Material'";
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
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Available</label>
                                                    <input type="text" class="form-control" name="cut_raw_available[]" id="cut_raw_available" value="0" placeholder="Some text value..." readonly>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Available (After Cut)</label>
                                                    <input type="text" class="form-control" name="cut_raw_available_after_cut[]" id="cut_raw_available_after_cut" value="0" placeholder="Some text value..." readonly>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Wastage</label>
                                                    <input type="text" class="form-control" name="cut_raw_wastage[]" id="cut_raw_wastage" value="0" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label> Cut Quantity (Actual)</label>
                                                    <input type="text" class="form-control" name="cut_raw_quantity_actual[]" id="cut_raw_quantity_actual" value="0" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Quantity</label>
                                                    <input type="text" class="form-control" name="cut_raw_quantity[]" id="purchase_quantity" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Unit</label>
                                                    <select class="form-control select2" name="cut_raw_unit[]">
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