<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['billEdit']))
{
	//Update Bill table
	$bill_id=addslashes($_POST['bill_id']);
	$bill_supplier=addslashes($_POST['bill_supplier']);
	$bill_date=addslashes($_POST['bill_date']);
	$bill_vehicle=addslashes($_POST['bill_vehicle']);
	$bill_gst=addslashes($_POST['bill_gst']);
	$bill_remarks=addslashes($_POST['bill_remarks']);
	$bill_carrying_cost=addslashes($_POST['bill_carrying_cost']);
	$bill_labour_cost=addslashes($_POST['bill_labour_cost']);
	$bill_other_cost=addslashes($_POST['bill_other_cost']);
	$status=$_POST['status'];
	
	$update_sql="UPDATE tb_bill SET
	bill_id='$bill_id', 
	bill_supplier='$bill_supplier', 
	bill_date='$bill_date', 
	bill_vehicle='$bill_vehicle', 
	bill_gst='$bill_gst',
	bill_remarks='$bill_remarks',
	bill_carrying_cost='$bill_carrying_cost',
	bill_labour_cost='$bill_labour_cost',
	bill_other_cost='$bill_other_cost',
	status='$status'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and bill_id='".$_REQUEST['id']."' and IsDel='0'";
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	
	//Update Purchase Table
	for($i=0;$i<count($_POST['purchase_item_id']);$i++)
  	{
	$purchase_bill_id=addslashes($_POST['bill_id']);
	$purchase_item_id=addslashes($_POST['purchase_item_id'][$i]);
	$purchase_quantity=addslashes($_POST['purchase_quantity'][$i]);
	$purchase_unit=addslashes($_POST['purchase_unit'][$i]);
	$purchase_price_unit=addslashes($_POST['purchase_price_unit'][$i]);
	$purchase_discount=addslashes($_POST['purchase_discount'][$i]);
	$purchase_total_actual=$_POST['purchase_total_actual'][$i];
	$purchase_total=$_POST['purchase_total_with_gst'][$i];
	$purchase_total_without_gst=addslashes($_POST['purchase_total'][$i]);
	$purchase_hsn=addslashes($_POST['purchase_hsn'][$i]);
	if($_POST['purchase_id'][$i]!="")
	{
	$update_sql2="UPDATE tb_purchase SET
	purchase_bill_id='$purchase_bill_id', 
	purchase_item_id='$purchase_item_id', 
	purchase_quantity='$purchase_quantity', 
	purchase_unit='$purchase_unit',
	purchase_price_unit='$purchase_price_unit',
	purchase_discount='$purchase_discount',
	purchase_total_actual='$purchase_total_actual',
	purchase_total='$purchase_total',
	purchase_total_without_gst='$purchase_total_without_gst',
	purchase_hsn='$purchase_hsn'
	WHERE purchase_id='".$_POST['purchase_id'][$i]."' and  IsDel='0'";
	$update_res2=mysqli_query($con,$update_sql2) or die(mysqli_error($con));
	}
	else
	{
	$insert_sql2="INSERT INTO tb_purchase
	(purchase_bill_id, purchase_item_id, purchase_quantity, purchase_unit, purchase_price_unit, purchase_discount, purchase_total)
	VALUES 
	('$purchase_bill_id','$purchase_item_id','$purchase_quantity','$purchase_unit','$purchase_price_unit','$purchase_discount','$purchase_total')";
	$insert_res2=mysqli_query($con,$insert_sql2) or die(mysqli_error($con));
	}
	}
	
	
	
	//Update Supplier Payment Table
	$supplier_id=addslashes($_POST['bill_supplier']);
	$supplier_payment_amount=addslashes($_POST['supplier_payment_amount']);
	$supplier_payment_date=addslashes($_POST['bill_date']);
	$supplier_payment_bill=addslashes($_POST['bill_id']);
	$status=$_POST['status'];
	
	$update_sql="UPDATE tb_supplier_payment SET
	supplier_id='$supplier_id', 
	supplier_payment_amount='$supplier_payment_amount', 
	supplier_payment_date='$supplier_payment_date', 
	supplier_payment_bill='$supplier_payment_bill',  
	status='$status'
	WHERE supplier_payment_bill='".$_REQUEST['id']."' and IsDel='0'";
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	
	
	header('location:bill_list.php?status=successEdit');
	exit;
}
$sql="SELECT * FROM tb_bill WHERE admin_id='".$_SESSION['admin_session_uid']."' and bill_id='".$_REQUEST['id']."' and IsDel='0'";
$res=mysqli_query($con,$sql) or die(mysqli_error($con));
$fetch=mysqli_fetch_array($res);


	//Calculate Due(+)/ Advance(-)
	$value_amount=0;
	$sql0="select * from tb_bill where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and bill_supplier=".$fetch['bill_supplier'];
    $result0 = mysqli_query($con,$sql0);
    while($row0 = mysqli_fetch_array($result0))
	{
		$sql01="select * from tb_purchase where IsDel='0' and purchase_bill_id='".$row0['bill_id']."'";
		$result01 = mysqli_query($con,$sql01);
		while($row01 = mysqli_fetch_array($result01))
		{
			$value_amount+=$row01['purchase_total'];
		}
	}
	
	$value_pay=0;
	$sql1="select * from tb_supplier_payment where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and supplier_id=".$fetch['bill_supplier'];
    $result1 = mysqli_query($con,$sql1);
    while($row1 = mysqli_fetch_array($result1))
	{
		$value_pay+=$row1['supplier_payment_amount'];
	}
        $supplier_due_advance = $value_amount-$value_pay;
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
                                <h4 class="m-b-20 header-title">Edit Bill</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Select Supplier</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" onChange="getSupplierDetails(this.value)" name="bill_supplier">
                                                        <option value="">Select</option>
                                                        
														<?php
                                                        $sql1="select * from tb_supplier where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['supplier_id'];?>" <?php if($fetch1['supplier_id']==$fetch['bill_supplier']) echo "selected";?>><?php echo $fetch1['supplier_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Supplier Contact</label>
                                                <div class="col-md-10">
                                                		<?php
														$sql2="select * from tb_supplier where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and supplier_id='".$fetch['bill_supplier']."'";
														$res2=mysqli_query($con,$sql2) or die(mysqli_error($con));
														$fetch2=mysqli_fetch_array($res2)
														?>
                                                    <input type="text" class="form-control" name="supplier_contact" id="supplier_contact" value="<?php echo $fetch2['supplier_contact'];?>" placeholder="Some text value..." disabled>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Due(+)/ Advance(-)</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="due_advance" id="due_advance" placeholder="Some text value..." value="<?php echo $supplier_due_advance;?>" disabled>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Bill GST(%)</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="bill_gst" id="bill_gst" placeholder="Some text value..." value="<?php echo $fetch['bill_gst'];?>">
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Bill Id</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="bill_id" placeholder="Some text value..." value="<?php echo $fetch['bill_id'];?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Bill Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="bill_date" value="<?php echo $fetch['bill_date'];?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Vehicle Number</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="bill_vehicle" value="<?php echo $fetch['bill_vehicle'];?>" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Carrying Cost</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="bill_carrying_cost" value="<?php echo $fetch['bill_carrying_cost'];?>" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Labour Cost</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="bill_labour_cost" value="<?php echo $fetch['bill_labour_cost'];?>" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Other Cost</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="bill_other_cost" value="<?php echo $fetch['bill_other_cost'];?>" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                            <?php
														$sql3="select * from tb_supplier_payment where supplier_payment_bill='".$_REQUEST['id']."' and IsDel='0' and supplier_id='".$fetch['bill_supplier']."'";
														$res3=mysqli_query($con,$sql3) or die(mysqli_error($con));
														$fetch3=mysqli_fetch_array($res3)
														?>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Paid Now</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="supplier_payment_amount" value="<?php echo $fetch3['supplier_payment_amount'];?>" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 2 End-->
                                </div>
                                <!-- end row -->
                                <div class="row">
									<!--Coloumn 1 Start-->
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
                                 </div>
                                  <div class="row">
                                     <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Remarks</label>
                                                    <textarea name="bill_remarks" class="form-control"><?php echo $fetch['bill_remarks'];?></textarea>
                                                </div>
                                            </div>
                                     </div>
								</div>
                                 <br>
								<?php
								$sql="select * from tb_purchase where purchase_bill_id='".$fetch['bill_id']."' and IsDel='0'";
								$res=mysqli_query($con,$sql) or die(mysqli_error($con));
								$i=0;
								while($fetch=mysqli_fetch_array($res))
								{				
								$LISTINGID=$fetch['purchase_id'];						
								?>
                                
								<div class="row field_wrapper rate_cal">
                                <input type="hidden" name="purchase_id[]" value="<?php echo $fetch['purchase_id']; ?>">
									<!--Coloumn 3 Start-->
                                    <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Item</label>
                                                    <select class="form-control select2" name="purchase_item_id[]">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql1="select * from tb_item where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and item_for='Raw Material'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['item_id'];?>" <?php if($fetch1['item_id']==$fetch['purchase_item_id']) echo "selected";?>><?php echo $fetch1['item_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Quantity</label>
                                                    <input type="text" class="form-control" name="purchase_quantity[]" id="purchase_quantity" placeholder="Some text value..." value="<?php echo $fetch['purchase_quantity'];?>" required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Unit</label>
                                                    <select class="form-control select2" name="purchase_unit[]">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql1="select * from tb_unit where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['unit_id'];?>" <?php if($fetch1['unit_id']==$fetch['purchase_unit']) echo "selected";?>><?php echo $fetch1['unit_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Price/Unit</label>
                                                    <input type="text" class="form-control" name="purchase_price_unit[]" id="purchase_price_unit" placeholder="Some text value..." value="<?php echo $fetch['purchase_price_unit'];?>" required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Discount</label>
                                                    <input type="text" class="form-control" name="purchase_discount[]" id="purchase_discount" placeholder="Some text value..." value="<?php echo $fetch['purchase_discount'];?>">
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Total Price</label>
                                                    <input type="text" class="form-control" name="purchase_total[]" id="purchase_total" placeholder="Some text value..." value="<?php echo $fetch['purchase_total_without_gst'];?>" required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>TotalWithGst(Actual Value)</label>
                                                    <input type="text" class="form-control" name="purchase_total_actual[]" id="purchase_total_actual" value="<?php echo $fetch['purchase_total_actual'];?>" placeholder="Some text value...">
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>TotalWithGst</label>
                                                    <input type="text" class="form-control" name="purchase_total_with_gst[]" id="purchase_total_with_gst" value="<?php echo $fetch['purchase_total'];?>" placeholder="Some text value...">
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>HSN</label>
                                                    <input type="text" class="form-control" name="purchase_hsn[]" id="purchase_hsn" placeholder="Some text value..." value="<?php echo $fetch['purchase_hsn'];?>" >
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Delete</label>
<!--delete-->		
<a href="javascript:void(0)" onClick="delete_now_2(this.id,this.getAttribute('tablename'),this.getAttribute('autofield'))" id="<?php echo $LISTINGID; ?>" tablename="tb_purchase" autofield="purchase_id" title="Delete"><i class="fa fa-trash" style="font-size:40px; color:#E00C0F"></i></a>	
                                                </div>
                                            </div>
                                     </div>
								</div>
                                
                                <?php
								}
								?>
                                <!--Add Here-->
			 					<span class="add_here"></span>
								<!-- end row -->
								<div class="row">
									<center>
                                    
                                        <input type="button" name="" class="btn btn-custom btn-bordered add_button" value="+ Add New Item">
										<input type="submit" name="billEdit" class="btn btn-custom btn-bordered" value="Update">&nbsp;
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
                                <input type="hidden" name="purchase_id[]" value="">
									<!--Coloumn 3 Start-->
                                    <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Item</label>
                                                    <select class="form-control select2" name="purchase_item_id[]">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql1="select * from tb_item where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and item_for='Raw Material'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['item_id'];?>"><?php echo $fetch1['item_name'];?></option>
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
                                                <label>Select Unit</label>
                                                    <select class="form-control select2" name="purchase_unit[]">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql1="select * from tb_unit where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['unit_id'];?>"><?php echo $fetch1['unit_name'];?></option>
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