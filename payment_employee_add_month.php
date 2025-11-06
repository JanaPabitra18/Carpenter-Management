<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['employeePaymentAdd']))
{
	$admin_id=$_SESSION['admin_session_uid'];
	$employee_payment_date=addslashes($_POST['employee_payment_date']);
	$employee_payment_month=addslashes($_POST['employee_payment_month']);
	$employee_payment_year=addslashes($_POST['employee_payment_year']);
	
	for($i=0;$i<count($_POST['employee_id']);$i++)
  	{
	$employee_id=addslashes($_POST['employee_id'][$i]);
	$employee_payment_total=addslashes($_POST['employee_payment_total'][$i]);
	$employee_payment_amount=addslashes($_POST['employee_payment_amount'][$i]);
	$employee_payment_remark=addslashes($_POST['employee_payment_remark'][$i]);
	
	$insert_sql2="INSERT INTO tb_employee_payment
	(admin_id, employee_id, employee_payment_date, employee_payment_month, employee_payment_year, employee_payment_total, employee_payment_amount,IsDaily, employee_payment_remark)
	VALUES 
	('$admin_id','$employee_id','$employee_payment_date','$employee_payment_month','$employee_payment_year','$employee_payment_total','$employee_payment_amount','0','$employee_payment_remark')";
	$insert_res2=mysqli_query($con,$insert_sql2) or die(mysqli_error($con));
	}
	header('location:payment_employee_list_month.php?status=success');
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
                                <h4 class="m-b-20 header-title">Make Employee Payment</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="employee_payment_date">
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Select Month</label>
												<div class="col-md-10">
                                                    <select class="form-control select2" name="employee_payment_month">
                                                        <option value="">Select</option>
                                                        <?php
                                                       for ($m=1; $m<=12; $m++) {									
                                                        ?>
                                                        <option value="<?php echo date('F', mktime(0,0,0,$m, 1, date('Y')));?>"><?php echo date('F', mktime(0,0,0,$m, 1, date('Y')));?></option>
                                                        <?php } ?>
                                                    </select>
													</div>
                                            </div>
                                    </div>
									<!--Coloumn 2 End-->
									<!--Coloumn 3 Start-->
                                    <div class="col-md-4">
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
                                                        <option value="<?=$i?>"><?=$i++?></option>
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
                                                    <select class="form-control select2" name="employee_id[]">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql="select * from tb_employee where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res=mysqli_query($con,$sql) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch=mysqli_fetch_array($res))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch['employee_id'];?>"><?php echo $fetch['employee_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Total</label>
                                                    <input type="text" class="form-control" name="employee_payment_total[]" id="employee_payment_total" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Pay</label>
                                                    <input type="text" class="form-control" name="employee_payment_amount[]" id="employee_payment_amount" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Remark</label>
                                                    <input type="text" class="form-control" name="employee_payment_remark[]" id="employee_payment_remark" placeholder="Some text value...">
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
										<input type="submit" name="employeePaymentAdd" class="btn btn-custom btn-bordered" value="Save">&nbsp;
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
                                    <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Employee</label>
                                                    <select class="form-control select2" name="employee_id[]">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql="select * from tb_employee where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res=mysqli_query($con,$sql) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch=mysqli_fetch_array($res))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch['employee_id'];?>"><?php echo $fetch['employee_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Total</label>
                                                    <input type="text" class="form-control" name="employee_payment_total[]" id="employee_payment_total" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-1">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Pay</label>
                                                    <input type="text" class="form-control" name="employee_payment_amount[]" id="employee_payment_amount" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Remark</label>
                                                    <input type="text" class="form-control" name="employee_payment_remark[]" id="employee_payment_remark" placeholder="Some text value...">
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