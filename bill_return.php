<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['billEdit']))
{
	
	//Update Purchase Table
	for($i=0;$i<count($_POST['purchase_item_id']);$i++)
  	{
	$purchase_bill_id=addslashes($_POST['bill_id']);
	$purchase_item_id=addslashes($_POST['purchase_item_id'][$i]);
	$purchase_quantity=addslashes($_POST['purchase_quantity'][$i]);
	$purchase_unit=addslashes($_POST['purchase_unit'][$i]);
	$purchase_price_unit=addslashes($_POST['purchase_price_unit'][$i]);
	$purchase_discount=addslashes($_POST['purchase_discount'][$i]);
	$purchase_total=$_POST['purchase_total_with_gst'][$i];
	$purchase_total_without_gst=addslashes($_POST['purchase_total'][$i]);
		
	$update_sql2="UPDATE tb_purchase SET
	purchase_quantity='$purchase_quantity', 
	purchase_total='$purchase_total',
	purchase_total_without_gst='$purchase_total_without_gst'
	WHERE purchase_id='".$_POST['purchase_id'][$i]."' and  IsDel='0'";
	$update_res2=mysqli_query($con,$update_sql2) or die(mysqli_error($con));
	
	$purchase_return_quantity=addslashes($_POST['purchase_return_quantity'][$i]);
	$purchase_return_date=addslashes($_POST['purchase_return_date']);
	if($purchase_return_quantity>0){
	$insert_sql2="INSERT INTO tb_purchase_return
	(purchase_return_bill_id, purchase_return_item_id, purchase_return_quantity, purchase_return_unit, purchase_return_date)
	VALUES 
	('$purchase_bill_id','$purchase_item_id','$purchase_return_quantity','$purchase_unit','$purchase_return_date')";
	$insert_res2=mysqli_query($con,$insert_sql2) or die(mysqli_error($con));}
	}
		
	header('location:bill_list.php?status=successEdit');
	exit;
}
$sql="SELECT * FROM tb_bill WHERE admin_id='".$_SESSION['admin_session_uid']."' and bill_id='".$_REQUEST['id']."' and IsDel='0'";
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
                                <h4 class="m-b-20 header-title">Purchase Return</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Select Supplier</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" onChange="getSupplierDetails(this.value)" name="bill_supplier" disabled>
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
                                                <label class="col-md-2 control-label">Bill GST(%)</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="bill_gst" id="bill_gst" placeholder="Some text value..." value="<?php echo $fetch['bill_gst'];?>" readonly>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Bill Id</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="bill_id" placeholder="Some text value..." value="<?php echo $fetch['bill_id'];?>" readonly>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Bill Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose1" name="bill_date" value="<?php echo $fetch['bill_date'];?>" readonly>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Return Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="purchase_return_date" value="<?php echo date('m/d/Y');?>">
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 2 End-->
                                </div>
                                <!-- end row -->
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
                                <input type="hidden" name="purchase_item_id[]" value="<?php echo $fetch['purchase_item_id']; ?>">
                                <input type="hidden" name="purchase_unit[]" value="<?php echo $fetch['purchase_unit']; ?>">
									<!--Coloumn 3 Start-->
                                    <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Item</label>
                                                    <select class="form-control select2" name="purchase_item_id1[]">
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
                                     <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Quantity</label>
                                                    <input type="text" class="form-control" name="purchase_quantity[]" id="purchase_quantity" placeholder="Some text value..." value="<?php echo $fetch['purchase_quantity'];?>" readonly>
                                                    <input type="hidden" name="purchase_return[]" id="purchase_return"  value="<?php echo $fetch['purchase_quantity'];?>">
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Return</label>
                                                    <input type="text" class="form-control" name="purchase_return_quantity[]" id="purchase_return_quantity" placeholder="Some text value..." value="0">
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Unit</label>
                                                    <select class="form-control select2" name="purchase_unit1[]">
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
                                     <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Price/Unit</label>
                                                    <input type="text" class="form-control" name="purchase_price_unit[]" id="purchase_price_unit" placeholder="Some text value..." value="<?php echo $fetch['purchase_price_unit'];?>" readonly>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Discount</label>
                                                    <input type="text" class="form-control" name="purchase_discount[]" id="purchase_discount" placeholder="Some text value..." value="<?php echo $fetch['purchase_discount'];?>" readonly>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Total Price</label>
                                                    <input type="text" class="form-control" name="purchase_total[]" id="purchase_total" placeholder="Some text value..." value="<?php echo $fetch['purchase_total_without_gst'];?>" readonly>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>TotalWithGST</label>
                                                    <input type="text" class="form-control" name="purchase_total_with_gst[]" id="purchase_total_with_gst" placeholder="Some text value..." value="<?php echo $fetch['purchase_total'];?>" readonly>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>HSN</label>
                                                    <input type="text" class="form-control" name="purchase_hsn[]" id="purchase_hsn" placeholder="Some text value..." value="<?php echo $fetch['purchase_hsn'];?>" >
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