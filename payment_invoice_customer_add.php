<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['customerPaymentAdd']))
{
	//Add To Customer Payment Table
	$admin_id=$_SESSION['admin_session_uid'];
	$customer_id=addslashes($_POST['customer_id']);
	$customer_payment_amount=addslashes($_POST['customer_payment_amount']);
	$customer_payment_date=addslashes($_POST['customer_payment_date']);
	$customer_payment_remark=addslashes($_POST['customer_payment_remark']);
	$customer_payment_invoice=$_POST['customer_payment_invoice'];
	$customer_payment_partner=$_POST['customer_payment_partner'];
	$IsInvoice=1;
	
	$insert_sql="INSERT INTO tb_customer_payment
	(admin_id, customer_id, customer_payment_partner, customer_payment_amount, customer_payment_date, customer_payment_invoice, customer_payment_remark, IsInvoice)
	VALUES 
	('$admin_id','$customer_id','$customer_payment_partner','$customer_payment_amount','$customer_payment_date','$customer_payment_invoice','$customer_payment_remark','$IsInvoice')";
	$insert_res=mysqli_query($con,$insert_sql) or die(mysqli_error($con));
	
	header('location:payment_invoice_customer_list.php?status=success');
	exit;
}
$sql99="SELECT * FROM tb_customer_payment WHERE admin_id='".$_SESSION['admin_session_uid']."' and customer_payment_invoice='".$_REQUEST['invoice_id']."' and IsDel='0'";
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
                                <h4 class="m-b-20 header-title">Customer Payment</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Select Customer</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" onChange="getCustomerDetails(this.value)" name="customer_id">
                                                        <option value="">Select</option>
                                                        
														<?php
                                                        $sql="select * from tb_customer where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res=mysqli_query($con,$sql) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch=mysqli_fetch_array($res))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch['customer_id'];?>" <?php if(isset($_REQUEST['invoice_id']) and $fetch['customer_id']==$fetch99['customer_id']) echo "selected";?>><?php echo $fetch['customer_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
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
 <?php
	
							/*	$sql11="select sum(sale_total) AS INVOICE_TOTAL from tb_sale where sale_invoice_id='".$fetch['invoice_id']."' and IsDel='0'";
								$res11=mysqli_query($con,$sql11) or die(mysqli_error($con));
								$fetch11=mysqli_fetch_array($res11);
								
								
												$sql3="select sum(customer_payment_amount) AS PAY_TOTAL from tb_customer_payment where customer_payment_invoice='".$fetch['invoice_id']."' and IsDel='0' and customer_id='".$fetch['invoice_customer']."'";
												$res3=mysqli_query($con,$sql3) or die(mysqli_error($con));
												$fetch3=mysqli_fetch_array($res3);
												
												$due_adv=$fetch11['INVOICE_TOTAL']-$fetch3['PAY_TOTAL'];*/
	?>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Customer Contact</label>
                                                <div class="col-md-10">
                                                		<?php
														$sql2="select * from tb_customer where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and customer_id='".$fetch99['customer_id']."'";
														$res2=mysqli_query($con,$sql2) or die(mysqli_error($con));
														$fetch2=mysqli_fetch_array($res2)
														?>
                                                    <input type="text" class="form-control" name="customer_contact" id="customer_contact" value="<?php echo $fetch2['customer_contact'];?>" placeholder="Some text value..." disabled>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Invoice Id</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="customer_payment_invoice" id="customer_payment_invoice" placeholder="Some text value..." value="<?php if(isset($_REQUEST['invoice_id'])) echo $_REQUEST['invoice_id'];?>" readonly>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label"> Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="customer_payment_date" value="<?=date('m/d/Y')?>">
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
                                                    <textarea name="customer_payment_remark" class="form-control"><?php echo $fetch['customer_payment_remark'];?></textarea>
                                                </div>
                                            </div>
                                     </div>
								</div>
                                <!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="customerPaymentAdd" class="btn btn-custom btn-bordered" value="Save">&nbsp;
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
		
        
        