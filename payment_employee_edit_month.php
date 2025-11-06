<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['employeePaymentEdit']))
{
	$employee_payment_date=addslashes($_POST['employee_payment_date']);
	$employee_payment_month=addslashes($_POST['employee_payment_month']);
	$employee_payment_year=addslashes($_POST['employee_payment_year']);
	$employee_id=addslashes($_POST['employee_id']);
	$employee_work_id=addslashes($_POST['employee_work_id']);
	$employee_payment_total=addslashes($_POST['employee_payment_total']);
	$employee_payment_amount=addslashes($_POST['employee_payment_amount']);
	$status=$_POST['status'];
	$employee_payment_remark=addslashes($_POST['employee_payment_remark']);
	
	$update_sql="UPDATE tb_employee_payment SET
	employee_payment_date='$employee_payment_date', 
	employee_payment_month='$employee_payment_month',
	employee_payment_year='$employee_payment_year',
	employee_id='$employee_id', 
	employee_work_id='$employee_work_id', 
	employee_payment_total='$employee_payment_total',
	employee_payment_amount='$employee_payment_amount',
	employee_payment_remark='$employee_payment_remark',
	status='$status'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and employee_payment_id='".$_REQUEST['id']."' and IsDel='0'";
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	
	header('location:payment_employee_list_month.php?status=successEdit');
	exit;
}
$sql="SELECT * FROM tb_employee_payment WHERE admin_id='".$_SESSION['admin_session_uid']."' and employee_payment_id='".$_REQUEST['id']."' and IsDel='0'";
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
                                <h4 class="m-b-20 header-title">Edit Employee Payment</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="employee_payment_date" value="<?php echo $fetch['employee_payment_date'];?>">
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-3">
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
									<!--Coloumn 2 Start-->
                                    <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Select Month</label>
												<div class="col-md-10">
                                                    <select class="form-control select2" name="employee_payment_month">
                                                        <option value="">Select</option>
                                                        <?php
                                                       for ($m=1; $m<=12; $m++) {									
                                                        ?>
                                                        <option value="<?php echo date('F', mktime(0,0,0,$m, 1, date('Y')));?>"<?php if($fetch['employee_payment_month']==date('F', mktime(0,0,0,$m, 1, date('Y')))) echo "selected";?>><?php echo date('F', mktime(0,0,0,$m, 1, date('Y')));?></option>
                                                        <?php } ?>
                                                    </select>
													</div>
                                            </div>
                                    </div>
									<!--Coloumn 2 End-->
									<!--Coloumn 3 Start-->
                                    <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Select Year</label>
												<div class="col-md-10">
                                                    <select class="form-control select2" name="employee_payment_year">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $i=2000;
                                                        while($i<=date('Y')+10)
                                                        {										
                                                        ?>
                                                        <option value="<?=$i?>" <?php if($fetch['employee_payment_year']==$i) echo "selected";?>><?=$i++?></option>
                                                        <?php } ?>
                                                    </select>
												</div>
                                            </div>
                                    </div>
									<!--Coloumn 3 End-->
                                </div>
                                <!-- end row -->
								<div class="row field_wrapper rate_cal">
									<!--Coloumn 3 Start-->
                                    <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Employee</label>
                                                    <select class="form-control select2" name="employee_id">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql1="select * from tb_employee where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['employee_id'];?>" <?php if($fetch1['employee_id']==$fetch['employee_id']) echo "selected";?>><?php echo $fetch1['employee_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Work</label>
                                                    <select class="form-control select2" name="employee_work_id">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql1="select * from tb_work where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['work_id'];?>" <?php if($fetch1['work_id']==$fetch['employee_work_id']) echo "selected";?>><?php echo $fetch1['work_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Total</label>
                                                    <input type="text" class="form-control" name="employee_payment_total" id="employee_payment_total" placeholder="Some text value..." value="<?php echo $fetch['employee_payment_total'];?>" required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Paid Now</label>
                                                    <input type="text" class="form-control" name="employee_payment_amount" id="employee_payment_amount" placeholder="Some text value..." value="<?php echo $fetch['employee_payment_amount'];?>" required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Remark</label>
                                                    <input type="text" class="form-control" name="employee_payment_remark" id="employee_payment_remark" placeholder="Some text value..." value="<?php echo $fetch['employee_payment_remark'];?>">
                                                </div>
                                            </div>
                                     </div>
								</div>
                                <!--Add Here-->
			 					<span class="add_here"></span>
								<!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="employeePaymentEdit" class="btn btn-custom btn-bordered" value="Update">&nbsp;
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
		
        
        