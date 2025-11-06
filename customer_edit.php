<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['customerEdit']))
{
	$date = date('m/d/Y');
		$substr=strtotime('now');
		$image=$_FILES['image']['name'];
	$file_name=$substr."_".$image;
		$file_path="uploads/customer_img/".$file_name;
		$FILE_TYPE=$_FILES['image']['type'];
		if(!empty($_FILES['image']['name']))
		{
			if($FILE_TYPE == "image/jpg" || $FILE_TYPE == "image/png" || $FILE_TYPE == "image/jpeg" || $FILE_TYPE == "image/gif" || $FILE_TYPE == "image/JPG" || $FILE_TYPE == "image/PNG" || $FILE_TYPE == "image/JPEG" || $FILE_TYPE == "image/GIF")
			copy($_FILES['image']['tmp_name'],$file_path);
			else
			{
			header('location:customer_edit.php?status=error&id='.$_REQUEST['id']);
			exit;
			}
		}
		
	$admin_id=$_SESSION['admin_session_uid'];
	$customer_name=addslashes($_POST['customer_name']);
	$customer_contact=addslashes($_POST['customer_contact']);
	$customer_contact_wa=addslashes($_POST['customer_contact_wa']);
	$customer_gst=addslashes($_POST['customer_gst']);
	$customer_pan=addslashes($_POST['customer_pan']);
	$customer_email=addslashes($_POST['customer_email']);
	$customer_address=addslashes($_POST['customer_address']);
	$customer_details=addslashes($_POST['customer_details']);
	$customer_farm=addslashes($_POST['customer_farm']);
	$status=$_POST['status'];
	
	if(!empty($_FILES['image']['name']))
	{
	$update_sql="UPDATE tb_customer SET
	customer_name='$customer_name',
	customer_contact='$customer_contact', 
	customer_contact_wa='$customer_contact_wa', 
	customer_gst='$customer_gst',
	customer_pan='$customer_pan',
	customer_email='$customer_email', 
	customer_address='$customer_address', 
	customer_details='$customer_details', 
	customer_farm='$customer_farm', 
	image='$file_name', 
	status='$status'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and customer_id='".$_REQUEST['id']."' and IsDel='0'";
	}
	else
	{
	$update_sql="UPDATE tb_customer SET
	customer_name='$customer_name',
	customer_contact='$customer_contact', 
	customer_contact_wa='$customer_contact_wa', 
	customer_gst='$customer_gst',
	customer_pan='$customer_pan',
	customer_email='$customer_email', 
	customer_address='$customer_address', 
	customer_details='$customer_details',  
	customer_farm='$customer_farm',
	status='$status'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and customer_id='".$_REQUEST['id']."' and IsDel='0'";
	}
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	header('location:customer_list.php?status=successEdit');
	exit;
}
$sql="SELECT * FROM tb_customer WHERE admin_id='".$_SESSION['admin_session_uid']."' and customer_id='".$_REQUEST['id']."' and IsDel='0'";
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
                        <?php if(isset($_REQUEST['status']) && $_REQUEST['status']=="error") {?>
                            <div class="alert alert-danger alert-white alert-dismissible fade in" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                <strong>Oops!</strong> upload a valid image.
                            </div>
                            <?php } ?>
                            <div class="col-sm-12">
                                <h4 class="m-b-20 header-title">Edit Customer</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Customer Name</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="customer_name" placeholder="Some text value..." value="<?=$fetch['customer_name'];?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Customer Contact No</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="customer_contact" placeholder="Some text value..." value="<?=$fetch['customer_contact'];?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Customer WhatsApp No</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="customer_contact_wa" placeholder="Some text value..." value="<?=$fetch['customer_contact_wa'];?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Customer Email</label>
                                                <div class="col-md-10">
                                                    <input type="email" class="form-control" name="customer_email" placeholder="Some text value..." value="<?=$fetch['customer_email'];?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Upload Image</label>
                                                <div class="col-md-10">
                                                    <input type="file" class="filestyle" name="image" data-buttonname="btn-primary">
                                                </div>
                                            </div>
											<label class="col-md-2 control-label">Status</label>
                                            <div class="radio radio-info radio-inline">
                                                <input type="radio" id="active" value="1" name="status" <?php if($fetch['status']==1) echo "checked";?>>
                                                <label for="active"> Active </label>
                                            </div>
                                            <div class="radio radio-inline  radio-danger">
                                                <input type="radio" id="inactive" value="0" name="status" <?php if($fetch['status']==0) echo "checked";?>>
                                                <label for="inactive"> Inactive </label>
                                            </div>
                                    </div>
									<!--Coloumn 1 End-->
									<!--Coloumn 2 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Customer GST</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="customer_gst" placeholder="Some text value..." value="<?=$fetch['customer_gst'];?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Customer PAN</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="customer_pan" placeholder="Some text value..."  value="<?=$fetch['customer_pan'];?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Customer Farm Name</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="customer_farm" placeholder="Some text value..."  value="<?=$fetch['customer_farm'];?>">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Address</label>
                                                <div class="col-md-10">
                                                    <textarea class="form-control" rows="4" name="customer_address"> <?=$fetch['customer_address'];?></textarea>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Details</label>
                                                <div class="col-md-10">
                                                    <textarea class="form-control" rows="4" name="customer_details"> <?=$fetch['customer_details'];?></textarea>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 2 End-->
                                </div>
                                <!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="customerEdit" class="btn btn-custom btn-bordered" value="Save">&nbsp;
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