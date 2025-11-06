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
                                    <h4 class="m-b-20 header-title">List &nbsp; <a href="bill_cut_stock_list_active.php"><input type="button" name="" class="btn btn-danger btn-bordered " value="Make Active"></a></h4>
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>Sl. No</th>
                                            <th>Date</th>
                                            <th>Item</th>
                                            <th>Quantity</th>
                                            <th>Unit</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>


                                        <tbody>
										<?php
										$sql="select * from tb_cut_raw where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and status='1' ";
										$res=mysqli_query($con,$sql) or die(mysqli_error($con));
										$i=0;
										while($fetch=mysqli_fetch_array($res))
										{				
										$LISTINGID=$fetch['cut_raw_id'];						
										?>
                                        <tr>
                                            <td><?php echo ++$i;?></td>
											<td><?php echo $fetch['cut_raw_date'];?></td>
                                            <?php
                                            $sql2="select * from tb_item where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and item_id='".$fetch['cut_raw_item']."'";
											$res2=mysqli_query($con,$sql2) or die(mysqli_error($con));
											$fetch2=mysqli_fetch_array($res2)
											?>
											<td><?php echo $fetch2['item_name'];?></td>
											<td><?php echo $fetch['cut_raw_quantity'];?></td>
                                            <?php
                                            $sql3="select * from tb_unit where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and unit_id='".$fetch['cut_raw_unit']."'";
											$res3=mysqli_query($con,$sql3) or die(mysqli_error($con));
											$fetch3=mysqli_fetch_array($res3)
											?>
											<td><?php echo $fetch3['unit_name'];?></td>
                                            <td><?php  if($fetch['status']=='1')echo "Active"; else echo "Inactive";?></td>
                                            <td>
<!--Edit-->
<a href="bill_cut_stock_edit.php?id=<?php echo $LISTINGID; ?>" style="text-decoration:none"><i class="fa fa-pencil" style="font-size:20px" title="Edit"></i></a> &nbsp; 
<!--delete-->		
<a href="javascript:void(0)" onClick="delete_now(this.id,this.getAttribute('tablename'),this.getAttribute('autofield'))" id="<?php echo $LISTINGID; ?>" tablename="tb_cut_raw" autofield="cut_raw_id" title="Delete"><i class="fa fa-trash" style="font-size:20px"></i></a>		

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