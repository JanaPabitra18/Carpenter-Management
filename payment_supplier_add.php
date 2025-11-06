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
	$supplier_payment_bill="";
	$IsBill=0;
	
	$insert_sql="INSERT INTO tb_supplier_payment
	(admin_id, supplier_id, supplier_payment_amount, supplier_payment_date, supplier_payment_bill, supplier_payment_remark, IsBill)
	VALUES 
	('$admin_id','$supplier_id','$supplier_payment_amount','$supplier_payment_date','$supplier_payment_bill','$supplier_payment_remark','$IsBill')";
	$insert_res=mysqli_query($con,$insert_sql) or die(mysqli_error($con));
	
	header('location:payment_supplier_list.php?status=success');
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
                                <h4 class="m-b-20 header-title">Supplier Payment</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Select Supplier</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" onChange="getSupplierDetails(this.value)" id="supplier_id" name="supplier_id">
                                                        <option value="">Select</option>
                                                        
														<?php
                                                        $sql="select * from tb_supplier where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res=mysqli_query($con,$sql) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch=mysqli_fetch_array($res))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch['supplier_id'];?>" <?php if(isset($_REQUEST['id']) and $fetch['supplier_id']==$_REQUEST['id']) echo "selected";?>><?php echo $fetch['supplier_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
    <?php
	if(isset($_REQUEST['id']))
	{
		$sql2="select * from tb_supplier where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and supplier_id='".$_REQUEST['id']."'";
		$res2=mysqli_query($con,$sql2) or die(mysqli_error($con));
		$fetch2=mysqli_fetch_array($res2);
															
		//Calculate Due(+)/ Advance(-)
		$value_amount=0;
		$sql0="select * from tb_bill where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and bill_supplier=".$_REQUEST['id'];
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
		$sql1="select * from tb_supplier_payment where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and supplier_id=".$_REQUEST['id'];
		$result1 = mysqli_query($con,$sql1);
		while($row1 = mysqli_fetch_array($result1))
		{
			$value_pay+=$row1['supplier_payment_amount'];
		}
			$supplier_due_advance = $value_amount-$value_pay;
	}
	?>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Supplier Contact</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="supplier_contact" id="supplier_contact" value="<?php if(isset($_REQUEST['id'])) echo $fetch2['supplier_contact'];?>" placeholder="Some text value..." disabled>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Due(+)/ Advance(-)</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="due_advance" id="due_advance" placeholder="Some text value..." value="<?php if(isset($_REQUEST['id'])) echo $supplier_due_advance;?>" disabled>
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
                                                    <textarea name="supplier_payment_remark" class="form-control"></textarea>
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
		
        
        