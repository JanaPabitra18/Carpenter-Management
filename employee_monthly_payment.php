		<?php include("common/header.php");?>
        <div class="page-contentbar">
                <!--left navigation start-->
                <?php include("common/leftSidebar.php");?>
                <!--left navigation end-->

                <!-- START PAGE CONTENT -->
                <div id="page-right-content">

                    <div class="container">
                        
                   <?php
                                        $sql="select * from tb_employee where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and employee_id='".$_REQUEST['employee_monthly_payment_id']."' and status='1'";
										$res=mysqli_query($con,$sql) or die(mysqli_error($con));
										$fetch=mysqli_fetch_array($res);
				   ?>
                        
<!-- =======================================================Icome Report============================================================== -->
                        <h2 class="m-b-20 header-title" style="color:#EF090D">Payment Info (Employee:<?=$fetch['employee_name'];?>), <?php echo date('F',mktime(0,0,0,$_REQUEST['employee_monthly_payment_month'],1));?> <?php echo $_REQUEST['employee_monthly_payment_year'];?></h2>
                        <?php
                         $sql_pay="select sum(employee_payment_amount) as sum_p from tb_employee_payment where admin_id='".$_SESSION['admin_session_uid']."' and employee_id='".$_REQUEST['employee_monthly_payment_id']."' and employee_payment_date like '%".$_REQUEST['employee_monthly_payment_month']."/__/".$_REQUEST['employee_monthly_payment_year']."%' and status='1' and IsDel='0'";
                         $res_pay=mysqli_query($con,$sql_pay) or die(mysqli_error($con));
						 $fetch_pay=mysqli_fetch_array($res_pay);
						?>
                        <div class="row">
							<div class="col-sm-12">
								<div class="card-box widget-inline">
									<div class="row">
									<?php
									?>
										<div class="col-lg-12 col-sm-12">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-primary mdi mdi-access-point-network"></i> <b data-plugin="counterup"><?=$fetch_pay['sum_p'];?></b></h3>
												<p class="text-muted">Total Payment</p>
											</div>
										</div>

									</div>
								</div>
                                
						</div>
                                               
                    </div>
                    <!-- end container -->

                    <?php include("common/footerCopyight.php");?> <!-- end footer -->

                </div>
                <!-- End #page-right-content -->

            </div>
		<?php include("common/footer.php");?>