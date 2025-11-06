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
								<?php if(isset($_REQUEST['id'])){?>
								<input type="hidden" value="<?=$_REQUEST['id'];?>" name="id">
								<?php } ?>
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
                                    <h4 class="m-b-20 header-title">List &nbsp; <a href="invoice_list_active.php"><input type="button" name="" class="btn btn-danger btn-bordered " value="Make Active"></a></h4>
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>Sl. No</th>
											<th>Invoice Id</th>
                                            <th>Customer Name</th>
                                            <th>Customer Contact</th>
                                            <th>Date</th>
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
										$sql="select * from tb_invoice where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and invoice_customer='".$_REQUEST['id']."' and status='1' and  STR_TO_DATE(invoice_date, '%m/%d/%Y') between '".$session_start_from."' and  '".$session_end."' order by id desc";
										else
										$sql="select * from tb_invoice where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and status='1' and STR_TO_DATE(invoice_date, '%m/%d/%Y') between '".$session_start_from."' and  '".$session_end."' order by id desc";
										$res=mysqli_query($con,$sql) or die(mysqli_error($con));
										$i=0;
										while($fetch=mysqli_fetch_array($res))
										{				
										$LISTINGID=$fetch['invoice_id'];						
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
											<td><?php echo $fetch['invoice_date'];?></td>
											
								<?php
								$sql11="select sum(sale_total) AS INVOICE_TOTAL from tb_sale where sale_invoice_id='".$fetch['invoice_id']."' and IsDel='0'";
								$res11=mysqli_query($con,$sql11) or die(mysqli_error($con));
								$fetch11=mysqli_fetch_array($res11);
								?>
											<td><?php echo $fetch11['INVOICE_TOTAL'];?></td>
                                            <?php
												$sql3="select sum(customer_payment_amount) AS PAY_TOTAL from tb_customer_payment where customer_payment_invoice='".$fetch['invoice_id']."' and IsDel='0' and customer_id='".$fetch['invoice_customer']."'";
												$res3=mysqli_query($con,$sql3) or die(mysqli_error($con));
												$fetch3=mysqli_fetch_array($res3);
											?>
											<td><?php echo $fetch3['PAY_TOTAL'];?></td>
								<?php
								$due_adv=$fetch11['INVOICE_TOTAL']-$fetch3['PAY_TOTAL'];
								?>
								
											<td><?php if($due_adv<0){ echo "Advance:".$due_adv*(-1);} else{if($due_adv>0){echo "Due:".$due_adv;} else {echo "Clear";}}?></td>
                                            <td><?php echo $fetch['invoice_remarks'];?></td>
                                            <td><?php  if($fetch['status']=='1')echo "Active"; else echo "Inactive";?></td>
                                            
                                            <td>
<!--Return-->
<a href="payment_invoice_customer_add.php?invoice_id=<?php echo $LISTINGID; ?>" style="text-decoration:none"><i class="fa fa-inr" style="font-size:20px" title="Pay On Invoice"></i></a> &nbsp; 
<!--View-->		
<a href="payment_invoice_customer_list.php?invoice_id=<?php echo $LISTINGID; ?>" style="text-decoration:none" target="_blank"><i class="fa fa-info-circle" style="font-size:20px" title="Payment Details"></i></a> &nbsp;
											</td>
                                            <td>
<!--Pay-->
<a href="invoice_return.php?id=<?php echo $LISTINGID; ?>" style="text-decoration:none"><i class="fa fa-undo" style="font-size:20px" title="Sales Return"></i></a> &nbsp; 
<!--View-->		
<a href="invoice_return_details.php?id=<?php echo $LISTINGID; ?>" style="text-decoration:none" target="_blank"><i class="fa fa-info-circle" style="font-size:20px" title="Return Details"></i></a> &nbsp;
											</td>
                                            <td>
											
<!--Edit-->
<a href="invoice_edit.php?id=<?php echo $LISTINGID; ?>" style="text-decoration:none"><i class="fa fa-pencil" style="font-size:20px" title="Edit"></i></a> &nbsp; 
<!--View-->		
<a href="invoice_view.php?id=<?php echo $LISTINGID; ?>" style="text-decoration:none" target="_blank"><i class="fa fa-eye" style="font-size:20px" title="View"></i></a> &nbsp;
<!--delete-->		
<a href="javascript:void(0)" onClick="delete_now(this.id,this.getAttribute('tablename'),this.getAttribute('autofield'))" id="<?php echo $LISTINGID; ?>" tablename="tb_invoice" autofield="invoice_id" title="Delete"><i class="fa fa-trash" style="font-size:20px"></i></a>		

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