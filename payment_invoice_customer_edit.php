<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['customerPaymentEdit']))
{
	//Update Customer Payment Table
	$admin_id=$_SESSION['admin_session_uid'];
	$customer_id=addslashes($_POST['customer_id']);
	$customer_payment_amount=addslashes($_POST['customer_payment_amount']);
	$customer_payment_date=addslashes($_POST['customer_payment_date']);
	$customer_payment_remark=addslashes($_POST['customer_payment_remark']);
	$status=$_POST['status'];
	$customer_payment_partner=$_POST['customer_payment_partner'];
	
	$update_sql="UPDATE tb_customer_payment SET
	customer_id='$customer_id', 
	customer_payment_partner='$customer_payment_partner', 
	customer_payment_amount='$customer_payment_amount', 
	customer_payment_date='$customer_payment_date',   
	customer_payment_remark='$customer_payment_remark', 
	status='$status'
	WHERE customer_payment_id='".$_REQUEST['id']."' and IsDel='0'";
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	
	
	header('location:payment_invoice_customer_list.php?status=successEdit');
	exit;
}
$sql="SELECT * FROM tb_customer_payment WHERE admin_id='".$_SESSION['admin_session_uid']."' and customer_payment_id='".$_REQUEST['id']."' and IsDel='0'";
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
                                <h4 class="m-b-20 header-title">Edit Payment</h4>
								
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
                                                        $sql1="select * from tb_customer where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['customer_id'];?>" <?php if($fetch1['customer_id']==$fetch['customer_id']) echo "selected";?>><?php echo $fetch1['customer_name'];?></option>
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
                                                        $sql1="select * from tb_admin where IsDel='0'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['admin_id'];?>" <?php if($fetch1['admin_id']==$fetch['customer_payment_partner']) echo "selected";?> ><?php echo $fetch1['admin_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Customer Contact</label>
                                                <div class="col-md-10">
                                                		<?php
														$sql2="select * from tb_customer where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and customer_id='".$fetch['customer_id']."'";
														$res2=mysqli_query($con,$sql2) or die(mysqli_error($con));
														$fetch2=mysqli_fetch_array($res2)
														?>
                                                    <input type="text" class="form-control" name="customer_contact" id="customer_contact" value="<?php echo $fetch2['customer_contact'];?>" placeholder="Some text value..." disabled>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Invoice Id</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="customer_payment_invoice" id="customer_payment_invoice" placeholder="Some text value..." value="<?php echo $fetch['customer_payment_invoice'];?>" readonly>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="customer_payment_date" value="<?php echo $fetch['customer_payment_date'];?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Paid Now</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="customer_payment_amount" value="<?php echo $fetch['customer_payment_amount'];?>" placeholder="Some text value..." required>
                                                </div>
                                            </div>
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
										<input type="submit" name="customerPaymentEdit" class="btn btn-custom btn-bordered" value="Update">&nbsp;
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
		
        