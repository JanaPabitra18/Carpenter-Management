<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
$sql="SELECT * FROM tb_bill WHERE admin_id='".$_SESSION['admin_session_uid']."' and bill_id='".$_REQUEST['id']."' and IsDel='0'";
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
                                <h4 class="m-b-20 header-title">Purchase Return Details</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Select Supplier</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" onChange="getSupplierDetails(this.value)" name="bill_supplier" disabled>
                                                        <option value="">Select</option>
                                                        
														<?php
                                                        $sql1="select * from tb_supplier where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['supplier_id'];?>" <?php if($fetch1['supplier_id']==$fetch['bill_supplier']) echo "selected";?>><?php echo $fetch1['supplier_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Supplier Contact</label>
                                                <div class="col-md-10">
                                                		<?php
														$sql2="select * from tb_supplier where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and supplier_id='".$fetch['bill_supplier']."'";
														$res2=mysqli_query($con,$sql2) or die(mysqli_error($con));
														$fetch2=mysqli_fetch_array($res2)
														?>
                                                    <input type="text" class="form-control" name="supplier_contact" id="supplier_contact" value="<?php echo $fetch2['supplier_contact'];?>" placeholder="Some text value..." disabled>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Bill Id</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="bill_id" placeholder="Some text value..." value="<?php echo $fetch['bill_id'];?>" readonly>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Bill Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose1" name="bill_date" value="<?php echo $fetch['bill_date'];?>" readonly>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 2 End-->
                                </div>
                                <!-- end row -->
                                 <br>
								<?php
								$sql="select * from tb_purchase_return where purchase_return_bill_id='".$fetch['bill_id']."' and IsDel='0'";
								$res=mysqli_query($con,$sql) or die(mysqli_error($con));
								$i=0;
								while($fetch=mysqli_fetch_array($res))
								{				
								$LISTINGID=$fetch['purchase_return_id'];						
								?>
                                
								<div class="row field_wrapper rate_cal">
                                <input type="hidden" name="purchase_return_id[]" value="<?php echo $fetch['purchase_return_id']; ?>">
									<!--Coloumn 3 Start-->
                                    <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Item</label>
                                                    <select class="form-control select2" name="purchase_return_item_id[]" disabled>
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql1="select * from tb_item where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and item_for='Raw Material'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['item_id'];?>" <?php if($fetch1['item_id']==$fetch['purchase_return_item_id']) echo "selected";?>><?php echo $fetch1['item_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Return Date</label><input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="purchase_return_date" value="<?php echo $fetch['purchase_return_date'];?>" disabled>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Quantity</label>
                                                    <input type="text" class="form-control" name="purchase_return_quantity[]" id="purchase_return_quantity" placeholder="Some text value..." value="<?php echo $fetch['purchase_return_quantity'];?>" disabled>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-3">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Unit</label>
                                                    <select class="form-control select2" name="purchase_return_unit[]" disabled>
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql1="select * from tb_unit where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['unit_id'];?>" <?php if($fetch1['unit_id']==$fetch['purchase_return_unit']) echo "selected";?>><?php echo $fetch1['unit_name'];?></option>
                                                        <?php } ?>
                                                    </select>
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