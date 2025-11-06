		<?php include("common/header.php");?>
        <div class="page-contentbar">

                <!--left navigation start-->
                <?php include("common/leftSidebar.php");?>
                <!--left navigation end-->

                <!-- START PAGE CONTENT -->
                <div id="page-right-content">

                    <div class="container">
						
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
                                    <h4 class="m-b-20 header-title">List &nbsp; <a href="customer_list_active.php"><input type="button" name="" class="btn btn-danger btn-bordered " value="Make Active"></a></h4>
                                    <table id="datatable-buttons" class="table table-striped table-bordered" style="
    background-color: gray;color:black;
">
                                        <thead>
                                        <tr>
                                            <th>Sl. No</th>
											<th>Name</th>
                                            <th>Contact No</th>
                                            <th>Email</th>
                                            <th>Invest Amount</th>
                                            <th>Status</th>
                                            <th>Action</th>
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
                                            <td><?php echo $fetch['admin_email'];?></td>
                                            <td>&#8377; 
												<?php 
												$sql11="select sum(invest_ammount) as TOTAL from tb_invest where IsDel='0' and invest_partner='".$fetch['admin_id']."'";
												$res11=mysqli_query($con,$sql11) or die(mysqli_error($con));
												$fetch11=mysqli_fetch_array($res11);
												echo empty($fetch11['TOTAL'])?0:$fetch11['TOTAL'];
												?>
											</td>
                                            <td><?php  if($fetch['status']=='1')echo "Active"; else echo "Inactive";?></td>
                                            <td><a href="my_profile_edit.php?admin_id=<?php echo $fetch['admin_id'];?>">EDIT</a></td>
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