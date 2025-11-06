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
                                    <h4 class="m-b-20 header-title">List</h4>
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>Sl. No</th>
											<th>Bill Id</th>
                                            <th>Supplier Name</th>
                                            <th>Supplier Contact</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Return</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>


                                        <tbody>
										<?php
										if(isset($_REQUEST['id']))
										$sql="select * from tb_bill where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and bill_supplier='".$_REQUEST['id']."' and status='0'";
										else
										$sql="select * from tb_bill where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and status='0'";
										$res=mysqli_query($con,$sql) or die(mysqli_error($con));
										$i=0;
										while($fetch=mysqli_fetch_array($res))
										{				
										$LISTINGID=$fetch['bill_id'];						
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
											<td><?php echo $fetch['bill_date'];?></td>
                                            <td><?php  if($fetch['status']=='1')echo "Active"; else echo "Inactive";?></td>
                                            <td>
<!--Return-->
<a href="bill_return.php?id=<?php echo $LISTINGID; ?>" style="text-decoration:none"><i class="fa fa-undo" style="font-size:20px" title="Purchase Return"></i></a> &nbsp; 
<!--View-->		
<a href="bill_return_details.php?id=<?php echo $LISTINGID; ?>" style="text-decoration:none" target="_blank"><i class="fa fa-info-circle" style="font-size:20px" title="Return Details"></i></a> &nbsp;
											</td>
                                            <td>
<!--Edit-->
<a href="bill_edit.php?id=<?php echo $LISTINGID; ?>" style="text-decoration:none"><i class="fa fa-pencil" style="font-size:20px" title="Edit"></i></a> &nbsp; 
<!--View-->		
<a href="bill_view.php?id=<?php echo $LISTINGID; ?>" style="text-decoration:none" target="_blank"><i class="fa fa-eye" style="font-size:20px" title="View"></i></a> &nbsp;
<!--delete-->		
<a href="javascript:void(0)" onClick="delete_now(this.id,this.getAttribute('tablename'),this.getAttribute('autofield'))" id="<?php echo $LISTINGID; ?>" tablename="tb_bill" autofield="bill_id" title="Delete"><i class="fa fa-trash" style="font-size:20px"></i></a>		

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