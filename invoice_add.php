<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['invoiceAdd']))
{
	//Add to Invoice Table
	$admin_id=$_SESSION['admin_session_uid'];
	$invoice_id=addslashes($_POST['invoice_id']);
	$invoice_customer=addslashes($_POST['invoice_customer']);
	$invoice_date=addslashes($_POST['invoice_date']);
	$invoice_gst=addslashes($_POST['invoice_gst']);
	$invoice_vehicle_number=addslashes($_POST['invoice_vehicle_number']);
	$invoice_remarks=addslashes($_POST['invoice_remarks']);
	
	$insert_sql="INSERT INTO tb_invoice
	(admin_id, invoice_id, invoice_customer, invoice_date, invoice_gst, invoice_vehicle_number, invoice_remarks)
	VALUES 
	('$admin_id','$invoice_id','$invoice_customer','$invoice_date','$invoice_gst','$invoice_vehicle_number','$invoice_remarks')";
	$insert_res=mysqli_query($con,$insert_sql) or die(mysqli_error($con));
	
	//Add To Sale Table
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
	
	$insert_sql2="INSERT INTO tb_sale
	(sale_invoice_id, sale_item_id, sale_item_hsn, sale_quantity, sale_unit, sale_price_unit, sale_discount, sale_total, sale_total_without_gst)
	VALUES 
	('$sale_invoice_id','$sale_item_id','$sale_item_hsn','$sale_quantity','$sale_unit','$sale_price_unit','$sale_discount','$sale_total','$sale_total_without_gst')";
	$insert_res2=mysqli_query($con,$insert_sql2) or die(mysqli_error($con));
	}
	
	
	//Add To Customer Payment Table
	$admin_id=$_SESSION['admin_session_uid'];
	$customer_id=addslashes($_POST['invoice_customer']);
	$customer_payment_amount=addslashes($_POST['customer_payment_amount']);
	$customer_payment_date=addslashes($_POST['invoice_date']);
	$customer_payment_invoice=addslashes($_POST['invoice_id']);
	$customer_payment_partner=$_POST['customer_payment_partner'];
	$IsInvoice=1;
	
	$insert_sql="INSERT INTO tb_customer_payment
	(admin_id, customer_id, customer_payment_amount, customer_payment_partner, customer_payment_date, customer_payment_invoice, IsInvoice)
	VALUES 
	('$admin_id','$customer_id','$customer_payment_amount','$customer_payment_partner','$customer_payment_date','$customer_payment_invoice','$IsInvoice')";
	$insert_res=mysqli_query($con,$insert_sql) or die(mysqli_error($con));
	
	header('location:invoice_view.php?pdf=download&id='.$customer_payment_invoice);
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
                                <h4 class="m-b-20 header-title">Make A New Invoice</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Select Customer</label>
                                                <div class="col-md-7">
                                                    <select class="form-control select2" onChange="getCustomerDetails(this.value)" id="invoice_customer" name="invoice_customer" required;>
                                                        <option value="">Select</option>
                                                        
														<?php
                                                        $sql="select * from tb_customer where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res=mysqli_query($con,$sql) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch=mysqli_fetch_array($res))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch['customer_id'];?>"><?php echo $fetch['customer_name'];?></option>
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
                                                        $sql="select * from tb_admin where IsDel='0'";
                                                        $res=mysqli_query($con,$sql) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch=mysqli_fetch_array($res))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch['admin_id'];?>" ><?php echo $fetch['admin_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Customer Contact</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="customer_contact" id="customer_contact" placeholder="Some text value..." disabled>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">GST(%)</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" id="invoice_gst" name="invoice_gst"  placeholder="Some text value..."  required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Due(+)/ Advance(-)</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="due_advance" id="due_advance" placeholder="Some text value..." disabled>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Invoice Id</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="invoice_id" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Invoice Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="invoice_date">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Vehicle Number</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="invoice_vehicle_number" value="0" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Paid Now</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="customer_payment_amount" value="0" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 2 End-->
                                </div>
                                <!-- end row -->
                                <div class="row">
                                     <div class="col-md-22">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Remarks</label>
                                                    <textarea name="invoice_remarks" class="form-control"></textarea>
                                                </div>
                                            </div>
                                     </div>
								</div>
                                <!-- end row -->
								<div class="row field_wrapper rate_cal">
									<!--Coloumn 3 Start-->
                                    <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Select Item</label>
                                                    <select class="form-control select2" name="sale_item_id[]">
                                                        <option value="" required>Select</option>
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
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Quantity</label>
                                                    <input type="text" class="form-control" name="sale_quantity[]" id="sale_quantity" placeholder="Some text value..." required>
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
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Price/Unit</label>
                                                    <input type="text" class="form-control" name="sale_price_unit[]" id="sale_price_unit" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Discount</label>
                                                    <input type="text" class="form-control" name="sale_discount[]" id="sale_discount" placeholder="Some text value..." value="0" required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Total</label>
                                                    <input type="text" class="form-control" name="sale_total[]" id="sale_total" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>HSN</label>
                                                    <input type="text" class="form-control" name="sale_item_hsn[]" id="sale_item_hsn" placeholder="Some text value..." required>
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
								</div>
                                <!--Add Here-->
			 					<span class="add_here"></span>
								<!-- end row -->
								<div class="row">
									<center>
                                    
                                        <input type="button" name="" class="btn btn-custom btn-bordered add_button" value="+ Add New Item">
										<input type="submit" name="invoiceAdd" class="btn btn-custom btn-bordered" value="Save">&nbsp;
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
                                    <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Select Item</label>
                                                    <select class="form-control select2" name="sale_item_id[]">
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
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Quantity</label>
                                                    <input type="text" class="form-control" name="sale_quantity[]" id="sale_quantity" placeholder="Some text value..." required>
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
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Price/Unit</label>
                                                    <input type="text" class="form-control" name="sale_price_unit[]" id="sale_price_unit" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Discount</label>
                                                    <input type="text" class="form-control" name="sale_discount[]" id="sale_discount" placeholder="Some text value..." value="0" required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Total</label>
                                                    <input type="text" class="form-control" name="sale_total[]" id="sale_total" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>HSN</label>
                                                    <input type="text" class="form-control" name="sale_item_hsn[]" id="sale_item_hsn" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Total With GST</label>
                                                    <input type="text" class="form-control" name="sale_total_with_gst[]" id="sale_total_with_gst" placeholder="Some text value...">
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
                                                                <label for="field-4" class="control-label">GST No</label>
                                                                <input type="text" class="form-control" id="customer_gst" name="customer_gst">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="field-5" class="control-label">PAN No</label>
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