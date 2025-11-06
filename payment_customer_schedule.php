		<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['submit_customer_payment_schedule']))
{
	$admin_id=$_SESSION['admin_session_uid'];
	$customer_payment_schedule_date=addslashes($_POST['customer_payment_schedule_date']);
	for($i=0;$i<count($_POST['IsChecked']);$i++)
  	{
		if(isset($_POST['IsChecked'][$i]))
		{
			$customer_payment_schedule_customer_id=$_POST['IsChecked'][$i];
			$insert_sql="INSERT INTO tb_customer_payment_schedule
			(admin_id, customer_payment_schedule_date,customer_payment_schedule_customer_id)
			VALUES 
			('$admin_id','$customer_payment_schedule_date','$customer_payment_schedule_customer_id')";
			$insert_res=mysqli_query($con,$insert_sql) or die(mysqli_error($con));
		}
	}
	header('location:payment_customer_schedule.php?status=success');
	exit;
}
?>
<!--====================================================php Code Section End====================================================================-->
        <div class="page-contentbar">

                <!--left navigation start-->
                <?php include("common/leftSidebar.php");?>
                <!--left navigation end-->

                <!-- START PAGE CONTENT -->
                <div id="page-right-content">

                    <div class="container">							
	
    <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">					
						<div class="row">
                            <div class="col-sm-12">
                                <h4 class="m-b-20 header-title">Create Payment Schedule (Check &#9745; customer from list)</h4>
                                <div class="row">
                                     <div class="col-md-10">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label class="col-md-2 control-label">Select Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="customer_payment_schedule_date" value="<?=date('m/d/Y');?>">
                                                </div>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
													<input type="submit" name="submit_customer_payment_schedule" class="btn btn-custom btn-bordered" value="Submit">
                                                </div>
                                            </div>
                                     </div>
								</div>
								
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
                                    <table id="datatable-buttons" class="table table-striped table-bordered">
                                        <thead>
                                        <tr>
                                            <th>Sl. No</th>
											<th>Name</th>
                                            <th>Contact No</th>
                                            <th>Due Or Advance</th>
                                            <th>Next Date</th>
                                            <th>Get Payment</th>
                                            <th>Payments</th>
                                            <th>Invoices</th>
                                            <th>Status</th>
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
                                            <td>
											<input type="checkbox" name="IsChecked[]" value="<?=$fetch['customer_id'];?>">
											<?php echo ++$i;?> 
											</td>
											<td><?php echo $fetch['customer_name'];?></td>
                                            <td><?php echo $fetch['customer_contact'];?></td>
                                            
    <?php
    $value_amount=0;
	$sql0="select * from tb_invoice where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and invoice_customer=".$fetch['customer_id'];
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
	$sql1="select * from tb_customer_payment where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and customer_id=".$fetch['customer_id'];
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
											<td>
	<?php
	$sql01="select * from tb_customer_payment_schedule where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and customer_payment_schedule_date>='".date('m/d/Y')."' and customer_payment_schedule_customer_id=".$fetch['customer_id'];
    $result01 = mysqli_query($con,$sql01);
	$dates="";
    while($row01 = mysqli_fetch_array($result01))
	{
		if($row01['customer_payment_schedule_date']==date('m/d/Y'))
			$dates.="<p style='color:red;'>Today</p>";
		else
			$dates.="<p style='color:green;'>".$row01['customer_payment_schedule_date']."</p>";
	}
	if(mysqli_num_rows($result01)==0)
		$dates="<p style='color:blue;'>Not Scheduled</p>";
	echo $dates;
	?>										
											</td>
                                            <td><a href="payment_customer_add.php?id=<?=$fetch['customer_id'];?>" target="_blank"><i class="fa fa-inr" style="font-size:20px" title="Pay Now"></i></a></td>
                                            <td><a href="payment_customer_list.php?id=<?=$fetch['customer_id'];?>" target="_blank"><i class="fa fa-inr" style="font-size:20px" title="Payment Details"></i></a></td>
                                            <td><a href="invoice_list.php?id=<?=$fetch['customer_id'];?>" target="_blank"><i class="fa fa-inr" style="font-size:20px" title="Invoice Details"></i></a></td>
                                            <td><?php  if($fetch['status']=='1')echo "Active"; else echo "Inactive";?></td>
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
	</form>
                    </div>
                    <!-- end container -->

                    <?php include("common/footerCopyight.php");?> <!-- end footer -->

                </div>
                <!-- End #page-right-content -->

            </div>
		<?php include("common/footer.php");?>