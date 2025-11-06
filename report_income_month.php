		<?php include("common/header.php");?>
        <div class="page-contentbar">
<?php
if(isset($_POST['submitReport']))
header("location:report_income_month.php?date_in=".$_POST['month_in']."/__/".$_POST['year_in']);
$exp=explode('/',$_REQUEST['date_in']);
?>
                <!--left navigation start-->
                <?php include("common/leftSidebar.php");?>
                <!--left navigation end-->

                <!-- START PAGE CONTENT -->
                <div id="page-right-content">

                    <div class="container">
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="m-b-20 header-title">Report By Month</h4>
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
                                     <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label class="col-md-2 control-label">Select Month</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" name="month_in" required>
                                                        <option value="">Select</option>
                                                        
														<?php
                                                        for($i=1;$i<=12;$i++)
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $i;?>" <?php if($i==$exp[0]) echo "selected";?>><?php echo date('F',mktime(0,0,0,$i,1));?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label class="col-md-2 control-label">Select Year</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" name="year_in" required>
                                                        <option value="">Select</option>
                                                        
														<?php
                                                        for($i=date('Y');$i>=1900;$i--)
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $i;?>" <?php if($i==$exp[2]) echo "selected";?>><?php echo $i;?></option>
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
										<input type="submit" name="submitReport" class="btn btn-custom btn-bordered" value="Submit">&nbsp;
										<input type="reset" class="btn btn-dark btn-bordered" onclick="window.history.back()" value="Back">
									</center>
								</div>
								<!-- end row -->
                                </form>
								
                            </div> <!-- end col -->
                        </div>
                        
                   
                        
<!-- =======================================================Icome Report============================================================== -->
                        <h2 class="m-b-20 header-title" style="color:#EF090D">Income Report</h2>
                        <?php
						//Income On Date
						 if(isset($_REQUEST['date_in']))
                         $sql_income="select sum(customer_payment_amount) as sum_p from tb_customer_payment where admin_id='".$_SESSION['admin_session_uid']."' and customer_payment_date like '%".$_REQUEST['date_in']."%' and status='1' and IsDel='0'";
						 else
                         $sql_income="select sum(customer_payment_amount) as sum_p from tb_customer_payment where admin_id='".$_SESSION['admin_session_uid']."' and customer_payment_date like '%".date('m/d/Y')."%' and status='1' and IsDel='0'";
                         $res_income=mysqli_query($con,$sql_income) or die(mysqli_error($con));
						 $fetch_income=mysqli_fetch_array($res_income);
						
						//Total Income
                         $sql_income_cur="select sum(customer_payment_amount) as sum_p_cur from tb_customer_payment where admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0'";
                         $res_income_cur=mysqli_query($con,$sql_income_cur) or die(mysqli_error($con));
						 $fetch_income_cur=mysqli_fetch_array($res_income_cur);
						?>
                        <div class="row">
							<div class="col-sm-12">
                                <!-- end row -->
                                <h4 class="m-b-20 header-title" align="center" style="color:green">Income From Customer</h4>
								<div class="card-box widget-inline">
									<div class="row">
									<?php
									?>
										<div class="col-lg-6 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-primary mdi mdi-access-point-network"></i> <b data-plugin="counterup"><?=$fetch_income['sum_p'];?></b></h3>
												<p class="text-muted">Income On Date</p>
											</div>
										</div>

										<div class="col-lg-6 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-custom mdi mdi-airplay"></i> <b data-plugin="counterup"><?=$fetch_income_cur['sum_p_cur'];?></b></h3>
												<p class="text-muted">Total Income</p>
											</div>
										</div>

									</div>
								</div>
                                
                                
                        <?php
						//Other Vehicle Income On Date
						$sql_vehicle="select * from tb_vehicle where status='1' and IsDel='0' and admin_id='".$_SESSION['admin_session_uid']."'";
						$res_vehicle=mysqli_query($con,$sql_vehicle) or die(mysqli_error($con));
						$total_vehicle_income=0;
						$total_vehicle_income_cur=0;
						while($fetch_vehicle=mysqli_fetch_array($res_vehicle))
						{
							 if(isset($_REQUEST['date_in']))
							 $sql_vehicle_expence="select sum(vehicle_expence_ammount) as sum_p from tb_vehicle_expence where admin_id='".$_SESSION['admin_session_uid']."' and vehicle_expence_date like '%".$_REQUEST['date_in']."%' and status='1' and IsDel='0' and vehicle_id='".$fetch_vehicle['vehicle_id']."' and vehicle_expence_income='1'";
							 else
							 $sql_vehicle_expence="select sum(vehicle_expence_ammount) as sum_p from tb_vehicle_expence where admin_id='".$_SESSION['admin_session_uid']."' and vehicle_expence_date like '%".date('m/d/Y')."%' and status='1' and IsDel='0' and vehicle_id='".$fetch_vehicle['vehicle_id']."' and vehicle_expence_income='1'";
							 $res_vehicle_expence=mysqli_query($con,$sql_vehicle_expence) or die(mysqli_error($con));
							 $fetch_vehicle_expence=mysqli_fetch_array($res_vehicle_expence);
							 $total_vehicle_income+=$fetch_vehicle_expence['sum_p'];
							
							//Total Payment
							 $sql_vehicle_expence_cur="select sum(vehicle_expence_ammount) as sum_p_cur from tb_vehicle_expence where admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0' and vehicle_id='".$fetch_vehicle['vehicle_id']."' and vehicle_expence_income='1'";
							 $res_vehicle_expence_cur=mysqli_query($con,$sql_vehicle_expence_cur) or die(mysqli_error($con));
							 $fetch_vehicle_expence_cur=mysqli_fetch_array($res_vehicle_expence_cur);
							 $total_vehicle_income_cur+=$fetch_vehicle_expence_cur['sum_p_cur'];
						?>
                                
                                <h4 class="m-b-20 header-title" align="center" style="color:green">Vehicle Income : <?=$fetch_vehicle['vehicle_name'];?></h4>
								<div class="card-box widget-inline">
									<div class="row">
									<?php
									?>
										<div class="col-lg-6 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-primary mdi mdi-access-point-network"></i> <b data-plugin="counterup"><?=$fetch_vehicle_expence['sum_p'];?></b></h3>
												<p class="text-muted">Expense On Date</p>
											</div>
										</div>

										<div class="col-lg-6 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-custom mdi mdi-airplay"></i> <b data-plugin="counterup"><?=$fetch_vehicle_expence_cur['sum_p_cur'];?></b></h3>
												<p class="text-muted">Total Expense</p>
											</div>
										</div>

									</div>
								</div>
                             <?php
							}
							 ?>
							</div>
						</div>
                        
                        
                        
<!-- =======================================================Expence============================================================== -->
                        <h2 class="m-b-20 header-title" style="color:#EF090D">Expense Report</h2>
                        <?php
						//Supplier Payment On Date
						 if(isset($_REQUEST['date_in']))
                         $sql_expence_supplier="select sum(supplier_payment_amount) as sum_p from tb_supplier_payment where admin_id='".$_SESSION['admin_session_uid']."' and supplier_payment_date like '%".$_REQUEST['date_in']."%' and status='1' and IsDel='0'";
						 else
                         $sql_expence_supplier="select sum(supplier_payment_amount) as sum_p from tb_supplier_payment where admin_id='".$_SESSION['admin_session_uid']."' and supplier_payment_date like '%".date('m/d/Y')."%' and status='1' and IsDel='0'";
                         $res_expence_supplier=mysqli_query($con,$sql_expence_supplier) or die(mysqli_error($con));
						 $fetch_expence_supplier=mysqli_fetch_array($res_expence_supplier);
						
						//Total Payment
                         $sql_expence_supplier_cur="select sum(supplier_payment_amount) as sum_p_cur from tb_supplier_payment where admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0'";
                         $res_expence_supplier_cur=mysqli_query($con,$sql_expence_supplier_cur) or die(mysqli_error($con));
						 $fetch_expence_supplier_cur=mysqli_fetch_array($res_expence_supplier_cur);
						?>
                        
                        <?php
						//Employee Payment On Date
						 if(isset($_REQUEST['date_in']))
                         $sql_expence_employee="select sum(employee_payment_amount) as sum_p from tb_employee_payment where admin_id='".$_SESSION['admin_session_uid']."' and employee_payment_date like '%".$_REQUEST['date_in']."%' and status='1' and IsDel='0'";
						 else
                         $sql_expence_employee="select sum(employee_payment_amount) as sum_p from tb_employee_payment where admin_id='".$_SESSION['admin_session_uid']."' and employee_payment_date like '%".date('m/d/Y')."%' and status='1' and IsDel='0'";
                         $res_expence_employee=mysqli_query($con,$sql_expence_employee) or die(mysqli_error($con));
						 $fetch_expence_employee=mysqli_fetch_array($res_expence_employee);
						
						//Total Payment
                         $sql_expence_employee_cur="select sum(employee_payment_amount) as sum_p_cur from tb_employee_payment where admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0'";
                         $res_expence_employee_cur=mysqli_query($con,$sql_expence_employee_cur) or die(mysqli_error($con));
						 $fetch_expence_employee_cur=mysqli_fetch_array($res_expence_employee_cur);
						?>
                        
                        <?php
						//Other Expense On Date
						 if(isset($_REQUEST['date_in']))
                         $sql_expence="select sum(expence_ammount) as sum_p from tb_expence where admin_id='".$_SESSION['admin_session_uid']."' and expence_date like '%".$_REQUEST['date_in']."%' and status='1' and IsDel='0'";
						 else
                         $sql_expence="select sum(expence_ammount) as sum_p from tb_expence where admin_id='".$_SESSION['admin_session_uid']."' and expence_date like '%".date('m/d/Y')."%' and status='1' and IsDel='0'";
                         $res_expence=mysqli_query($con,$sql_expence) or die(mysqli_error($con));
						 $fetch_expence=mysqli_fetch_array($res_expence);
						
						//Total Payment
                         $sql_expence_cur="select sum(expence_ammount) as sum_p_cur from tb_expence where admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0'";
                         $res_expence_cur=mysqli_query($con,$sql_expence_cur) or die(mysqli_error($con));
						 $fetch_expence_cur=mysqli_fetch_array($res_expence_cur);
						?>
                        <div class="row">
							<div class="col-sm-12">
                                <!-- end row -->
                                <h4 class="m-b-20 header-title" align="center" style="color:green">Supplier Payment</h4>
								<div class="card-box widget-inline">
									<div class="row">
									<?php
									?>
										<div class="col-lg-6 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-primary mdi mdi-access-point-network"></i> <b data-plugin="counterup"><?=$fetch_expence_supplier['sum_p'];?></b></h3>
												<p class="text-muted">Payment On Date</p>
											</div>
										</div>

										<div class="col-lg-6 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-custom mdi mdi-airplay"></i> <b data-plugin="counterup"><?=$fetch_expence_supplier_cur['sum_p_cur'];?></b></h3>
												<p class="text-muted">Total Payment</p>
											</div>
										</div>

									</div>
								</div>
								
                                
                                <h4 class="m-b-20 header-title" align="center" style="color:green">Employee Payment</h4>
								<div class="card-box widget-inline">
									<div class="row">
									<?php
									?>
										<div class="col-lg-6 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-primary mdi mdi-access-point-network"></i> <b data-plugin="counterup"><?=$fetch_expence_employee['sum_p'];?></b></h3>
												<p class="text-muted">Payment On Date</p>
											</div>
										</div>

										<div class="col-lg-6 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-custom mdi mdi-airplay"></i> <b data-plugin="counterup"><?=$fetch_expence_employee_cur['sum_p_cur'];?></b></h3>
												<p class="text-muted">Total Payment</p>
											</div>
										</div>

									</div>
								</div>
                                
                                
                                <h4 class="m-b-20 header-title" align="center" style="color:green">Other Expense</h4>
								<div class="card-box widget-inline">
									<div class="row">
									<?php
									?>
										<div class="col-lg-6 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-primary mdi mdi-access-point-network"></i> <b data-plugin="counterup"><?=$fetch_expence['sum_p'];?></b></h3>
												<p class="text-muted">Expense On Date</p>
											</div>
										</div>

										<div class="col-lg-6 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-custom mdi mdi-airplay"></i> <b data-plugin="counterup"><?=$fetch_expence_cur['sum_p_cur'];?></b></h3>
												<p class="text-muted">Total Expense</p>
											</div>
										</div>

									</div>
								</div>
                                
                        
                        <?php
						//Other Vehicle Expense On Date
						$sql_vehicle="select * from tb_vehicle where status='1' and IsDel='0' and admin_id='".$_SESSION['admin_session_uid']."'";
						$res_vehicle=mysqli_query($con,$sql_vehicle) or die(mysqli_error($con));
						$total_vehicle_expence=0;
						$total_vehicle_expence_cur=0;
						while($fetch_vehicle=mysqli_fetch_array($res_vehicle))
						{
							 if(isset($_REQUEST['date_in']))
							 $sql_vehicle_expence="select sum(vehicle_expence_ammount) as sum_p from tb_vehicle_expence where admin_id='".$_SESSION['admin_session_uid']."' and vehicle_expence_date like '%".$_REQUEST['date_in']."%' and status='1' and IsDel='0' and vehicle_id='".$fetch_vehicle['vehicle_id']."' and vehicle_expence_income='0'";
							 else
							 $sql_vehicle_expence="select sum(vehicle_expence_ammount) as sum_p from tb_vehicle_expence where admin_id='".$_SESSION['admin_session_uid']."' and vehicle_expence_date like '%".date('m/d/Y')."%' and status='1' and IsDel='0' and vehicle_id='".$fetch_vehicle['vehicle_id']."' and vehicle_expence_income='0'";
							 $res_vehicle_expence=mysqli_query($con,$sql_vehicle_expence) or die(mysqli_error($con));
							 $fetch_vehicle_expence=mysqli_fetch_array($res_vehicle_expence);
							 $total_vehicle_expence+=$fetch_vehicle_expence['sum_p'];
							
							//Total Payment
							 $sql_vehicle_expence_cur="select sum(vehicle_expence_ammount) as sum_p_cur from tb_vehicle_expence where admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0' and vehicle_id='".$fetch_vehicle['vehicle_id']."' and vehicle_expence_income='0'";
							 $res_vehicle_expence_cur=mysqli_query($con,$sql_vehicle_expence_cur) or die(mysqli_error($con));
							 $fetch_vehicle_expence_cur=mysqli_fetch_array($res_vehicle_expence_cur);
							 $total_vehicle_expence_cur+=$fetch_vehicle_expence_cur['sum_p_cur'];
						?>
                                
                                <h4 class="m-b-20 header-title" align="center" style="color:green">Vehicle Expence : <?=$fetch_vehicle['vehicle_name'];?></h4>
								<div class="card-box widget-inline">
									<div class="row">
									<?php
									?>
										<div class="col-lg-6 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-primary mdi mdi-access-point-network"></i> <b data-plugin="counterup"><?=$fetch_vehicle_expence['sum_p'];?></b></h3>
												<p class="text-muted">Expense On Date</p>
											</div>
										</div>

										<div class="col-lg-6 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-custom mdi mdi-airplay"></i> <b data-plugin="counterup"><?=$fetch_vehicle_expence_cur['sum_p_cur'];?></b></h3>
												<p class="text-muted">Total Expense</p>
											</div>
										</div>

									</div>
								</div>
                             <?php
							}
							 ?>
							</div>
						</div>
                        
                        
                        
<!-- =======================================================Final ============================================================== -->
                        <h2 class="m-b-20 header-title" style="color:#EF090D">Profit & Loss</h2>
                        <div class="row">
							<div class="col-sm-12">
                                <!-- end row -->
                                <h4 class="m-b-20 header-title" align="center" style="color:green">Profit(+) And Loss(-) On Date</h4>
								<div class="card-box widget-inline">
									<div class="row">
										<div class="col-lg-4 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-primary mdi mdi-access-point-network"></i> <b data-plugin="counterup"><?=$fetch_income['sum_p']+$total_vehicle_income;?></b></h3>
												<p class="text-muted">Total Income On Date</p>
											</div>
										</div>

										<div class="col-lg-4 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-custom mdi mdi-airplay"></i> <b data-plugin="counterup"><?=$fetch_expence_supplier['sum_p']+$fetch_expence_employee['sum_p']+$fetch_expence['sum_p']+$total_vehicle_expence;?></b></h3>
												<p class="text-muted">Total Expense On Date</p>
											</div>
										</div>

										<div class="col-lg-4 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-custom mdi mdi-airplay"></i> <b data-plugin="counterup"><?=$fetch_income['sum_p']+$total_vehicle_income-$fetch_expence_supplier['sum_p']-$fetch_expence_employee['sum_p']-$fetch_expence['sum_p']-+$total_vehicle_expence;?></b></h3>
												<p class="text-muted">Total Profit(+) & Loss(-) On Date</p>
											</div>
										</div>

									</div>
								</div>
                                <!-- end row -->
                                <h4 class="m-b-20 header-title" align="center" style="color:green">Over All Profit And Loss</h4>
								<div class="card-box widget-inline">
									<div class="row">
										<div class="col-lg-4 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-primary mdi mdi-access-point-network"></i> <b data-plugin="counterup"><?=$fetch_income_cur['sum_p_cur']+$total_vehicle_income_cur;?></b></h3>
												<p class="text-muted">Total Income</p>
											</div>
										</div>

										<div class="col-lg-4 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-custom mdi mdi-airplay"></i> <b data-plugin="counterup"><?=$fetch_expence_supplier_cur['sum_p_cur']+$fetch_expence_employee_cur['sum_p_cur']+$fetch_expence_cur['sum_p_cur']+$total_vehicle_expence_cur;?></b></h3>
												<p class="text-muted">Total Expense</p>
											</div>
										</div>

										<div class="col-lg-4 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-custom mdi mdi-airplay"></i> <b data-plugin="counterup"><?=$fetch_income_cur['sum_p_cur']+$total_vehicle_income_cur-$fetch_expence_supplier_cur['sum_p_cur']-$fetch_expence_employee_cur['sum_p_cur']-$fetch_expence_cur['sum_p_cur']-$total_vehicle_expence_cur;?></b></h3>
												<p class="text-muted">Total Profit & Loss</p>
											</div>
										</div>

									</div>
								</div>
							</div>
						</div>
						
						
						
						
                        <h2 class="m-b-20 header-title" style="color:#EF090D">Partner Share</h2>
                            <div class="col-sm-12">
                                <div class="m-b-20 table-responsive">
                                    <table id="datatable-buttons" class="table table-bordered">
                                        <thead>
                                        <tr>
                                            <th>Sl. No</th>
											<th>Name</th>
                                            <th>Contact No</th>
                                            <th>Invest Amount</th>
                                            <th>Invest Percentage</th>
                                            <th>Share</th>
                                        </tr>
                                        </thead>


                                        <tbody>
										<?php
										$sql="select * from tb_admin where IsDel='0'";
										$res=mysqli_query($con,$sql) or die(mysqli_error($con));
										$i=0;
										while($fetch=mysqli_fetch_array($res))
										{				
										$LISTINGID=$fetch['admin_id'];						
										?>
                                        <tr>
                                            <td><?php echo ++$i;?></td>
											<td><?php echo $fetch['admin_name'];?></td>
                                            <td><?php echo $fetch['contact_no'];?></td>
                                            <td>&#8377; 
												<?php 
												$sql11="select sum(invest_ammount) as TOTAL from tb_invest where IsDel='0' and invest_partner='".$fetch['admin_id']."'";
												$res11=mysqli_query($con,$sql11) or die(mysqli_error($con));
												$fetch11=mysqli_fetch_array($res11);
												echo empty($fetch11['TOTAL'])?0:$fetch11['TOTAL'];
												?>
											</td>
                                            <td><?php echo $fetch['admin_invest_percentage'];?></td>
                                            <td><?=(($fetch_income_cur['sum_p_cur']+$total_vehicle_income_cur-$fetch_expence_supplier_cur['sum_p_cur']-$fetch_expence_employee_cur['sum_p_cur']-$fetch_expence_cur['sum_p_cur']-$total_vehicle_expence_cur)*$fetch['admin_invest_percentage'])/100;?></td>
                                        </tr>	
										<?php
										}
										?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
						
						
						
						
                        <h2 class="m-b-20 header-title" style="color:#EF090D">Vehicle Profit & Loss</h2>
                            <div class="col-sm-12">
                                <div class="m-b-20 table-responsive">
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>Sl. No</th>
                                            <th>Vehicle Name</th>
                                            <th>Vehicle Number</th>
                                            <th>Income</th>
                                            <th>Expense</th>
                                            <th>Profit(+)/Loss(-)</th>
                                        </tr>
                                        </thead>


                                        <tbody>
										<?php
										$sql="select * from tb_vehicle where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and status='1'";
										$res=mysqli_query($con,$sql) or die(mysqli_error($con));
										$i=0;
										while($fetch=mysqli_fetch_array($res))
										{				
										$LISTINGID=$fetch['vehicle_id'];						
										?>
                                        <tr>
                                            <td><?php echo ++$i;?></td>
                                            <td><?php echo $fetch['vehicle_name'];?></td>
                                            <td><?php echo $fetch['vehicle_number'];?></td>
			<?php
			
			$sql_vehicle_expence="select sum(vehicle_expence_ammount) as sum_p_i from tb_vehicle_expence where admin_id='".$_SESSION['admin_session_uid']."' and vehicle_expence_date like '%".$_REQUEST['date_in']."%' and status='1' and IsDel='0' and vehicle_id='".$fetch['vehicle_id']."' and vehicle_expence_income='1'";
			$res_vehicle_expence=mysqli_query($con,$sql_vehicle_expence) or die(mysqli_error($con));
			$fetch_vehicle_expence=mysqli_fetch_array($res_vehicle_expence);
			
			$sql_vehicle_expence1="select sum(vehicle_expence_ammount) as sum_p_e from tb_vehicle_expence where admin_id='".$_SESSION['admin_session_uid']."' and vehicle_expence_date like '%".$_REQUEST['date_in']."%' and status='1' and IsDel='0' and vehicle_id='".$fetch['vehicle_id']."' and vehicle_expence_income='0'";
			$res_vehicle_expence1=mysqli_query($con,$sql_vehicle_expence1) or die(mysqli_error($con));
			$fetch_vehicle_expence1=mysqli_fetch_array($res_vehicle_expence1);
			?>
                                            <td><?php echo $fetch_vehicle_expence['sum_p_i'];?></td>
                                            <td><?php echo $fetch_vehicle_expence1['sum_p_e'];?></td>
                                            <td><?php echo $fetch_vehicle_expence['sum_p_i']-$fetch_vehicle_expence1['sum_p_e'];?></td>
                                        </tr>
										
										<?php
										}
										?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                    </div>
                    <!-- end container -->

                    <?php include("common/footerCopyight.php");?> <!-- end footer -->

                </div>
                <!-- End #page-right-content -->

            </div>
		<?php include("common/footer.php");?>