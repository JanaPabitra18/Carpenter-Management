<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['supplierEdit']))
{
	$date = date('m/d/Y');
		$substr=strtotime('now');
		$image=$_FILES['image']['name'];
	$file_name=$substr."_".$image;
		$file_path="uploads/supplier_img/".$file_name;
		$FILE_TYPE=$_FILES['image']['type'];
		if(!empty($_FILES['image']['name']))
		{
			if($FILE_TYPE == "image/jpg" || $FILE_TYPE == "image/png" || $FILE_TYPE == "image/jpeg" || $FILE_TYPE == "image/gif" || $FILE_TYPE == "image/JPG" || $FILE_TYPE == "image/PNG" || $FILE_TYPE == "image/JPEG" || $FILE_TYPE == "image/GIF")
			copy($_FILES['image']['tmp_name'],$file_path);
			else
			{
			header('location:supplier_edit.php?status=error&id='.$_REQUEST['id']);
			exit;
			}
		}
		
	$admin_id=$_SESSION['admin_session_uid'];
	$supplier_name=addslashes($_POST['supplier_name']);
	$supplier_contact=addslashes($_POST['supplier_contact']);
	$supplier_email=addslashes($_POST['supplier_email']);
	$supplier_address=addslashes($_POST['supplier_address']);
	$supplier_details=addslashes($_POST['supplier_details']);
	$status=$_POST['status'];
	
	if(!empty($_FILES['image']['name']))
	{
	$update_sql="UPDATE tb_supplier SET
	supplier_name='$supplier_name',
	supplier_contact='$supplier_contact', 
	supplier_email='$supplier_email', 
	supplier_address='$supplier_address', 
	supplier_details='$supplier_details', 
	image='$file_name', 
	status='$status'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and supplier_id='".$_REQUEST['id']."' and IsDel='0'";
	}
	else
	{
	$update_sql="UPDATE tb_supplier SET
	supplier_name='$supplier_name',
	supplier_contact='$supplier_contact', 
	supplier_email='$supplier_email', 
	supplier_address='$supplier_address', 
	supplier_details='$supplier_details', 
	status='$status'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and supplier_id='".$_REQUEST['id']."' and IsDel='0'";
	}
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	header('location:supplier_list.php?status=successEdit');
	exit;
}
$sql="SELECT * FROM tb_supplier WHERE admin_id='".$_SESSION['admin_session_uid']."' and supplier_id='".$_REQUEST['id']."' and IsDel='0'";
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
                                <h4 class="m-b-20 header-title">Edit Supplier</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Supplier Name</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="supplier_name" placeholder="Some text value..." value="<?=$fetch['supplier_name'];?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Supplier Contact No</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="supplier_contact" placeholder="Some text value..." value="<?=$fetch['supplier_contact'];?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Supplier Email</label>
                                                <div class="col-md-10">
                                                    <input type="email" class="form-control" name="supplier_email" placeholder="Some text value..." value="<?=$fetch['supplier_email'];?>" required>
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
                                                <label class="col-md-2 control-label">Address</label>
                                                <div class="col-md-10">
                                                    <textarea class="form-control" rows="4" name="supplier_address"> <?=$fetch['supplier_address'];?></textarea>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Details</label>
                                                <div class="col-md-10">
                                                    <textarea class="form-control" rows="4" name="supplier_details"> <?=$fetch['supplier_details'];?></textarea>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 2 End-->
                                </div>
                                <!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="supplierEdit" class="btn btn-custom btn-bordered" value="Save">&nbsp;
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