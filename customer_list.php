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
                                    <table id="datatable-buttons" class="table table-striped table-bordered" style="background-color: gray;color:black;">
                                        <thead>
                                        <tr>
                                            <th>Sl. No</th>
											<th>Name</th>
                                       
                                            <th>Farm Name</th>
                                            <th>Due Or Advance</th>
                                            <th>Get Payment</th>
                                            <th>Payments</th>
                                            <th>Invoices</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>


                                        <tbody>
										<?php
										if(isset($_REQUEST['id']))
                                        $sql="select * from tb_customer where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and customer_id='".$_REQUEST['id']."' and status='1'";
										else
										$sql="select * from tb_customer where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and status='1'";
										$res=mysqli_query($con,$sql) or die(mysqli_error($con));
										$i=0;
										while($fetch=mysqli_fetch_array($res))
										{				
										$LISTINGID=$fetch['customer_id'];						
										?>
                                        <tr>
                                            <td><?php echo ++$i;?></td>
											<td><?php echo $fetch['customer_name'];?></td>
                                            
                                            <td><?php echo $fetch['customer_farm'];?></td>
                                            
    <?php
    $value_amount=0;
	$sql0="select * from tb_invoice where admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0' and invoice_customer=".$fetch['customer_id'];
    $result0 = mysqli_query($con,$sql0);
    while($row0 = mysqli_fetch_array($result0))
	{
		$sql01="select * from tb_sale where IsDel='0' and sale_invoice_id='".$row0['invoice_id']."'";
		$result01 = mysqli_query($con,$sql01);
		while($row01 = mysqli_fetch_array($result01))
		{
			$value_amount+=$row01['sale_total'];
		}
	}
	
	
	$value_pay=0;
	$sql1="select * from tb_customer_payment where admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0' and customer_id=".$fetch['customer_id'];
    $result1 = mysqli_query($con,$sql1);
    while($row1 = mysqli_fetch_array($result1))
	{
		$value_pay+=$row1['customer_payment_amount'];
		
	}
	

	$customer_due_advance = $value_amount-$value_pay;
	?>
                                            <td>
											<?php if($customer_due_advance==0) echo "Clear";
											if($customer_due_advance<0) echo $customer_due_advance*(-1)." Advance";
											if($customer_due_advance>0) echo $customer_due_advance." Due";
											?>
                                            </td>
                                            <td><a href="payment_customer_add.php?id=<?=$fetch['customer_id'];?>" target="_blank"><i class="fa fa-inr" style="font-size:20px" title="Pay Now"></i></a></td>
                                            <td><a href="payment_customer_list.php?id=<?=$fetch['customer_id'];?>" target="_blank"><i class="fa fa-inr" style="font-size:20px" title="Payment Details"></i></a></td>
                                            <td><a href="invoice_list.php?id=<?=$fetch['customer_id'];?>" target="_blank"><i class="fa fa-inr" style="font-size:20px" title="Invoice Details"></i></a></td>
                                            <td><?php  if($fetch['status']=='1')echo "Active"; else echo "Inactive";?></td>
                                            <td>
<!--Edit-->
<a href="customer_edit.php?id=<?php echo $LISTINGID; ?>" style="text-decoration:none"><i class="fa fa-pencil" style="font-size:20px" title="Edit"></i></a> &nbsp; 
<!--View-->												
<i class="fa fa-eye" aria-hidden="true" data-toggle="modal" data-target="#myModal<?php echo $i;?>" style="font-size:20px" title="View"></i>&nbsp; 
<!--delete-->		
<a href="javascript:void(0)" onClick="delete_now(this.id,this.getAttribute('tablename'),this.getAttribute('autofield'))" id="<?php echo $LISTINGID; ?>" tablename="tb_customer" autofield="customer_id" title="Delete"><i class="fa fa-trash" style="font-size:20px"></i></a>		

											</td>
                                        </tr>
										
<!--View Details Start-->
<div id="myModal<?php echo $i;?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Basic Info</h4>
			</div>
			<div class="modal-body">
				<h4>Photo</h4> <img src="uploads/customer_img/<?php echo $fetch['image'];?>" alt="" class="thumb-md img-circle" height="100px" width="100px">
				<h4>Name</h4> <p><?php echo $fetch['customer_name'];?></p>
			</div>
			
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Contact Details</h4>
			</div>
			<div class="modal-body">
				<h4>Phone</h4> <p><?php echo $fetch['customer_contact'];?></p>
				<h4>WhatsApp</h4> <p><?php echo $fetch['customer_contact_wa'];?></p>
				<h4>Email</h4> <p><?php echo $fetch['customer_email'];?></p>
			</div>
			
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Address</h4>
			</div>
			<div class="modal-body">
				<p><?php echo $fetch['customer_address'];?></p>
			</div>
			
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Details</h4>
			</div>
			<div class="modal-body">
				<p><?php echo $fetch['customer_details'];?></p>
			</div>
			
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Extra</h4>
			</div>
			<div class="modal-body">
				<h4>Join Date</h4> <p><?php echo $fetch['date'];?></p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default " data-dismiss="modal">Close</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div>
<!--View Details End-->
										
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