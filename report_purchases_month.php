		<?php include("common/header.php");?>
        <div class="page-contentbar">
<?php
if(isset($_POST['submitReport']))
header("location:report_purchases_month.php?date_in=".$_POST['month_in']."/__/".$_POST['year_in']);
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
                        
                        
     
                        <h2 class="m-b-20 header-title" style="color:#EF090D">Purchase Report</h2>
                        <div class="row">
							<div class="col-sm-12">
                                <div class="m-b-20 table-responsive">
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>Sl. No</th>
											<th>Invoice Id</th>
                                            <th>Supplier Name</th>
                                            <th>Supplier Contact</th>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th>Unit</th>
                                            <th>Price/Unit</th>
                                            <th>Labour Cost</th>
                                            <th>Discount</th>
                                            <th>Total</th>
                                            <th>Date</th>
                                        </tr>
                                        </thead>


                                        <tbody>
										<?php
										$sql="select * from tb_bill where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and status='1' and bill_date like '%".$_REQUEST['date_in']."%'";
										$res=mysqli_query($con,$sql) or die(mysqli_error($con));
										$i=0;
										while($fetch=mysqli_fetch_array($res))
										{				
										$LISTINGID=$fetch['bill_id'];	
											
											$sql_purchase="select * from tb_purchase where purchase_bill_id='".$fetch['bill_id']."' and IsDel='0' and status='1'";
											$res_purchase=mysqli_query($con,$sql_purchase) or die(mysqli_error($con));
											while($fetch_purchase=mysqli_fetch_array($res_purchase))
											{						
										?>
                                        <tr>
                                            <td><?php echo ++$i;?></td>
											<td><?php echo $fetch['bill_id'];?></td>
                                            <?php
                                            $sql2="select * from tb_supplier where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and supplier_id='".$fetch['bill_supplier']."'";
											$res2=mysqli_query($con,$sql2) or die(mysqli_error($con));
											$fetch2=mysqli_fetch_array($res2)
											?>
											<td><?php echo $fetch2['supplier_name'];?></td>
											<td><?php echo $fetch2['supplier_contact'];?></td>
                                            <?php
                                            $sql_item="select * from tb_item where item_id='".$fetch_purchase['purchase_item_id']."' and IsDel='0' and status='1'";
											$res_item=mysqli_query($con,$sql_item) or die(mysqli_error($con));
											$fetch_item=mysqli_fetch_array($res_item);
											?>
                                            <td><?php echo $fetch_item['item_name'];?></td>
                                            <td><?php echo $fetch_purchase['purchase_quantity'];?></td>
                                            <?php
                                            $sql_unit="select * from tb_unit where unit_id='".$fetch_purchase['purchase_unit']."' and IsDel='0' and status='1'";
											$res_unit=mysqli_query($con,$sql_unit) or die(mysqli_error($con));
											$fetch_unit=mysqli_fetch_array($res_unit);
											?>
                                            <td><?php echo $fetch_unit['unit_name'];?></td>
                                            <td><?php echo $fetch_purchase['purchase_price_unit'];?></td>
                                            <td><?php echo $fetch_purchase['purchase_labour_cost'];?></td>
                                            <td><?php echo $fetch_purchase['purchase_discount'];?></td>
                                            <td><?php echo $fetch_purchase['purchase_total'];?></td>
											<td><?php echo $fetch['bill_date'];?></td>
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