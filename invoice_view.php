<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
$sql21="SELECT * FROM tb_invoice WHERE admin_id='".$_SESSION['admin_session_uid']."' and invoice_id='".$_REQUEST['id']."' and IsDel='0'";
$res21=mysqli_query($con,$sql21) or die(mysqli_error($con));
$fetch21=mysqli_fetch_array($res21);
?>
<!--====================================================php Code Section End====================================================================-->
            <!-- Page content start -->
            <div class="page-contentbar">

                <!--left navigation start-->
                <?php include("common/leftSidebar.php");?>
                <!--left navigation end-->

                <!-- START PAGE CONTENT -->
                <div id="page-right-content">

                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="panel-body">
                                    <div class="clearfix">
                                        <div class="pull-left">
                                            <img src="logo/<?php echo $site_details['site_logo'];?>" alt="" height="40">
                                        </div>
                                        <div class="pull-right">
                                            <h3 class="m-0">Invoice</h3>
                                        </div>
                                    </div>
<?php
 $sql1="select * from tb_customer where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and customer_id='".$fetch21['invoice_customer']."'";
 $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
 $fetch1=mysqli_fetch_array($res1);
 ?>

                                    <div class="row">
                                        <div class="col-sm-6 col-xs-6">
                                            <div class="pull-left m-t-30">
                                                <p><b>Hello, <?php echo $fetch1['customer_name'];?></b></p>
                                                <p class="text-muted">Thanks a lot because you keep purchasing our products. Our company
                                                    promises to provide high quality products for you as well as outstanding
                                                    customer service for every transaction. </p>
                                            </div>

                                        </div><!-- end col -->
                                        <div class="col-sm-3 col-sm-offset-3 col-xs-4 col-xs-offset-2">
                                            <div class="m-t-30 pull-right">
                                                <p><small><strong>Order Date: </strong></small> <?php echo $fetch21['invoice_date'];?></p>
                                                <!--<p><small><strong>Order Status: </strong></small> <span class="label label-success">Paid</span></p>-->
                                                <p><small><strong>Order ID: </strong></small> #<?php echo $fetch21['invoice_id'];?></p>
                                            </div>
                                        </div><!-- end col -->
                                    </div>
                                    <!-- end row -->

                                    <div class="row m-t-30">
                                        <div class="col-xs-6">
                                            <h5>Billing Address</h5>

                                            <address class="line-h-24">
                                               <?php echo $fetch1['customer_name'];?><br>
                                                <?php echo $fetch1['customer_address'];?><br>
                                                <abbr title="Phone">P:</abbr> <?php echo $fetch1['customer_contact'];?>
                                            </address>

                                        </div>

                                        <div class="col-xs-6">
                                            <h5>Shipping Address</h5>

                                            <address class="line-h-24">
                                                <?php echo $fetch1['customer_name'];?><br>
                                                <?php echo $fetch1['customer_address'];?><br>
                                                <abbr title="Phone">P:</abbr> <?php echo $fetch1['customer_contact'];?>
                                            </address>

                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive">
                                                <table class="table m-t-30">
                                                    <thead>
                                                        <tr><th>#</th>
                                                        <th>Item</th>
                                                        <th>HSN NUmber</th>
                                                        <th>GST (%)</th>
                                                        <th>Quantity</th>
                                                        <th>Unit Cost</th>
                                                        <th>Discount</th>
                                                        <th class="text-right">Total</th>
                                                    </tr></thead>
                                                    <tbody>
								<?php
								$sql="select * from tb_sale where sale_invoice_id='".$fetch21['invoice_id']."' and IsDel='0'";
								$res=mysqli_query($con,$sql) or die(mysqli_error($con));
								$i=0;
								$s=0;
								while($fetch=mysqli_fetch_array($res))
								{				
								$LISTINGID=$fetch['sale_id'];	
                                $sql1="select * from tb_item where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and item_id='".$fetch['sale_item_id']."'";
                                $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));	
								$fetch1=mysqli_fetch_array($res1);	
                                $sql2="select * from tb_unit where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and unit_id='".$fetch['sale_unit']."'";
                                $res2=mysqli_query($con,$sql2) or die(mysqli_error($con));	
								$fetch2=mysqli_fetch_array($res2);	
								$s+=$fetch['sale_total'];	
								?>
                                                        <tr>
                                                            <td><?=++$i; ?></td>
                                                            <td>
                                                                <b><?php echo $fetch1['item_name'];?></b> 
                                                            </td>
                                                            <td><?php echo $fetch['sale_item_hsn'];?></td>
                                                            <td><?php echo $fetch21['invoice_gst'];?></td>
                                                            <td><?php echo $fetch['sale_quantity'];?> <?php echo $fetch2['unit_name'];?></td>
                                                            <td>&#8377; <?php echo $fetch['sale_price_unit'];?></td>
                                                            <td>&#8377; <?php echo $fetch['sale_discount'];?></td>
                                                            <td class="text-right">&#8377; <?php echo $fetch['sale_total'];?></td>
                                                        </tr>
                                
                                <?php
								}
								?>

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 col-sm-6 col-xs-6">
                                            <div class="clearfix p-t-50">
                                                <h5 class="text-muted">Notes:</h5>

                                                <small>
                                                    All accounts are to be paid within 7 days from receipt of
                                                    invoice. To be paid by cheque or credit card or direct payment
                                                    online. If account is not paid within 7 days the credits details
                                                    supplied as confirmation of work undertaken will be charged the
                                                    agreed quoted fee noted above.
                                                </small>
                                            </div>

                                        </div>
 
                                            <?php
														$sql3="select * from tb_customer_payment where customer_payment_invoice='".$fetch21['invoice_id']."' and IsDel='0' and customer_id='".$fetch21['invoice_customer']."'";
														$res3=mysqli_query($con,$sql3) or die(mysqli_error($con));
														$fetch3=mysqli_fetch_array($res3)
														?>
<?php

	$value_amount=0;
	$sql0="select * from tb_invoice where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and invoice_customer=".$fetch21['invoice_customer'];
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
	$sql1="select * from tb_customer_payment where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and customer_id='".$fetch21['invoice_customer']."'";
    $result1 = mysqli_query($con,$sql1);
    while($row1 = mysqli_fetch_array($result1))
	{
		$value_pay+=$row1['customer_payment_amount'];
	}
	
        $customer_due_advance = $value_amount-$value_pay;
		$prev_due_advance=($value_amount-$s)-($value_pay-$fetch3['customer_payment_amount']);
?>

                                        <div class="col-md-3 col-sm-6 col-xs-6 col-md-offset-3">
                                            <div class="pull-right">
                                                <p><b>Sub-total:</b> &#8377; <?=$s;?> INR</p>
                                                
                                                <p><b><?php //Previous Due or advance
												if($prev_due_advance<0){ echo "Previous Advance : &#8377;".$prev_due_advance*(-1);}
												if($prev_due_advance>0)
												{ echo "Previous Due : &#8377;".$prev_due_advance;}
												?></b></p>
                                                <h3>Total : &#8377; <?=$s+$prev_due_advance;?> </h3>
                                                <p><b>Paid Now:</b> &#8377; <?=$fetch3['customer_payment_amount'];?> </p>
                                                <p><b><?php //Now Due or advance
												if($customer_due_advance<0){ echo "Advance : &#8377;".$customer_due_advance*(-1);}
												if($customer_due_advance>0)
												{ echo "Due : &#8377;".$customer_due_advance;}
												?></b></p>
                                                
                                            </div>
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>

                                    <div class="hidden-print m-t-30 m-b-30">
                                        <div class="text-right">
                                            <a href="javascript:window.print()" class="btn btn-dark waves-effect waves-light"><i class="fa fa-print"></i></a>
                                            <a href="invoice_list.php?status=success" class="btn btn-success waves-effect waves-light">Submit</a>
                                        </div>
                                    </div>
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
            <!-- end .page-contentbar -->


		<?php include("common/footer.php");?>