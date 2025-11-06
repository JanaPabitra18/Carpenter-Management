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
                                    <h4 class="m-b-20 header-title">List &nbsp; <a href="supplier_list_active.php"><input type="button" name="" class="btn btn-danger btn-bordered " value="Make Active"></a></h4>
                                    <table id="datatable-buttons" class="table table-striped table-bordered" style="
    background-color: orange;color:blue;
">
                                        <thead >
                                        <tr >
                                            <th>Sl. No</th>
											<th>Name</th>
                                            <th>Contact No</th>
                                            <th>Due Or Advance</th>
                                            <th>Pay Now</th>
                                            <th>Payments</th>
                                            <th>Bills</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>


                                        <tbody>
										<?php
										if(isset($_REQUEST['id']))
                                        $sql="select * from tb_supplier where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and supplier_id='".$_REQUEST['id']."' and status='1'";
										else
										$sql="select * from tb_supplier where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and status='1'";
										$res=mysqli_query($con,$sql) or die(mysqli_error($con));
										$i=0;
										while($fetch=mysqli_fetch_array($res))
										{				
										$LISTINGID=$fetch['supplier_id'];						
										?>
                                        <tr>
                                            <td><?php echo ++$i;?></td>
											<td><?php echo $fetch['supplier_name'];?></td>
                                            <td><?php echo $fetch['supplier_contact'];?></td>
                                            
    <?php
    $value_amount=0;
	$sql0="select * from tb_bill where admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0' and bill_supplier=".$fetch['supplier_id'];
    $result0 = mysqli_query($con,$sql0);
    while($row0 = mysqli_fetch_array($result0))
	{
		$sql01="select * from tb_purchase where IsDel='0' and purchase_bill_id='".$row0['bill_id']."'";
		$result01 = mysqli_query($con,$sql01);
		while($row01 = mysqli_fetch_array($result01))
		{
			$value_amount+=$row01['purchase_total'];
		}
	}
	
	$value_pay=0;
	$sql1="select * from tb_supplier_payment where admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0' and supplier_id=".$fetch['supplier_id'];
    $result1 = mysqli_query($con,$sql1);
    while($row1 = mysqli_fetch_array($result1))
	{
		$value_pay+=$row1['supplier_payment_amount'];
	}
	$supplier_due_advance = $value_amount-$value_pay;
	?>
                                            <td>
											<?php if($supplier_due_advance==0) echo "Clear";
											if($supplier_due_advance<0) echo $supplier_due_advance*(-1)." Advance";
											if($supplier_due_advance>0) echo $supplier_due_advance." Due";
											?>
                                            </td>
                                            <td><a href="payment_supplier_add.php?id=<?=$fetch['supplier_id'];?>" target="_blank"><i class="fa fa-inr" style="font-size:20px" title="Pay Now"></i></a></td>
                                            <td><a href="payment_supplier_list.php?id=<?=$fetch['supplier_id'];?>" target="_blank"><i class="fa fa-inr" style="font-size:20px" title="Payment Details"></i></a></td>
                                            <td><a href="bill_list.php?id=<?=$fetch['supplier_id'];?>" target="_blank"><i class="fa fa-inr" style="font-size:20px" title="Bill Details"></i></a></td>
                                            <td><?php  if($fetch['status']=='1')echo "Active"; else echo "Inactive";?></td>
                                            <td>
<!--Edit-->
<a href="supplier_edit.php?id=<?php echo $LISTINGID; ?>" style="text-decoration:none"><i class="fa fa-pencil" style="font-size:20px" title="Edit"></i></a> &nbsp; 
<!--View-->												
<i class="fa fa-eye" aria-hidden="true" data-toggle="modal" data-target="#myModal<?php echo $i;?>" style="font-size:20px" title="View"></i>&nbsp; 
<!--delete-->		
<a href="javascript:void(0)" onClick="delete_now(this.id,this.getAttribute('tablename'),this.getAttribute('autofield'))" id="<?php echo $LISTINGID; ?>" tablename="tb_supplier" autofield="supplier_id" title="Delete"><i class="fa fa-trash" style="font-size:20px"></i></a>		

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
				<h4>Photo</h4> <img src="uploads/supplier_img/<?php echo $fetch['image'];?>" alt="" class="thumb-md img-circle" height="100px" width="100px">
				<h4>Name</h4> <p><?php echo $fetch['supplier_name'];?></p>
			</div>
			
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Contact Details</h4>
			</div>
			<div class="modal-body">
				<h4>Phone</h4> <p><?php echo $fetch['supplier_contact'];?></p>
				<h4>Email</h4> <p><?php echo $fetch['supplier_email'];?></p>
			</div>
			
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Address</h4>
			</div>
			<div class="modal-body">
				<p><?php echo $fetch['supplier_address'];?></p>
			</div>
			
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Details</h4>
			</div>
			<div class="modal-body">
				<p><?php echo $fetch['supplier_details'];?></p>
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