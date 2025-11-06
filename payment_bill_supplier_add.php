<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['supplierPaymentAdd']))
{
	//Add To Supplier Payment Table
	$admin_id=$_SESSION['admin_session_uid'];
	$supplier_id=addslashes($_POST['supplier_id']);
	$supplier_payment_amount=addslashes($_POST['supplier_payment_amount']);
	$supplier_payment_date=addslashes($_POST['supplier_payment_date']);
	$supplier_payment_remark=addslashes($_POST['supplier_payment_remark']);
	$supplier_payment_bill=$_POST['supplier_payment_bill'];
	$IsBill=1;
	
	$insert_sql="INSERT INTO tb_supplier_payment
	(admin_id, supplier_id, supplier_payment_amount, supplier_payment_date, supplier_payment_bill, supplier_payment_remark, IsBill)
	VALUES 
	('$admin_id','$supplier_id','$supplier_payment_amount','$supplier_payment_date','$supplier_payment_bill','$supplier_payment_remark','$IsBill')";
	$insert_res=mysqli_query($con,$insert_sql) or die(mysqli_error($con));
	
	header('location:payment_bill_supplier_list.php?status=success');
	exit;
}
$sql99="SELECT * FROM tb_supplier_payment WHERE admin_id='".$_SESSION['admin_session_uid']."' and supplier_payment_bill='".$_REQUEST['bill_id']."' and IsDel='0'";
$res99=mysqli_query($con,$sql99) or die(mysqli_error($con));
$fetch99=mysqli_fetch_array($res99);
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
                                <h4 class="m-b-20 header-title">Supplier Payment</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Select Supplier</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" onChange="getSupplierDetails(this.value)" name="supplier_id">
                                                        <option value="">Select</option>
                                                        
														<?php
                                                        $sql="select * from tb_supplier where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res=mysqli_query($con,$sql) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch=mysqli_fetch_array($res))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch['supplier_id'];?>" <?php if(isset($_REQUEST['bill_id']) and $fetch['supplier_id']==$fetch99['supplier_id']) echo "selected";?>><?php echo $fetch['supplier_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
 <?php
	
							/*	$sql11="select sum(purchase_total) AS INVOICE_TOTAL from tb_purchase where purchase_bill_id='".$fetch['bill_id']."' and IsDel='0'";
								$res11=mysqli_query($con,$sql11) or die(mysqli_error($con));
								$fetch11=mysqli_fetch_array($res11);
								
								
												$sql3="select sum(supplier_payment_amount) AS PAY_TOTAL from tb_supplier_payment where supplier_payment_bill='".$fetch['bill_id']."' and IsDel='0' and supplier_id='".$fetch['bill_supplier']."'";
												$res3=mysqli_query($con,$sql3) or die(mysqli_error($con));
												$fetch3=mysqli_fetch_array($res3);
												
												$due_adv=$fetch11['INVOICE_TOTAL']-$fetch3['PAY_TOTAL'];*/
	?>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Supplier Contact</label>
                                                <div class="col-md-10">
                                                		<?php
														$sql2="select * from tb_supplier where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and supplier_id='".$fetch99['supplier_id']."'";
														$res2=mysqli_query($con,$sql2) or die(mysqli_error($con));
														$fetch2=mysqli_fetch_array($res2)
														?>
                                                    <input type="text" class="form-control" name="supplier_contact" id="supplier_contact" value="<?php echo $fetch2['supplier_contact'];?>" placeholder="Some text value..." disabled>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Bill Id</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="supplier_payment_bill" id="supplier_payment_bill" placeholder="Some text value..." value="<?php if(isset($_REQUEST['bill_id'])) echo $_REQUEST['bill_id'];?>" readonly>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label"> Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="supplier_payment_date" value="<?=date('m/d/Y')?>">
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
								<!-- end row -->
                                <div class="row">
                                     <div class="col-md-22">
                                            <div class="form-group">
                                                <div class="col-md-22">
                                                <label>Remarks</label>
                                                    <textarea name="supplier_payment_remark" class="form-control"><?php echo $fetch['supplier_payment_remark'];?></textarea>
                                                </div>
                                            </div>
                                     </div>
								</div>
                                <!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="supplierPaymentAdd" class="btn btn-custom btn-bordered" value="Save">&nbsp;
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
		
        
        