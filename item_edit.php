<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['itemEdit']))
{
	$date = date('m/d/Y');
		$substr=strtotime('now');
		$image=$_FILES['image']['name'];
	$file_name=$substr."_".$image;
		$file_path="uploads/item_img/".$file_name;
		$FILE_TYPE=$_FILES['image']['type'];
		if(!empty($_FILES['image']['name']))
		{
			if($FILE_TYPE == "image/jpg" || $FILE_TYPE == "image/png" || $FILE_TYPE == "image/jpeg" || $FILE_TYPE == "image/gif" || $FILE_TYPE == "image/JPG" || $FILE_TYPE == "image/PNG" || $FILE_TYPE == "image/JPEG" || $FILE_TYPE == "image/GIF")
			copy($_FILES['image']['tmp_name'],$file_path);
			else
			{
			header('location:item_edit.php?status=error&id='.$_REQUEST['id']);
			exit;
			}
		}
		
	$admin_id=$_SESSION['admin_session_uid'];
	$item_name=addslashes($_POST['item_name']);
	$item_details=addslashes($_POST['item_details']);
	$item_for=addslashes($_POST['item_for']);
	$status=$_POST['status'];
	
	if(!empty($_FILES['image']['name']))
	{
	$update_sql="UPDATE tb_item SET
	item_name='$item_name',
	item_details='$item_details', 
	item_for='$item_for', 
	image='$file_name', 
	status='$status'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and item_id='".$_REQUEST['id']."' and IsDel='0'";
	}
	else
	{
	$update_sql="UPDATE tb_item SET
	item_name='$item_name', 
	item_details='$item_details', 
	item_for='$item_for', 
	status='$status'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and item_id='".$_REQUEST['id']."' and IsDel='0'";
	}
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	header('location:item_list.php?status=successEdit');
	exit;
}
$sql="SELECT * FROM tb_item WHERE admin_id='".$_SESSION['admin_session_uid']."' and item_id='".$_REQUEST['id']."' and IsDel='0'";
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
                                <h4 class="m-b-20 header-title">Edit Item</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Item Name</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="item_name" placeholder="Some text value..." value="<?=$fetch['item_name'];?>" required>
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
                                                <label class="col-md-2 control-label">Details</label>
                                                <div class="col-md-10">
                                                    <textarea class="form-control" rows="3" name="item_details"> <?=$fetch['item_details'];?></textarea>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Item For</label>
                                                <div class="col-md-10">
                                                    <select class="form-control select2"  name="item_for" required>
                                                    <option value="">Select</option>
                                                        <option value="Raw Material">Raw Material</option>
                                                        <option value="Final Product">Final Product</option>
                                                    </select>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 2 End-->
                                </div>
                                <!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="itemEdit" class="btn btn-custom btn-bordered" value="Save">&nbsp;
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