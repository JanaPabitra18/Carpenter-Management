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
                                <h4 class="m-b-20 header-title">Report Between Two Date</h4>
                                <form class="form-horizontal" role="form" method="post" action="report_purchases_between_date.php" enctype="multipart/form-data">
                                <div class="row">
                                     <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label class="col-md-2 control-label">Date From</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="date_in1" value="<?php if(isset($_REQUEST['date_in1'])) echo $_REQUEST['date_in1']; else echo date('m/d/Y');?>">
                                                </div>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label class="col-md-2 control-label">Date To</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker" name="date_in2" value="<?php if(isset($_REQUEST['date_in2'])) echo $_REQUEST['date_in2']; else echo date('m/d/Y');?>">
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
										$sql="select * from tb_invest where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and status='1' invest_date like '%".$_REQUEST['date_in']."%'";
										$res=mysqli_query($con,$sql) or die(mysqli_error($con));
										$i=0;
										while($fetch=mysqli_fetch_array($res))
										{				
										$LISTINGID=$fetch['invest_id'];						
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
                    <!-- end container -->

                    <?php include("common/footerCopyight.php");?> <!-- end footer -->

                </div>
                <!-- End #page-right-content -->

            </div>
		<?php include("common/footer.php");?>