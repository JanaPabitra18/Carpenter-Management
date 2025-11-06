		<?php include("common/header.php");?>
        <div class="page-contentbar">
<?php
if(isset($_POST['submitReport']))
header("location:report_partner_month.php?date_in=".$_POST['month_in']."/__/".$_POST['year_in']."&partner_id=".$_POST['partner_id']);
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
									<div class="col-md-12">
										 <div class="form-group">
                                                <label class="col-md-2 control-label">Select Partner</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" name="partner_id">
                                                        <option value="">Select</option>
                                                        
														<?php
                                                        $sql="select * from tb_admin where IsDel='0'";
                                                        $res=mysqli_query($con,$sql) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch=mysqli_fetch_array($res))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch['admin_id'];?>" <?php if(isset($_REQUEST['partner_id']) and $fetch['admin_id']==$_REQUEST['partner_id']) echo "selected"; ?> ><?php echo $fetch['admin_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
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
                        
                        
     
                        <h2 class="m-b-20 header-title" style="color:#EF090D">Invest Report</h2>
                        <div class="row">
							<div class="col-sm-12">
                                <div class="m-b-20 table-responsive">
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>Sl. No</th>
											<th>Partner</th>
											<th>Date</th>
                                            <th>Ammount</th>
                                            <th>Cause</th>
                                        </tr>
                                        </thead>


                                        <tbody>
										<?php
										if(isset($_REQUEST['partner_id']))
											$sql="select * from tb_invest where admin_id='".$_SESSION['admin_session_uid']."' and invest_partner='".$_REQUEST['partner_id']."' and IsDel='0' and status='1' and invest_date like '%".$_REQUEST['date_in']."%'";
										else
											$sql="select * from tb_invest where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and status='1' and invest_date like '%".$_REQUEST['date_in']."%'";
										$res=mysqli_query($con,$sql) or die(mysqli_error($con));
										$i=0;
										$invest=0;
										while($fetch=mysqli_fetch_array($res))
										{				
										$LISTINGID=$fetch['invest_id'];		
										$invest+=$fetch['invest_ammount'];				
										?>
                                        <tr>
                                            <td><?php echo ++$i;?></td>
											<td>
												<?php 
													$sql1="select * from tb_admin where IsDel='0' and admin_id='".$fetch['invest_partner']."'";
													$res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
													$fetch1=mysqli_fetch_array($res1);
													echo $fetch1['admin_name'];
												?>
											</td>
											<td><?php echo $fetch['invest_date'];?></td>
                                            <td><?php echo $fetch['invest_ammount'];?></td>
                                            <td><?php echo $fetch['invest_cause'];?></td>
                                        </tr>
										
										<?php
										}
										?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
						</div>
						
						
						
						
						
						
						
						
						
                        
                        
                        <h2 class="m-b-20 header-title" style="color:#EF090D">Earning Report</h2>
                        <div class="row">
							<div class="col-sm-12">
                                <div class="m-b-20 table-responsive">
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>Sl. No</th>
                                            <th>Partner</th>
                                            <th>Customer Name</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>On Invoice</th>
                                            <th>Remarks</th>
                                        </tr>
                                        </thead>


                                        <tbody>
										<?php
										if(isset($_REQUEST['partner_id']))
											$sql="select * from tb_customer_payment where admin_id='".$_SESSION['admin_session_uid']."' and customer_payment_partner='".$_REQUEST['partner_id']."' and IsDel='0' and status='1' and customer_payment_date like '%".$_REQUEST['date_in']."%'";
										else
											$sql="select * from tb_customer_payment where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and status='1' and customer_payment_date like '%".$_REQUEST['date_in']."%'";
										$res=mysqli_query($con,$sql) or die(mysqli_error($con));
										$i=0;
											$income=0;
										while($fetch=mysqli_fetch_array($res))
										{				
										$LISTINGID=$fetch['customer_payment_id'];	
											$income+= $fetch['customer_payment_amount'];					
										?>
                                        <tr>
                                            <td><?php echo ++$i;?></td>
                                            <?php
                                            $sql2="select * from tb_customer where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and customer_id='".$fetch['customer_id']."'";
											$res2=mysqli_query($con,$sql2) or die(mysqli_error($con));
											$fetch2=mysqli_fetch_array($res2)
											?>
											<td><?php echo $fetch2['customer_name'];?></td>
											<td>
												<?php 
													$sql1="select * from tb_admin where IsDel='0' and admin_id='".$fetch['customer_payment_partner']."'";
													$res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
													$fetch1=mysqli_fetch_array($res1);
													echo $fetch1['admin_name'];
												?>
											</td>
											<td><?php echo $fetch['customer_payment_date'];?></td>
											<td><?php echo $fetch['customer_payment_amount'];?></td>
											<td><?php if($fetch['IsInvoice']==1)echo $fetch['customer_payment_invoice']; else echo "Not On Invoice";?></td>
											<td><?php echo $fetch['customer_payment_remark'];?></td>
                                        </tr>									
										<?php
										}
										?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
						</div>
                    </div>
                    <!-- end container -->
					
					
					
					
                    <h4 class="m-b-20 header-title" align="center" style="color:green">Over All Report</h4>
					<div class="card-box widget-inline">
									<div class="row">
										<div class="col-lg-4 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-primary mdi mdi-access-point-network"></i> <b data-plugin="counterup"><?=$invest;?></b></h3>
												<p class="text-muted">Total Invest</p>
											</div>
										</div>

										<div class="col-lg-4 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-custom mdi mdi-airplay"></i> <b data-plugin="counterup"><?=$income;?></b></h3>
												<p class="text-muted">Total Income</p>
											</div>
										</div>

										<div class="col-lg-4 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-custom mdi mdi-airplay"></i> <b data-plugin="counterup"><?=$income-$invest;?></b></h3>
												<p class="text-muted">Total Profit(+) & Loss(-)</p>
											</div>
										</div>

									</div>
								</div>

                    <?php include("common/footerCopyight.php");?> <!-- end footer -->

                </div>
                <!-- End #page-right-content -->

            </div>
		<?php include("common/footer.php");?>