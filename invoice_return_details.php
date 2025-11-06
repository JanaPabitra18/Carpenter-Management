<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
$sql="SELECT * FROM tb_invoice WHERE admin_id='".$_SESSION['admin_session_uid']."' and invoice_id='".$_REQUEST['id']."' and IsDel='0'";
$res=mysqli_query($con,$sql) or die(mysqli_error($con));
$fetch=mysqli_fetch_array($res);
?>
<!--====================================================php Code Section End====================================================================-->
        <div class="page-contentbar">

                <!--left navigation start-->
                <?php include("common/leftSidebar.php");?>
                <!--left navigation end-->

                <!-- START PAGE CONTENT -->
                <div id="page-right-content">

                    <div class="container">
                        <div class="row">
                            <div class="col-sm-12">
                                <h4 class="m-b-20 header-title">Sales Return Details</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->

                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Select Customer</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" onChange="getCustomerDetails(this.value)" name="invoice_customer" disabled>
                                                        <option value="">Select</option>
                                                        
														<?php
                                                        $sql1="select * from tb_customer where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['customer_id'];?>" <?php if($fetch1['customer_id']==$fetch['invoice_customer']) echo "selected";?>><?php echo $fetch1['customer_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Customer Contact</label>
                                                <div class="col-md-10">
                                                		<?php
														$sql2="select * from tb_customer where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and customer_id='".$fetch['invoice_customer']."'";
														$res2=mysqli_query($con,$sql2) or die(mysqli_error($con));
														$fetch2=mysqli_fetch_array($res2)
														?>
                                                    <input type="text" class="form-control" name="customer_contact" id="customer_contact" value="<?php echo $fetch2['customer_contact'];?>" placeholder="Some text value..." disabled>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Invoice Id</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="invoice_id" placeholder="Some text value..." value="<?php echo $fetch['invoice_id'];?>"  readonly>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Invoice Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="invoice_date" value="<?php echo $fetch['invoice_date'];?>" readonly>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 2 End-->
                                </div>
                                <!-- end row -->
                                 <br>
								<?php
								$sql="select * from tb_sale_return where sale_return_invoice_id='".$fetch['invoice_id']."' and IsDel='0'";
								$res=mysqli_query($con,$sql) or die(mysqli_error($con));
								$i=0;
								while($fetch=mysqli_fetch_array($res))
								{				
								$LISTINGID=$fetch['sale_return_id'];						
								?>
                                
								<div class="row field_wrapper rate_cal">
									<!--Coloumn 3 Start-->
                                    <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Item</label>
                                                    <select class="form-control select2" name="sale_item[]" disabled>
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql1="select * from tb_item where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and item_for='Final Product'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['item_id'];?>" <?php if($fetch1['item_id']==$fetch['sale_return_item_id']) echo "selected";?>><?php echo $fetch1['item_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Return Quantity</label>
                                                    <input type="text" class="form-control" name="sale_quantity[]" id="sale_quantity" placeholder="Some text value..." value="<?php echo $fetch['sale_return_quantity'];?>" readonly>
                                                    <input type="hidden" value="<?php echo $fetch['sale_quantity'];?>" id="sale_return_quantity">
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Unit</label>
                                                    <select class="form-control select2" name="sale_unit_i[]" disabled>
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql1="select * from tb_unit where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['unit_id'];?>" <?php if($fetch1['unit_id']==$fetch['sale_return_unit']) echo "selected";?>><?php echo $fetch1['unit_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Return Date</label>
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="invoice_date" value="<?php echo $fetch['sale_return_date'];?>" readonly>
                                                </div>
                                            </div>
                                     </div>
								</div>
                                
                                <?php
								}
								?>
                                </form>
								
                            </div> <!-- end col -->
                        </div> <!-- end row -->
                    </div>
                    <!-- end container -->

                    <?php include("common/footerCopyight.php");?> <!-- end footer -->

                </div>
                <!-- End #page-right-content -->

            </div>
		<?php include("common/footer.php");?>
		
        
        