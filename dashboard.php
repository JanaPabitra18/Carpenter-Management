		<?php include("common/header.php");?>
        <div class="page-contentbar">

                <!--left navigation start-->
                <?php include("common/leftSidebar.php");?>
                <!--left navigation end-->

                <!-- START PAGE CONTENT -->
                <div id="page-right-content">

                    <div class="container">
						<div class="row">
                            <div class="col-sm-12">
                                <h4 class="m-b-20 header-title">Total Due And Advance</h4>
								<?php 
								$amount_sql="select sum(sale_total) AS amount from tb_sale where status='1' AND IsDel='0'";
								$amount_res=mysqli_query($con,$amount_sql) or die(mysqli_error($con));
								$amount_fetch=mysqli_fetch_array($amount_res);
								$amount=$amount_fetch['amount'];
								
								$payment_sql="select sum(customer_payment_amount) AS payment from tb_customer_payment where status='1' AND IsDel='0'";
								$payment_res=mysqli_query($con,$payment_sql) or die(mysqli_error($con));
								$payment_fetch=mysqli_fetch_array($payment_res);
								$payment=$payment_fetch['payment'];
								?>
                                Total Sales Amount : <?=$amount;?><br>
								Total Payment : <?=$payment;?><br>
								Total
								<?php if($amount-$payment>0) { echo " Due : ".($amount-$payment)."(".($amount-$payment)*100/$amount."%)"; } else { if($amount-$payment==0) echo "Clear"; else echo " Advance : ".($amount-$payment)*(-1)."(".($amount-$payment)*(-1)*100/$amount."%)"; } ?> <br>
                            </div> <!-- end col -->
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="m-b-20 header-title">At A Galance</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="supplier_list.php" enctype="multipart/form-data">
                                <!-- end row -->
                                <div class="row">
                                     <div class="col-md-3" style="margin-bottom: 5px;">
                                            <a href="invoice_add.php"><input type="button" name="" class="btn btn-custom btn-bordered col-md-12" value="+ Make New Invoice"></a>
                                     </div>
                                     <div class="col-md-3" style="margin-bottom: 5px;">
                                            <a href="bill_add.php"><input type="button" name="" class="btn btn-danger btn-bordered add_button col-md-12" value="+ Make New Bill"></a>
                                     </div>
                                     <div class="col-md-3" style="margin-bottom: 5px;">
                                            <a href="supplier_add.php"><input type="button" name="" class="btn btn-warning btn-bordered add_button col-md-12" value="+ Add New Supplier"></a>
                                     </div>
                                     <div class="col-md-3" style="margin-bottom: 5px;">
                                            <a href="payment_supplier_add.php"><input type="button" name="" class="btn btn-primary btn-bordered add_button col-md-12" value="+ Make Supplier Payment"></a>
                                     </div>
                                     <div class="col-md-3" style="margin-bottom: 5px;">
                                            <a href="customer_add.php"><input type="button" name="" class="btn btn-dark btn-bordered add_button col-md-12" value="+ Add New Customer"></a>
                                     </div>
                                     <div class="col-md-3" style="margin-bottom: 5px;">
                                            <a href="payment_customer_add.php"><input type="button" name="" class="btn btn-info btn-bordered add_button col-md-12" value="+ Make Customer Payment"></a>
                                     </div>
                                     <div class="col-md-3">
                                            <a href="employee_add.php"><input type="button" name="" class="btn btn btn-bordered add_button col-md-12" value="+ Add New Employee"></a>
                                     </div>
                                     <div class="col-md-3" style="margin-bottom: 5px;">
                                            <a href="payment_employee_add_month.php"><input type="button" name="" class="btn btn-success btn-bordered add_button col-md-12" value="+ Make Employee Payment"></a>
                                     </div>
								</div>
                                <!-- end row -->
								<!-- end row -->
                                </form>
								
                            </div> <!-- end col -->
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="m-b-20 header-title">Supplier Details</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="supplier_list.php" enctype="multipart/form-data">
                                <!-- end row -->
                                <div class="row">
                                     <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label class="col-md-2 control-label">Select Supplier</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" id="supplier_id" name="id">
                                                        <option value="">Select</option>
                                                        
														<?php
                                                        $sql="select * from tb_supplier where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res=mysqli_query($con,$sql) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch=mysqli_fetch_array($res))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch['supplier_id'];?>"><?php echo $fetch['supplier_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                </div>
                                            </div>
                                     </div>
								</div>
                                <!-- end row -->
								<!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="submitSupplier" class="btn btn-custom btn-bordered" value="Submit">&nbsp;
										<input type="reset" class="btn btn-dark btn-bordered" onclick="window.history.back()" value="Back">
									</center>
								</div>
								<!-- end row -->
                                </form>
								
                            </div> <!-- end col -->
                        </div>
                        <!--end row -->
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="m-b-20 header-title">Customer Details</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="customer_list.php" enctype="multipart/form-data">
                                <!-- end row -->
                                <div class="row">
                                     <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label class="col-md-2 control-label">Select Customer</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" name="id">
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
                                                </div>
                                            </div>
                                     </div>
								</div>
                                <!-- end row -->
								<!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="submitCustomer" class="btn btn-custom btn-bordered" value="Submit">&nbsp;
										<input type="reset" class="btn btn-dark btn-bordered" onclick="window.history.back()" value="Back">
									</center>
								</div>
								<!-- end row -->
                                </form>
								
                            </div> <!-- end col -->
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="m-b-20 header-title">Employee Details</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="employee_list.php" enctype="multipart/form-data">
                                <!-- end row -->
                                <div class="row">
                                     <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label class="col-md-2 control-label">Select Employee</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" name="id">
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
                                     </div>
								</div>
                                <!-- end row -->
								<!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="submitEmployee" class="btn btn-custom btn-bordered" value="Submit">&nbsp;
										<input type="reset" class="btn btn-dark btn-bordered" onclick="window.history.back()" value="Back">
									</center>
								</div>
								<!-- end row -->
                                </form>
								
                            </div> <!-- end col -->
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="m-b-20 header-title">Employee Payment Details</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="employee_monthly_payment.php" enctype="multipart/form-data">
                                <!-- end row -->
                                <div class="row">
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label class="col-md-2 control-label">Select Employee</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" name="employee_monthly_payment_id" required>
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
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label class="col-md-2 control-label">Select Month</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" name="employee_monthly_payment_month" required>
                                                        <option value="">Select</option>
                                                        
														<?php
                                                        for($i=1;$i<=12;$i++)
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $i;?>" ><?php echo date('F',mktime(0,0,0,$i,1));?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label class="col-md-2 control-label">Select Year</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" name="employee_monthly_payment_year" required>
                                                        <option value="">Select</option>
                                                        
														<?php
                                                        for($i=date('Y');$i>=1900;$i--)
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $i;?>"><?php echo $i;?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                </div>
                                            </div>
                                     </div>
								</div>
                                <!-- end row -->
								<!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="submitEmployeePay" class="btn btn-custom btn-bordered" value="Submit">&nbsp;
										<input type="reset" class="btn btn-dark btn-bordered" onclick="window.history.back()" value="Back">
									</center>
								</div>
								<!-- end row -->
                                </form>
								
                            </div> <!-- end col -->
                        </div>
                    </div>
                    <!-- end container -->

                    <?php include("common/footerCopyight.php");?> <!-- end footer -->

                </div>
                <!-- End #page-right-content -->

            </div>
		<?php include("common/footer.php");?>