<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['billAdd']))
{
	//Add to Bill Table
	$admin_id=$_SESSION['admin_session_uid'];
	$bill_id=addslashes($_POST['bill_id']);
	$bill_supplier=addslashes($_POST['bill_supplier']);
	$bill_date=addslashes($_POST['bill_date']);
	$bill_vehicle=addslashes($_POST['bill_vehicle']);
	$bill_gst=addslashes($_POST['bill_gst']);
	$bill_remarks=addslashes($_POST['bill_remarks']);
	$bill_carrying_cost=addslashes($_POST['bill_carrying_cost']);
	$bill_labour_cost=addslashes($_POST['bill_labour_cost']);
	$bill_other_cost=addslashes($_POST['bill_other_cost']);
	
	$insert_sql="INSERT INTO tb_bill
	(admin_id, bill_id, bill_supplier, bill_date, bill_vehicle, bill_gst,bill_remarks,bill_carrying_cost,bill_labour_cost,bill_other_cost)
	VALUES 
	('$admin_id','$bill_id','$bill_supplier','$bill_date','$bill_vehicle','$bill_gst','$bill_remarks','$bill_carrying_cost','$bill_labour_cost','$bill_other_cost')";
	$insert_res=mysqli_query($con,$insert_sql) or die(mysqli_error($con));
	
	//Add To Purchase Table
	for($i=0;$i<count($_POST['purchase_item_id']);$i++)
  	{
	$purchase_bill_id=addslashes($_POST['bill_id']);
	$purchase_item_id=addslashes($_POST['purchase_item_id'][$i]);
	$purchase_quantity=addslashes($_POST['purchase_quantity'][$i]);
	$purchase_unit=addslashes($_POST['purchase_unit'][$i]);
	$purchase_price_unit=addslashes($_POST['purchase_price_unit'][$i]);
	$purchase_discount=addslashes($_POST['purchase_discount'][$i]);
	$purchase_total=$_POST['purchase_total_with_gst'][$i];
	$purchase_total_actual=addslashes($_POST['purchase_total_actual'][$i]);
	$purchase_total_without_gst=addslashes($_POST['purchase_total'][$i]);
	$purchase_hsn=addslashes($_POST['purchase_hsn'][$i]);
	
	$insert_sql2="INSERT INTO tb_purchase
	(purchase_bill_id, purchase_item_id, purchase_quantity, purchase_unit, purchase_price_unit, purchase_discount, purchase_total_actual, purchase_total, purchase_total_without_gst, purchase_hsn)
	VALUES 
	('$purchase_bill_id','$purchase_item_id','$purchase_quantity','$purchase_unit','$purchase_price_unit','$purchase_discount','$purchase_total_actual','$purchase_total','$purchase_total_without_gst','$purchase_hsn')";
	$insert_res2=mysqli_query($con,$insert_sql2) or die(mysqli_error($con));
	}
	
	
	//Add To Supplier Payment Table
	$admin_id=$_SESSION['admin_session_uid'];
	$supplier_id=addslashes($_POST['bill_supplier']);
	$supplier_payment_amount=addslashes($_POST['supplier_payment_amount']);
	$supplier_payment_date=addslashes($_POST['bill_date']);
	$supplier_payment_bill=addslashes($_POST['bill_id']);
	
	$IsBill=1;
	
	$insert_sql="INSERT INTO tb_supplier_payment
	(admin_id, supplier_id, supplier_payment_amount, supplier_payment_date, supplier_payment_bill, IsBill)
	VALUES 
	('$admin_id','$supplier_id','$supplier_payment_amount','$supplier_payment_date','$supplier_payment_bill','$IsBill')";
	$insert_res=mysqli_query($con,$insert_sql) or die(mysqli_error($con));
	
	header('location:bill_list.php?status=success');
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
                                <h4 class="m-b-20 header-title">Make A New Bill</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Select Supplier</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" onChange="getSupplierDetails(this.value)" name="bill_supplier" required>
                                                        <option value="">Select</option>
                                                        
														<?php
                                                        $sql="select * from tb_supplier where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res=mysqli_query($con,$sql) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch=mysqli_fetch_array($res))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch['supplier_id'];?>"><?php echo $fetch['supplier_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Supplier Contact</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="supplier_contact" id="supplier_contact" placeholder="Some text value..." disabled>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Due(+)/ Advance(-)</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="due_advance" id="due_advance" placeholder="Some text value..." disabled>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Bill GST(%)</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="bill_gst" id="bill_gst" placeholder="Some text value...">
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Bill Id</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="bill_id" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Bill Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="bill_date">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Vehicle Number</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="bill_vehicle" value="0" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Carrying Cost</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="bill_carrying_cost" value="0" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Labour Cost</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="bill_labour_cost" value="0" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Other Cost</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="bill_other_cost" value="0" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Paid Now</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="supplier_payment_amount" value="0" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 2 End-->
                                </div>
                                  <div class="row">
                                     <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Remarks</label>
                                                    <textarea name="bill_remarks" class="form-control"></textarea>
                                                </div>
                                            </div>
                                     </div>
								</div>
                                <!-- end row -->
								<div class="row field_wrapper rate_cal">
									<!--Coloumn 3 Start-->
                                    <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Item</label>
                                                    <select class="form-control select2" name="purchase_item_id[]">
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
                                                <label>Quantity</label>
                                                    <input type="text" class="form-control" name="purchase_quantity[]" id="purchase_quantity" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>SelectUnit</label>
                                                    <select class="form-control select2" name="purchase_unit[]">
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
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Price/Unit</label>
                                                    <input type="text" class="form-control" name="purchase_price_unit[]" id="purchase_price_unit" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Discount</label>
                                                    <input type="text" class="form-control" name="purchase_discount[]" id="purchase_discount" placeholder="Some text value..." value="0" required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Total Price</label>
                                                    <input type="text" class="form-control" name="purchase_total[]" id="purchase_total" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>TotalWithGst(Actual Value)</label>
                                                    <input type="text" class="form-control" name="purchase_total_actual[]" id="purchase_total_actual" placeholder="Some text value...">
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>TotalWithGst</label>
                                                    <input type="text" class="form-control" name="purchase_total_with_gst[]" id="purchase_total_with_gst" placeholder="Some text value...">
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>HSN</label>
                                                    <input type="text" class="form-control" name="purchase_hsn[]" id="purchase_hsn" placeholder="Some text value..." >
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
                                                    <select class="form-control select2" name="purchase_item_id[]">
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
                                                <label>Quantity</label>
                                                    <input type="text" class="form-control" name="purchase_quantity[]" id="purchase_quantity" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>SelectUnit</label>
                                                    <select class="form-control select2" name="purchase_unit[]">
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
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Price/Unit</label>
                                                    <input type="text" class="form-control" name="purchase_price_unit[]" id="purchase_price_unit" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Discount</label>
                                                    <input type="text" class="form-control" name="purchase_discount[]" id="purchase_discount" placeholder="Some text value..." value="0" >
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Total Price</label>
                                                    <input type="text" class="form-control" name="purchase_total[]" id="purchase_total" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>TotalWithGst(Actual Value)</label>
                                                    <input type="text" class="form-control" name="purchase_total_actual[]" id="purchase_total_actual" placeholder="Some text value...">
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>TotalWithGst</label>
                                                    <input type="text" class="form-control" name="purchase_total_with_gst[]" id="purchase_total_with_gst" placeholder="Some text value...">
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>HSN</label>
                                                    <input type="text" class="form-control" name="purchase_hsn[]" id="purchase_hsn" placeholder="Some text value..." >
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