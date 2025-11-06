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
                                    <h4 class="m-b-20 header-title">List &nbsp; <a href="bill_list_active.php"><input type="button" name="" class="btn btn-danger btn-bordered " value="Make Active"></a></h4>
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>Sl. No</th>
											<th>Bill Id</th>
                                            <th>Supplier Name</th>
                                            <!--<th>Supplier Contact</th>-->
                                            <th>Date</th>
                                            <th>Bill Total</th>
                                            <!--<th>Carrying Cost</th>
                                            <th>Labour Cost</th>
                                            <th>Other Cost</th>-->
                                            <th>Total</th>
                                            <th>Paid</th>
                                            <th>Due/Advance</th>
                                            <th>Remarks</th>
                                            <th>Status</th>
                                            <th>Payment</th>
                                            <th>Return</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>


                                        <tbody>
										<?php
										if(isset($_REQUEST['id']))
										$sql="select * from tb_bill where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and bill_supplier='".$_REQUEST['id']."' and status='1' order by id desc";
										else
										$sql="select * from tb_bill where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and status='1'  order by id desc";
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
											<!--<td><?php echo $fetch2['supplier_contact'];?></td>-->
											<td><?php echo $fetch['bill_date'];?></td>
											
								<?php
								$sql11="select sum(purchase_total) AS BILL_TOTAL from tb_purchase where purchase_bill_id='".$fetch['bill_id']."' and IsDel='0'";
								$res11=mysqli_query($con,$sql11) or die(mysqli_error($con));
								$fetch11=mysqli_fetch_array($res11);
								?>
											<td><?php echo $fetch11['BILL_TOTAL'];?></td>
											<!--<td><?php echo $fetch['bill_carrying_cost'];?></td>
											<td><?php echo $fetch['bill_labour_cost'];?></td>
											<td><?php echo $fetch['bill_other_cost'];?></td>-->
											<td><?php echo $fetch['bill_carrying_cost']+$fetch['bill_labour_cost']+$fetch['bill_other_cost']+$fetch11['BILL_TOTAL'];?></td>
                                            <?php
												$sql3="select sum(supplier_payment_amount) AS PAY_TOTAL from tb_supplier_payment where supplier_payment_bill='".$fetch['bill_id']."' and IsDel='0' and supplier_id='".$fetch['bill_supplier']."'";
												$res3=mysqli_query($con,$sql3) or die(mysqli_error($con));
												$fetch3=mysqli_fetch_array($res3)
											?>
											<td><?php echo $fetch3['PAY_TOTAL'];?></td>
								<?php
								$due_adv=$fetch11['BILL_TOTAL']-$fetch3['PAY_TOTAL'];
								?>
											<td><?php if($due_adv<0){ echo "Advance:".$due_adv*(-1);} else{if($due_adv>0){echo "Due:".$due_adv;} else {echo "Clear";}}?></td>
											 <td><?php echo $fetch['bill_remarks'];?></td>
                                            <td><?php  if($fetch['status']=='1')echo "Active"; else echo "Inactive";?></td>
                                           
                                            <td>
<!--Payment-->
<a href="payment_bill_supplier_add.php?bill_id=<?php echo $LISTINGID; ?>" style="text-decoration:none"><i class="fa fa-inr" style="font-size:20px" title="Payment On Bill"></i></a> &nbsp; 
<!--View-->		
<a href="payment_bill_supplier_list.php?bill_id=<?php echo $LISTINGID; ?>" style="text-decoration:none" target="_blank"><i class="fa fa-info-circle" style="font-size:20px" title="Payment Details"></i></a> &nbsp;
											</td>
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