		<?php include("common/header.php");?>
        <div class="page-contentbar">
<?php
if(isset($_POST['submitReport']))
header("location:report_stock_month.php?date_in=".$_POST['month_in']."/__/".$_POST['year_in']);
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
                        
                        
                        
<!-- =======================================================Raw Material Stock============================================================== -->
                        <h2 class="m-b-20 header-title" style="color:#EF090D">Raw Material Stock</h2>
                        <?php
						$sql="select * from tb_item where item_for='Raw Material' and status='1' and IsDel='0' and admin_id='".$_SESSION['admin_session_uid']."'";
						$res=mysqli_query($con,$sql) or die(mysqli_error($con));
						while($fetch=mysqli_fetch_array($res))
						{
						//Stock Add
						 if(isset($_REQUEST['date_in']))
                         $sql_bill="select * from tb_bill where admin_id='".$_SESSION['admin_session_uid']."' and bill_date like '%".$_REQUEST['date_in']."%' and status='1' and IsDel='0'";
						 else
                         $sql_bill="select * from tb_bill where admin_id='".$_SESSION['admin_session_uid']."' and bill_date like '%".date('m/d/Y')."%' and status='1' and IsDel='0'";
                         $res_bill=mysqli_query($con,$sql_bill) or die(mysqli_error($con));
						 $sum_raw_add=0;
						 while($fetch_bill=mysqli_fetch_array($res_bill))
						 {
                                    $sql_add="select sum(purchase_quantity) as sum_p from tb_purchase where purchase_item_id='".$fetch['item_id']."' and status='1' and IsDel='0' and purchase_bill_id='".$fetch_bill['bill_id']."'";
                                    $res_add=mysqli_query($con,$sql_add) or die(mysqli_error($con));
									$fetch_add=mysqli_fetch_array($res_add);
									$sum_raw_add+=$fetch_add['sum_p'];
						 }
						 
						 //Cut Stock
						$sum_raw_cut=0;
						if(isset($_REQUEST['date_in']))
                        $sql_cut="select sum(cut_raw_quantity) as sum_c from tb_cut_raw where cut_raw_item='".$fetch['item_id']."' and admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0' and cut_raw_date like '%".$_REQUEST['date_in']."%'";
						else
                        $sql_cut="select sum(cut_raw_quantity) as sum_c from tb_cut_raw where cut_raw_item='".$fetch['item_id']."' and admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0' and cut_raw_date like '%".date('m/d/Y')."%'";
                        $res_cut=mysqli_query($con,$sql_cut) or die(mysqli_error($con));
						$fetch_cut=mysqli_fetch_array($res_cut);
						$sum_raw_cut+=$fetch_cut['sum_c'];
						
						//Available stock on this date
						$available=$sum_raw_add-$sum_raw_cut;
						
						//Available current Stock
                         $sql_bill_cur="select * from tb_bill where admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0'";
                         $res_bill_cur=mysqli_query($con,$sql_bill_cur) or die(mysqli_error($con));
						 $sum_raw_add_cur=0;
						 while($fetch_bill_cur=mysqli_fetch_array($res_bill_cur))
						 {
                                    $sql_add_cur="select sum(purchase_quantity) as sum_p_cur from tb_purchase where purchase_item_id='".$fetch['item_id']."' and status='1' and IsDel='0' and purchase_bill_id='".$fetch_bill_cur['bill_id']."'";
                                    $res_add_cur=mysqli_query($con,$sql_add_cur) or die(mysqli_error($con));
									$fetch_add_cur=mysqli_fetch_array($res_add_cur);
									$sum_raw_add_cur+=$fetch_add_cur['sum_p_cur'];
						 }
						 
						$sum_raw_cut_cur=0;
                        $sql_cut_cur="select sum(cut_raw_quantity) as sum_c_cur from tb_cut_raw where cut_raw_item='".$fetch['item_id']."' and admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0'";
                        $res_cut_cur=mysqli_query($con,$sql_cut_cur) or die(mysqli_error($con));
						$fetch_cut_cur=mysqli_fetch_array($res_cut_cur);
						$sum_raw_cut_cur+=$fetch_cut_cur['sum_c_cur'];
						
						$available_cur=$sum_raw_add_cur-$sum_raw_cut_cur;
						?>
                        <div class="row">
							<div class="col-sm-12">
                                <!-- end row -->
                                <h4 class="m-b-20 header-title" align="center" style="color:green"><?php echo $fetch['item_name'];?></h4>
								<div class="card-box widget-inline">
									<div class="row">
									<?php
									?>
										<div class="col-lg-3 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-primary mdi mdi-access-point-network"></i> <b data-plugin="counterup"><?=$sum_raw_add;?></b></h3>
												<p class="text-muted">Total Stock Add</p>
											</div>
										</div>

										<div class="col-lg-3 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-custom mdi mdi-airplay"></i> <b data-plugin="counterup"><?=$sum_raw_cut;?></b></h3>
												<p class="text-muted">Total Stock Cut</p>
											</div>
										</div>

										<div class="col-lg-3 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-info mdi mdi-black-mesa"></i> <b data-plugin="counterup"><?=$available;?></b></h3>
												<p class="text-muted">Available Stock</p>
											</div>
										</div>
                                        
										<div class="col-lg-3 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-info mdi mdi-black-mesa"></i> <b data-plugin="counterup"><?=$available_cur;?></b></h3>
												<p class="text-muted">Current Available Stock</p>
											</div>
										</div>

									</div>
								</div>
							</div>
						</div>
                        <?php
						}
						?>
                        
                        
                        
<!-- =======================================================Final Stock============================================================== -->
                        <h2 class="m-b-20 header-title" style="color:#EF090D">Final Stock</h2>
                        <?php
						$sql="select * from tb_item where item_for='Final Product' and status='1' and IsDel='0' and admin_id='".$_SESSION['admin_session_uid']."'";
						$res=mysqli_query($con,$sql) or die(mysqli_error($con));
						while($fetch=mysqli_fetch_array($res))
						{
						//Stock Cut
						 if(isset($_REQUEST['date_in']))
                         $sql_invoice="select * from tb_invoice where admin_id='".$_SESSION['admin_session_uid']."' and invoice_date like '%".$_REQUEST['date_in']."%' and status='1' and IsDel='0'";
						 else
                         $sql_invoice="select * from tb_invoice where admin_id='".$_SESSION['admin_session_uid']."' and invoice_date like '%".date('m/d/Y')."%' and status='1' and IsDel='0'";
                         $res_invoice=mysqli_query($con,$sql_invoice) or die(mysqli_error($con));
						 $sum_final_cut=0;
						 while($fetch_invoice=mysqli_fetch_array($res_invoice))
						 {
                                    $sql_cut="select sum(sale_quantity) as sum_p from tb_sale where sale_item_id='".$fetch['item_id']."' and status='1' and IsDel='0' and sale_invoice_id='".$fetch_invoice['invoice_id']."'";
                                    $res_cut=mysqli_query($con,$sql_cut) or die(mysqli_error($con));
									$fetch_cut=mysqli_fetch_array($res_cut);
									$sum_final_cut+=$fetch_cut['sum_p'];
						 }
						 
						 //Add Stock
						$sum_final_add=0;
						if(isset($_REQUEST['date_in']))
                        $sql_add="select sum(stock_quantity) as sum_c from tb_stock where stock_item_id='".$fetch['item_id']."' and admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0' and stock_date like '%".$_REQUEST['date_in']."%'";
						else
                        $sql_add="select sum(stock_quantity) as sum_c from tb_stock where stock_item_id='".$fetch['item_id']."' and admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0' and stock_date like '%".date('m/d/Y')."%'";
                        $res_add=mysqli_query($con,$sql_add) or die(mysqli_error($con));
						$fetch_add=mysqli_fetch_array($res_add);
						$sum_final_add+=$fetch_add['sum_c'];
						
						//Available stock on this date
						$available=$sum_final_add-$sum_final_cut;
						
						//Available current Stock
						$sum_final_add_cur=0;
                        $sql_add_cur="select sum(stock_quantity) as sum_c from tb_stock where stock_item_id='".$fetch['item_id']."' and admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0'";
                        $res_add_cur=mysqli_query($con,$sql_add_cur) or die(mysqli_error($con));
						$fetch_add_cur=mysqli_fetch_array($res_add_cur);
						$sum_final_add_cur+=$fetch_add_cur['sum_c'];
						
                        $sql_invoice_cur="select * from tb_invoice where admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0'";
                        $res_invoice_cur=mysqli_query($con,$sql_invoice_cur) or die(mysqli_error($con));
						$sum_final_cut_cur=0;
						 while($fetch_invoice_cur=mysqli_fetch_array($res_invoice_cur))
						 {
                                    $sql_cut_cur="select sum(sale_quantity) as sum_p from tb_sale where sale_item_id='".$fetch['item_id']."' and status='1' and IsDel='0' and sale_invoice_id='".$fetch_invoice_cur['invoice_id']."'";
                                    $res_cut_cur=mysqli_query($con,$sql_cut_cur) or die(mysqli_error($con));
									$fetch_cut_cur=mysqli_fetch_array($res_cut_cur);
									$sum_final_cut_cur+=$fetch_cut_cur['sum_p'];
						 }
						
						$available_cur=$sum_final_add_cur-$sum_final_cut_cur;
						?>
                        <div class="row">
							<div class="col-sm-12">
                                <!-- end row -->
                                <h4 class="m-b-20 header-title" align="center" style="color:green"><?php echo $fetch['item_name'];?></h4>
								<div class="card-box widget-inline">
									<div class="row">
									<?php
									?>
										<div class="col-lg-3 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-primary mdi mdi-access-point-network"></i> <b data-plugin="counterup"><?=$sum_final_add;?></b></h3>
												<p class="text-muted">Total Stock Add</p>
											</div>
										</div>

										<div class="col-lg-3 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-custom mdi mdi-airplay"></i> <b data-plugin="counterup"><?=$sum_final_cut;?></b></h3>
												<p class="text-muted">Total Stock Cut</p>
											</div>
										</div>

										<div class="col-lg-3 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-info mdi mdi-black-mesa"></i> <b data-plugin="counterup"><?=$available;?></b></h3>
												<p class="text-muted">Available Stock</p>
											</div>
										</div>
                                        
										<div class="col-lg-3 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-info mdi mdi-black-mesa"></i> <b data-plugin="counterup"><?=$available_cur;?></b></h3>
												<p class="text-muted">Current Available Stock</p>
											</div>
										</div>

									</div>
								</div>
							</div>
						</div>
                        <?php
						}
						?>
                    </div>
                    <!-- end container -->

                    <?php include("common/footerCopyight.php");?> <!-- end footer -->

                </div>
                <!-- End #page-right-content -->

            </div>
		<?php include("common/footer.php");?>