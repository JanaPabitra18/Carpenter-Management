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
                                <h4 class="m-b-20 header-title">Choose session</h4>
                                <form class="form-horizontal" role="form" method="post" action="<?=basename($_SERVER["SCRIPT_FILENAME"]);?>" enctype="multipart/form-data">
                                <div class="row">
                                     <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label class="col-md-2 control-label">Date From</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="session_start_from" value="<?php if(isset($_REQUEST['session_start_from'])) echo $_REQUEST['session_start_from']; else { echo date('m/d/'); echo date('Y')-1 ; } ?>">
                                                </div>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label class="col-md-2 control-label">Date To</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker" name="session_end" value="<?php if(isset($_REQUEST['session_end'])) echo $_REQUEST['session_end']; else echo date('m/d/Y');?>">
                                                </div>
                                                </div>
                                            </div>
                                     </div>
								</div>
                                <!-- end row -->
								<!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="submitSussion" class="btn btn-custom btn-bordered" value="Submit">&nbsp;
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
                                    <h4 class="m-b-20 header-title">List &nbsp; <a href="vehicle_expence_list_active.php"><input type="button" name="" class="btn btn-danger btn-bordered " value="Make Active"></a></h4>
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>Sl. No</th>
											<th>Date</th>
                                            <th>Ammount</th>
                                            <th>Vehicle Name</th>
                                            <th>Vehicle Income/Expense</th>
                                            <th>Cause</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>


                                        <tbody>
										<?php
										$sql="select * from tb_vehicle_expence where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and status='1' and type='0' and  STR_TO_DATE(vehicle_expence_date, '%m/%d/%Y') between '".$session_start_from."' and  '".$session_end."'";
										$res=mysqli_query($con,$sql) or die(mysqli_error($con));
										$i=0;
										while($fetch=mysqli_fetch_array($res))
										{				
										$LISTINGID=$fetch['vehicle_expence_id'];						
										?>
                                        <tr>
                                            <td><?php echo ++$i;?></td>
											<td><?php echo $fetch['vehicle_expence_date'];?></td>
                                            <td><?php echo $fetch['vehicle_expence_ammount'];?></td>
                                            <td><?php 
											
                                            $sql12="select * from tb_vehicle where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and vehicle_id='".$fetch['vehicle_id']."'";
                                            $res12=mysqli_query($con,$sql12) or die(mysqli_error($con));
                                            $fetch12=mysqli_fetch_array($res12);
											echo $fetch12['vehicle_name'];?></td>
                                            <td><?php if($fetch['vehicle_expence_income']==1) echo "Income"; else echo "Expense";?></td>
                                            <td><?php echo $fetch['vehicle_expence_cause'];?></td>
                                            <td>
<!--Edit-->
<a href="vehicle_expence_edit.php?id=<?php echo $LISTINGID; ?>" style="text-decoration:none"><i class="fa fa-pencil" style="font-size:20px" title="Edit"></i></a> &nbsp; 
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
                    </div>
                    <!-- end container -->

                    <?php include("common/footerCopyight.php");?> <!-- end footer -->

                </div>
                <!-- End #page-right-content -->

            </div>
		<?php include("common/footer.php");?>