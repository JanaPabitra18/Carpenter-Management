<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['cutEdit']))
{
	$admin_id=$_SESSION['admin_session_uid'];
	$cut_raw_date=addslashes($_POST['cut_raw_date']);
	$cut_raw_employee=implode(",",$_POST['cut_raw_employee']);
	$cut_raw_item=addslashes($_POST['cut_raw_item']);
	$cut_raw_quantity=addslashes($_POST['cut_raw_quantity']);
	$cut_raw_available=addslashes($_POST['cut_raw_available']);
	$cut_raw_available_after_cut=addslashes($_POST['cut_raw_available_after_cut']);
	$cut_raw_wastage=addslashes($_POST['cut_raw_wastage']);
	$cut_raw_quantity_actual=addslashes($_POST['cut_raw_quantity_actual']);
	$cut_raw_unit=addslashes($_POST['cut_raw_unit']);
	
	$update_sql2="UPDATE tb_cut_raw SET
	cut_raw_date='$cut_raw_date', 
	cut_raw_employee='$cut_raw_employee', 
	cut_raw_item='$cut_raw_item', 
	cut_raw_quantity='$cut_raw_quantity', 
	cut_raw_available='$cut_raw_available', 
	cut_raw_available_after_cut='$cut_raw_available_after_cut', 
	cut_raw_wastage='$cut_raw_wastage', 
	cut_raw_quantity_actual='$cut_raw_quantity_actual', 
	cut_raw_unit='$cut_raw_unit'
	WHERE cut_raw_id='".$_REQUEST['id']."' and  IsDel='0'";
	$update_res2=mysqli_query($con,$update_sql2) or die(mysqli_error($con));
	
	header('location:bill_cut_stock_list.php?status=successEdit');
	exit;
}
$sql="SELECT * FROM tb_cut_raw WHERE admin_id='".$_SESSION['admin_session_uid']."' and cut_raw_id='".$_REQUEST['id']."' and IsDel='0'";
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
                                <h4 class="m-b-20 header-title">Cut From Stock</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Cutting Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="cut_raw_date" value="<?php echo $fetch['cut_raw_date'];?>">
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Select Employee</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2" name="cut_raw_employee[]" multiple>
                                                        <?php
														$cut_raw_employee=explode(",",$fetch['cut_raw_employee']);
                                                        $sql90="select * from tb_employee where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res90=mysqli_query($con,$sql90) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch90=mysqli_fetch_array($res90))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch90['employee_id'];?>" <?php  if(in_array($fetch90['employee_id'],$cut_raw_employee)) echo "selected";?>><?php echo $fetch90['employee_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>    
                                    </div>
									<!--Coloumn 2 End-->
                                </div>
                                <!-- end row -->
								<div class="row field_wrapper rate_cal">
									<!--Coloumn 3 Start-->
                                    <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Item</label>
                                                    <select class="form-control select2" name="cut_raw_item" id="cut_raw_item">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql1="select * from tb_item where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and item_for='Raw Material'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['item_id'];?>" <?php if($fetch1['item_id']==$fetch['cut_raw_item']) echo "selected";?>><?php echo $fetch1['item_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Available</label>
                                                    <input type="text" class="form-control" name="cut_raw_available" id="cut_raw_available" value="<?php echo $fetch['cut_raw_available'];?>" placeholder="Some text value..." readonly>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Available (After Cut)</label>
                                                    <input type="text" class="form-control" name="cut_raw_available_after_cut" id="cut_raw_available_after_cut" value="<?php echo $fetch['cut_raw_available_after_cut'];?>" placeholder="Some text value..." readonly>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Wastage</label>
                                                    <input type="text" class="form-control" name="cut_raw_wastage" id="cut_raw_wastage" value="<?php echo $fetch['cut_raw_wastage'];?>" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label> Cut Quantity (Actual)</label>
                                                    <input type="text" class="form-control" name="cut_raw_quantity_actual" id="cut_raw_quantity_actual" value="<?php echo $fetch['cut_raw_quantity_actual'];?>" placeholder="Some text value..." required>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Quantity</label>
                                                    <input type="text" class="form-control" name="cut_raw_quantity" id="cut_raw_quantity" placeholder="Some text value..." value="<?php echo $fetch['cut_raw_quantity'];?>" readonly>
                                                </div>
                                            </div>
                                     </div>
                                     <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="col-md-12">
                                                <label>Select Unit</label>
                                                    <select class="form-control select2" name="cut_raw_unit">
                                                        <option value="">Select</option>
                                                        <?php
                                                        $sql1="select * from tb_unit where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
                                                        $res1=mysqli_query($con,$sql1) or die(mysqli_error($con1));
                                                        $i=0;
                                                        while($fetch1=mysqli_fetch_array($res1))
                                                        {										
                                                        ?>
                                                        <option value="<?php echo $fetch1['unit_id'];?>" <?php if($fetch1['unit_id']==$fetch['cut_raw_unit']) echo "selected";?>><?php echo $fetch1['unit_name'];?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                     </div>
								</div>
                                <!--Add Here-->
			 					<span class="add_here"></span>
								<!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="cutEdit" class="btn btn-custom btn-bordered" value="Update">&nbsp;
										<input type="reset" class="btn btn-dark btn-bordered" onclick="window.history.back()" value="Back">
									</center>
								</div>
								<!-- end row -->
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
		
        