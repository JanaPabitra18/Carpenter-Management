		<?php include("common/header.php");?>
        <div class="page-contentbar">
<?php
if(isset($_POST['submitReport']))
header("location:report_sales_month.php?date_in=".$_POST['month_in']."/__/".$_POST['year_in']);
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
                        
                        
     
                        <h2 class="m-b-20 header-title" style="color:#EF090D">Sales Report</h2>
                        <div class="row">
							<div class="col-sm-12">
                                <div class="m-b-20 table-responsive">
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>Sl. No</th>
											<th>Invoice Id</th>
                                            <th>Customer Name</th>
                                            <th>Customer Contact</th>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th>HSN</th>
                                            <th>GST</th>
                                            <th>Unit</th>
                                            <th>Price/Unit</th>
                                            <th>Discount</th>
                                            <th>Total</th>
                                            <th>Date</th>
                                        </tr>
                                        </thead>


                                        <tbody>
										<?php
										$sql="select * from tb_invoice where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and status='1' and invoice_date like '%".$_REQUEST['date_in']."%'";
										$res=mysqli_query($con,$sql) or die(mysqli_error($con));
										$i=0;
										while($fetch=mysqli_fetch_array($res))
										{				
										$LISTINGID=$fetch['invoice_id'];	
											
											$sql_sale="select * from tb_sale where sale_invoice_id='".$fetch['invoice_id']."' and IsDel='0' and status='1'";
											$res_sale=mysqli_query($con,$sql_sale) or die(mysqli_error($con));
											while($fetch_sale=mysqli_fetch_array($res_sale))
											{						
										?>
                                        <tr>
                                            <td><?php echo ++$i;?></td>
											<td><?php echo $fetch['invoice_id'];?></td>
                                            <?php
                                            $sql2="select * from tb_customer where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and customer_id='".$fetch['invoice_customer']."'";
											$res2=mysqli_query($con,$sql2) or die(mysqli_error($con));
											$fetch2=mysqli_fetch_array($res2)
											?>
											<td><?php echo $fetch2['customer_name'];?></td>
											<td><?php echo $fetch2['customer_contact'];?></td>
                                            <?php
                                            $sql_item="select * from tb_item where item_id='".$fetch_sale['sale_item_id']."' and IsDel='0' and status='1'";
											$res_item=mysqli_query($con,$sql_item) or die(mysqli_error($con));
											$fetch_item=mysqli_fetch_array($res_item);
											?>
                                            <td><?php echo $fetch_item['item_name'];?></td>
                                            <td><?php echo $fetch_sale['sale_quantity'];?></td>
                                            <td><?php echo $fetch_sale['sale_item_hsn'];?></td>
                                            <td><?php echo $fetch_sale['sale_item_gst'];?></td>
                                            <?php
                                            $sql_unit="select * from tb_unit where unit_id='".$fetch_sale['sale_unit']."' and IsDel='0' and status='1'";
											$res_unit=mysqli_query($con,$sql_unit) or die(mysqli_error($con));
											$fetch_unit=mysqli_fetch_array($res_unit);
											?>
                                            <td><?php echo $fetch_unit['unit_name'];?></td>
                                            <td><?php echo $fetch_sale['sale_price_unit'];?></td>
                                            <td><?php echo $fetch_sale['sale_discount'];?></td>
                                            <td><?php echo $fetch_sale['sale_total'];?></td>
											<td><?php echo $fetch['invoice_date'];?></td>
                                        </tr>									
										<?php
											}
										}
										?>
                                        </tbody>
                                    </table>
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