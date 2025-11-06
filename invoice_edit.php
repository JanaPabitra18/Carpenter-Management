<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['invoiceEdit']))
{
	//Update Invoice table
	$invoice_id=addslashes($_POST['invoice_id']);
	$invoice_customer=addslashes($_POST['invoice_customer']);
	$invoice_date=addslashes($_POST['invoice_date']);
	$invoice_gst=addslashes($_POST['invoice_gst']);
	$invoice_vehicle_number=addslashes($_POST['invoice_vehicle_number']);
	$invoice_remarks=addslashes($_POST['invoice_remarks']);
	$status=$_POST['status'];
	
	$update_sql="UPDATE tb_invoice SET
	invoice_id='$invoice_id', 
	invoice_customer='$invoice_customer', 
	invoice_date='$invoice_date',  
	invoice_gst='$invoice_gst', 
	invoice_vehicle_number='$invoice_vehicle_number', 
	invoice_remarks='$invoice_remarks',
	status='$status'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and invoice_id='".$_REQUEST['id']."' and IsDel='0'";
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	
	//Update Sale Table
	for($i=0;$i<count($_POST['sale_item_id']);$i++)
  	{
	$sale_invoice_id=addslashes($_POST['invoice_id']);
	$sale_item_id=addslashes($_POST['sale_item_id'][$i]);
	$sale_item_hsn=addslashes($_POST['sale_item_hsn'][$i]);
	$sale_quantity=addslashes($_POST['sale_quantity'][$i]);
	$sale_unit=addslashes($_POST['sale_unit'][$i]);
	$sale_price_unit=addslashes($_POST['sale_price_unit'][$i]);
	$sale_discount=addslashes($_POST['sale_discount'][$i]);
	$sale_total=$_POST['sale_total_with_gst'][$i];
	$sale_total_without_gst=addslashes($_POST['sale_total'][$i]);
	if($_POST['sale_id'][$i]!="")
	{
	$update_sql2="UPDATE tb_sale SET
	sale_invoice_id='$sale_invoice_id', 
	sale_item_id='$sale_item_id', 
	sale_item_hsn='$sale_item_hsn', 
	sale_quantity='$sale_quantity', 
	sale_unit='$sale_unit',
	sale_price_unit='$sale_price_unit',
	sale_discount='$sale_discount',
	sale_total='$sale_total',
	sale_total_without_gst='$sale_total_without_gst'
	WHERE sale_id='".$_POST['sale_id'][$i]."' and  IsDel='0'";
	$update_res2=mysqli_query($con,$update_sql2) or die(mysqli_error($con));
	}
	else
	{
	$insert_sql2="INSERT INTO tb_sale
	(sale_invoice_id, sale_item_id, sale_item_hsn, sale_quantity, sale_unit, sale_price_unit, sale_discount, sale_total,sale_total_without_gst)
	VALUES 
	('$sale_invoice_id','$sale_item_id','$sale_item_hsn','$sale_quantity','$sale_unit','$sale_price_unit','$sale_discount','$sale_total','$sale_total_without_gst')";
	$insert_res2=mysqli_query($con,$insert_sql2) or die(mysqli_error($con));
	}
	}
	
	
	
	//Update Customer Payment Table
	$customer_id=addslashes($_POST['invoice_customer']);
	$customer_payment_amount=addslashes($_POST['customer_payment_amount']);
	$customer_payment_date=addslashes($_POST['invoice_date']);
	$customer_payment_invoice=addslashes($_POST['invoice_id']);
	$customer_payment_partner=$_POST['customer_payment_partner'];
	$status=$_POST['status'];
	
	$update_sql="UPDATE tb_customer_payment SET
	customer_id='$customer_id', 
	customer_payment_partner='$customer_payment_partner', 
	customer_payment_amount='$customer_payment_amount', 
	customer_payment_date='$customer_payment_date', 
	customer_payment_invoice='$customer_payment_invoice',  
	status='$status'
	WHERE customer_payment_invoice='".$_REQUEST['id']."' and IsDel='0'";
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	
	
	header('location:invoice_list.php?status=successEdit');
	exit;
}
$sql="SELECT * FROM tb_invoice WHERE admin_id='".$_SESSION['admin_session_uid']."' and invoice_id='".$_REQUEST['id']."' and IsDel='0'";
$res=mysqli_query($con,$sql) or die(mysqli_error($con));
$fetch=mysqli_fetch_array($res);


//Customer Due or Advance Calculation
	$value_amount=0;
	$sql0="select * from tb_invoice where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and invoice_customer=".$fetch['invoice_customer'];
    $result0 = mysqli_query($con,$sql0);
    while($row0 = mysqli_fetch_array($result0))
	{
		$sql01="select * from tb_sale where IsDel='0' and sale_invoice_id='".$row0['invoice_id']."'";
		$result01 = mysqli_query($con,$sql01);
		while($row01 = mysqli_fetch_array($result01))
		{
			$value_amount+=$row01['sale_total'];
		}
	}
	
	$value_pay=0;
	$sql1="select * from tb_customer_payment where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and customer_id=".$fetch['invoice_customer'];
    $result1 = mysqli_query($con,$sql1);
    while($row1 = mysqli_fetch_array($result1))
	{
		$value_pay+=$row1['customer_payment_amount'];
	}
        $customer_due_advance = $value_amount-$value_pay;
?>



                                            <?php
														$sql3="select * from tb_customer_payment where customer_payment_invoice='".$_REQUEST['id']."' and IsDel='0' and customer_id='".$fetch['invoice_customer']."'";
														$res3=mysqli_query($con,$sql3) or die(mysqli_error($con));
														$fetch3=mysqli_fetch_array($res3)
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
                                <h4 class="m-b-20 header-title">Edit Invoice</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->

                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Select Customer</label>
                                                <div class="col-md-7">
                                                    <select class="form-control select2" onChange="getCustomerDetails(this.value)" id="invoice_customer" name="invoice_customer">
                                                        <option value="">Select</option>
                                                        
														<?php
                                                        $sql1="select * from tb_customer where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['customer_id'];?>" <?php if($fetch1['customer_id']==$fetch['invoice_customer']) echo "selected";?>><?php echo $fetch1['customer_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
												<!--PopupModal For Instant Add New Start-->
												<div class="col-md-2">
													<button class="btn btn-primary waves-effect waves-light" data-toggle="modal" data-target="#con-close-modal_cus">Add New</button>
												</div>
												<!--PopupModal For Instant Add New End-->
                                            </div>
										
											<div class="form-group">
                                                <label class="col-md-2 control-label">Select Partner</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" name="customer_payment_partner">
                                                        <option value="">Select</option>
                                                        
														<?php
                                                        $sql1="select * from tb_admin where IsDel='0'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['admin_id'];?>" <?php if($fetch1['admin_id']==$fetch3['customer_payment_partner']) echo "selected";?> ><?php echo $fetch1['admin_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Customer Contact</label>
                                                <div class="col-md-10">
                                                		<?php
														$sql2="select * from tb_customer where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and customer_id='".$fetch['invoice_customer']."'";
														$res2=mysqli_query($con,$sql2) or die(mysqli_error($con));
														$fetch2=mysqli_fetch_array($res2)
														?>
                                                    <input type="text" class="form-control" name="customer_contact" id="customer_contact" value="<?php echo $fetch2['customer_contact'];?>" placeholder="Some text value..." disabled>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">GST(%)</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" id="invoice_gst" name="invoice_gst" value="<?php echo $fetch['invoice_gst'];?>"  placeholder="Some text value..." >
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Due(+)/ Advance(-)</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="due_advance" id="due_advance" placeholder="Some text value..." value="<?php echo $customer_due_advance;?>" disabled>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Invoice Id</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="invoice_id" placeholder="Some text value..." value="<?php echo $fetch['invoice_id'];?>" >
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Invoice Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="invoice_date" value="<?php echo $fetch['invoice_date'];?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Vehicle Number</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="invoice_vehicle_number" value="<?php echo $fetch['invoice_vehicle_number'];?>" placeholder="Some text value..." >
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Paid Now</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="customer_payment_amount" value="<?php echo $fetch3['customer_payment_amount'];?>" placeholder="Some text value..." >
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
                                     <div class="col-md-22">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Remarks</label>
                                                    <textarea name="invoice_remarks" class="form-control"><?php echo $fetch['invoice_remarks'];?></textarea>
                                                </div>
                                            </div>
                                     </div>
								</div>
                                <!-- end row -->
                                 <br>
								<?php
								$sql="select * from tb_sale where sale_invoice_id='".$fetch['invoice_id']."' and IsDel='0'";
								$res=mysqli_query($con,$sql) or die(mysqli_error($con));
								$i=0;
								while($fetch=mysqli_fetch_array($res))
								{				
								$LISTINGID=$fetch['sale_id'];						
								?>
                                
								<div class="row field_wrapper rate_cal">
                                <input type="hidden" name="sale_id[]" value="<?php echo $fetch['sale_id']; ?>">
									<!--Coloumn 3 Start-->
                                    <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Select Item</label>
                                                    <select class="form-control select2" name="sale_item_id[]">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql1="select * from tb_item where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and item_for='Final Product'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['item_id'];?>" <?php if($fetch1['item_id']==$fetch['sale_item_id']) echo "selected";?>><?php echo $fetch1['item_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Quantity</label>
                                                    <input type="text" class="form-control" name="sale_quantity[]" id="sale_quantity" placeholder="Some text value..." value="<?php echo $fetch['sale_quantity'];?>" >
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Unit</label>
                                                    <select class="form-control select2" name="sale_unit[]">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql1="select * from tb_unit where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['unit_id'];?>" <?php if($fetch1['unit_id']==$fetch['sale_unit']) echo "selected";?>><?php echo $fetch1['unit_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Price/Unit</label>
                                                    <input type="text" class="form-control" name="sale_price_unit[]" id="sale_price_unit" placeholder="Some text value..." value="<?php echo $fetch['sale_price_unit'];?>" >
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Discount</label>
                                                    <input type="text" class="form-control" name="sale_discount[]" id="sale_discount" placeholder="Some text value..." value="<?php echo $fetch['sale_discount'];?>" >
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Total</label>
                                                    <input type="text" class="form-control" name="sale_total[]" id="sale_total" placeholder="Some text value..." value="<?php echo $fetch['sale_total_without_gst'];?>" >
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>HSN</label>
                                                    <input type="text" class="form-control" name="sale_item_hsn[]" id="sale_item_hsn" placeholder="Some text value..." value="<?php echo $fetch['sale_item_hsn'];?>" >
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Total With GST</label>
                                                    <input type="text" class="form-control" name="sale_total_with_gst[]" id="sale_total_with_gst" placeholder="Some text value..."  value="<?php echo $fetch['sale_total'];?>" >
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Delete</label>
<!--delete-->		
<a href="javascript:void(0)" onClick="delete_now_2(this.id,this.getAttribute('tablename'),this.getAttribute('autofield'))" id="<?php echo $LISTINGID; ?>" tablename="tb_sale" autofield="sale_id" title="Delete"><i class="fa fa-trash" style="font-size:40px; color:#E00C0F"></i></a>	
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
										<input type="submit" name="invoiceEdit" class="btn btn-custom btn-bordered" value="Update">&nbsp;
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
                                <input type="hidden" name="sale_id[]" value="">
									<!--Coloumn 3 Start-->
                                    <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Select Item</label>
                                                    <select class="form-control select2" name="sale_item_id[]">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql1="select * from tb_item where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and item_for='Final Product'";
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
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Quantity</label>
                                                    <input type="text" class="form-control" name="sale_quantity[]" id="sale_quantity" placeholder="Some text value..." >
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Unit</label>
                                                    <select class="form-control select2" name="sale_unit[]">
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
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Price/Unit</label>
                                                    <input type="text" class="form-control" name="sale_price_unit[]" id="sale_price_unit" placeholder="Some text value..." >
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Discount</label>
                                                    <input type="text" class="form-control" name="sale_discount[]" id="sale_discount" placeholder="Some text value..." value="0" >
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Total</label>
                                                    <input type="text" class="form-control" name="sale_total[]" id="sale_total" placeholder="Some text value..." >
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>HSN</label>
                                                    <input type="text" class="form-control" name="sale_item_hsn[]" id="sale_item_hsn" placeholder="Some text value..." >
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Total With GST</label>
                                                    <input type="text" class="form-control" name="sale_total_with_gst[]" id="sale_total_with_gst" placeholder="Some text value..." >
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Remove</label>
                                                    <input type="button" name="" class="btn btn-danger btn-bordered remove_button" value="X">
                                                </div>
                                            </div>
                                     </div>
								</div>
                             </div>
							 
							 
<!--====================================================Extra Module Start====================================================================-->
	                                <div id="con-close-modal_cus" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                                                    <h4 class="modal-title">Add New Customer</h4>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="field-4" class="control-label">Name</label>
                                                                <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="eg.John Doe">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="field-5" class="control-label">Contact No</label>
                                                                <input type="text" class="form-control" id="customer_contact_add" name="customer_contact" placeholder="+91 9998887770">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="field-6" class="control-label">Email</label>
                                                                <input type="text" class="form-control" id="customer_email" name="customer_email" placeholder="example@example.com">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="customer_gst" class="control-label">GST No</label>
                                                                <input type="text" class="form-control" id="customer_gst" name="customer_gst">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="customer_pan" class="control-label">PAN No</label>
                                                                <input type="text" class="form-control" id="customer_pan" name="customer_pan">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-22">
                                                            <div class="form-group">
                                                                <label for="field-3" class="control-label">Address</label>
                                                                <input type="text" class="form-control" id="customer_address" name="customer_address" placeholder="Address">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-22">
                                                            <div class="form-group no-margin">
                                                                <label for="field-7" class="control-label">Details</label>
                                                                <textarea class="form-control autogrow" id="customer_details" name="customer_details" placeholder="Write something about yourself" style="overflow: hidden; word-wrap: break-word; resize: horizontal; height: 104px;"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-default waves-effect" data-dismiss="modal" id="myCheck">Close</button>
                                                    <button type="button" class="btn btn-info waves-effect waves-light" onclick="addCustomer()">Save</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- /.modal -->
<!--====================================================Extra Module End====================================================================-->