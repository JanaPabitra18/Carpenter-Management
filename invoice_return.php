<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['invoiceEdit']))
{
	//Update Sale Table
	for($i=0;$i<count($_POST['sale_id']);$i++)
  	{
		$sale_invoice_id=addslashes($_POST['invoice_id']);
		$sale_item_id=addslashes($_POST['sale_item_id'][$i]);
		$sale_item_hsn=addslashes($_POST['sale_item_hsn'][$i]);
		$sale_item_gst=addslashes($_POST['sale_item_gst'][$i]);
		$sale_quantity=addslashes($_POST['sale_quantity'][$i]);
		$sale_unit=addslashes($_POST['sale_unit'][$i]);
		$sale_price_unit=addslashes($_POST['sale_price_unit'][$i]);
	$sale_total=$_POST['sale_total_with_gst'][$i];
	$sale_total_without_gst=addslashes($_POST['sale_total'][$i]);
		$sale_discount=addslashes($_POST['sale_discount'][$i]);
		$update_sql2="UPDATE tb_sale SET 
		sale_quantity='$sale_quantity', 
		sale_discount='$sale_discount',
		sale_total='$sale_total',
		sale_total_without_gst='$sale_total_without_gst'
		WHERE sale_id='".$_POST['sale_id'][$i]."' and  IsDel='0'";
		$update_res2=mysqli_query($con,$update_sql2) or die(mysqli_error($con));

		if($_POST['sale_return_quantity'][$i]>0)
		{
			$sale_return_date=addslashes($_POST['sale_return_date']);
			$sale_return_quantity=addslashes($_POST['sale_return_quantity'][$i]);
			$insert_sql2="INSERT INTO tb_sale_return
			(sale_return_invoice_id, sale_return_item_id, sale_return_quantity, sale_return_unit,sale_return_date)
			VALUES 
			('$sale_invoice_id','$sale_item_id','$sale_return_quantity','$sale_unit','$sale_return_date')";
			$insert_res2=mysqli_query($con,$insert_sql2) or die(mysqli_error($con));
		}
	}
	header('location:invoice_list.php?status=successEdit');
	exit;
}
$sql="SELECT * FROM tb_invoice WHERE admin_id='".$_SESSION['admin_session_uid']."' and invoice_id='".$_REQUEST['id']."' and IsDel='0'";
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
                                <h4 class="m-b-20 header-title">Sales Return</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->

                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Select Customer</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" onChange="getCustomerDetails(this.value)" name="invoice_customer" disabled>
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
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Invoice Id</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="invoice_id" placeholder="Some text value..." value="<?php echo $fetch['invoice_id'];?>"  readonly>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Invoice Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose1" name="invoice_date" value="<?php echo $fetch['invoice_date'];?>" readonly>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Return Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="sale_return_date" value="<?=date('m/d/Y');?>">
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 2 End-->
                                </div>
                                <!-- end row -->
								<?php
								$gst=$fetch['invoice_gst'];
								?>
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
                                <input type="hidden" name="sale_item_id[]" value="<?php echo $fetch['sale_item_id']; ?>">
                                <input type="hidden" name="sale_unit[]" value="<?php echo $fetch['sale_unit']; ?>">
									<!--Coloumn 3 Start-->
                                    <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Item</label>
                                                    <select class="form-control select2" name="sale_item[]" disabled>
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
                                     <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Quantity</label>
                                                    <input type="text" class="form-control" name="sale_quantity[]" id="sale_quantity" placeholder="Some text value..." value="<?php echo $fetch['sale_quantity'];?>" readonly>
                                                    <input type="hidden" value="<?php echo $fetch['sale_quantity'];?>" id="sale_return_quantity">
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Return</label>
                                                    <input type="text" class="form-control" name="sale_return_quantity[]" id="sale_return" placeholder="Some text value..." value="0">
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>HSN</label>
                                                    <input type="text" class="form-control" name="sale_item_hsn[]" id="sale_item_hsn" placeholder="Some text value..." value="<?php echo $fetch['sale_item_hsn'];?>" readonly>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>GST(%)</label>
                                                    <input type="text" class="form-control" name="sale_item_gst[]" id="sale_item_gst" placeholder="Some text value..." value="<?php echo $gst;?>" readonly>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Unit</label>
                                                    <select class="form-control select2" name="sale_unit_i[]" disabled>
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
                                     <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Price/Unit</label>
                                                    <input type="text" class="form-control" name="sale_price_unit[]" id="sale_price_unit" placeholder="Some text value..." value="<?php echo $fetch['sale_price_unit'];?>" readonly>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Total</label>
                                                    <input type="text" class="form-control" name="sale_total[]" id="sale_total" placeholder="Some text value..." value="<?php echo $fetch['sale_total_without_gst'];?>" readonly>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Discount</label>
                                                    <input type="text" class="form-control" name="sale_discount[]" id="sale_return_discount" placeholder="Some text value..." value="<?php echo $fetch['sale_discount'];?>">
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Total With GST</label>
                                                    <input type="text" class="form-control" name="sale_total_with_gst[]" id="sale_total_with_gst" placeholder="Some text value..." value="<?php echo $fetch['sale_total'];?>" readonly>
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
		
        
        