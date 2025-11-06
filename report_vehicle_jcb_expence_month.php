		<?php include("common/header.php");?>
        <div class="page-contentbar">

<?php
if(isset($_POST['submitReport']))
header("location:report_vehicle_jcb_expence_month.php?date_in=".$_POST['month_in']."/__/".$_POST['year_in']);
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
                                                <div class="col-md-12">
                                                <label>Select Vehicle</label>
                                                    <select class="form-control select2" name="vehicle_id">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql12="select * from tb_vehicle where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and type='1'";
                                                        $res12=mysqli_query($con,$sql12) or die(mysqli_error($con));
                                                        while($fetch12=mysqli_fetch_array($res12))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch12['vehicle_id'];?>" <?php if(isset($_REQUEST['vehicle_id'])){if($fetch12['vehicle_id']==$_REQUEST['vehicle_id']) echo "selected";}?>><?php echo $fetch12['vehicle_name'];?></option>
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
						
						
						
                        <div class="row p-t-50">
							<?php if(isset($_REQUEST['status']) && $_REQUEST['status']=="successEdit") {?>
                            <div class="alert alert-success alert-white alert-dismissible fade in" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                <strong>Well done!</strong> You have successfully update info.
                            </div>
                            <?php } ?>
                            <?php if(isset($_REQUEST['status']) && $_REQUEST['status']=="success") {?>
                            <div class="alert alert-success alert-white alert-dismissible fade in" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                <strong>Well done!</strong> You have successfully add Info.
                            </div>
                            <?php } ?>
                            <div class="col-sm-12">
                                <div class="m-b-20 table-responsive">
                                    <h4 class="m-b-20 header-title">List &nbsp; <a href="vehicle_jcb_expence_list_active.php"><input type="button" name="" class="btn btn-danger btn-bordered " value="Make Active"></a></h4>
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>Sl. No</th>
											<th>Date</th>
                                            <th>Vehicle Name</th>
                                            <th>Hour</th>
                                            <th>Rate/Hour</th>
                                            <th>Ammount</th>
                                            <th>Vehicle Income/Expense</th>
                                            <th>Cause</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>


                                        <tbody>
										<?php
										if(isset($_REQUEST['vehicle_id'])and !empty($_REQUEST['vehicle_id']))
										$sql="select * from tb_vehicle_expence where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and status='1' and type='1' and vehicle_expence_date like '%".$_REQUEST['date_in']."%' and vehicle_id='".$_REQUEST['vehicle_id']."'";
										else
										$sql="select * from tb_vehicle_expence where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and status='1' and type='1' and vehicle_expence_date like '%".$_REQUEST['date_in']."%'";
											
										$res=mysqli_query($con,$sql) or die(mysqli_error($con));
										$i=0;
											$hour=0;
											$amount=0;
										while($fetch=mysqli_fetch_array($res))
										{				
										$LISTINGID=$fetch['vehicle_expence_id'];
											$hour+=$fetch['vehicle_expence_hour'];
											$amount+=$fetch['vehicle_expence_ammount'];						
										?>
                                        <tr>
                                            <td><?php echo ++$i;?></td>
											<td><?php echo $fetch['vehicle_expence_date'];?></td>
                                            <td><?php 
											
                                            $sql12="select * from tb_vehicle where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and vehicle_id='".$fetch['vehicle_id']."'";
                                            $res12=mysqli_query($con,$sql12) or die(mysqli_error($con));
                                            $fetch12=mysqli_fetch_array($res12);
											echo $fetch12['vehicle_name'];?></td>
                                            <td><?php echo $fetch['vehicle_expence_hour'];?></td>
                                            <td><?php echo $fetch['vehicle_expence_hour_price'];?></td>
                                            <td><?php echo $fetch['vehicle_expence_ammount'];?></td>
                                            <td><?php if($fetch['vehicle_expence_income']==1) echo "Income"; else echo "Expense";?></td>
                                            <td><?php echo $fetch['vehicle_expence_cause'];?></td>
                                            <td>
<!--Edit-->
<a href="vehicle_jcb_expence_edit.php?id=<?php echo $LISTINGID; ?>" style="text-decoration:none"><i class="fa fa-pencil" style="font-size:20px" title="Edit"></i></a> &nbsp; 
<!--delete-->		
<a href="javascript:void(0)" onClick="delete_now(this.id,this.getAttribute('tablename'),this.getAttribute('autofield'))" id="<?php echo $LISTINGID; ?>" tablename="tb_vehicle_expence" autofield="vehicle_expence_id" title="Delete"><i class="fa fa-trash" style="font-size:20px"></i></a>		

											</td>
                                        </tr>
										
										<?php
										}
										?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->
								<h4 class="m-b-20 header-title" align="center" style="color:green"> Total </h4>
								<div class="card-box widget-inline">
									<div class="row">
									<?php
									?>
										<div class="col-lg-6 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-primary mdi mdi-access-point-network"></i> <b data-plugin="counterup"><?=$hour;?></b></h3>
												<p class="text-muted">Hour</p>
											</div>
										</div>

										<div class="col-lg-6 col-sm-6">
											<div class="widget-inline-box text-center">
												<h3 class="m-t-10"><i class="text-custom mdi mdi-airplay"></i> <b data-plugin="counterup"><?=$amount;?></b></h3>
												<p class="text-muted">Amount</p>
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