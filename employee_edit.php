<?php include("common/header.php");?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['employeeEdit']))
{
	$date = $_POST['join_date'];
		$substr=strtotime('now');
		$image=$_FILES['image']['name'];
	$file_name=$substr."_".$image;
		$file_path="uploads/employee_img/".$file_name;
		$FILE_TYPE=$_FILES['image']['type'];
		if(!empty($_FILES['image']['name']))
		{
			if($FILE_TYPE == "image/jpg" || $FILE_TYPE == "image/png" || $FILE_TYPE == "image/jpeg" || $FILE_TYPE == "image/gif" || $FILE_TYPE == "image/JPG" || $FILE_TYPE == "image/PNG" || $FILE_TYPE == "image/JPEG" || $FILE_TYPE == "image/GIF")
			copy($_FILES['image']['tmp_name'],$file_path);
			else
			{
			header('location:employee_edit.php?status=error&id='.$_REQUEST['id']);
			exit;
			}
		}
		
	$admin_id=$_SESSION['admin_session_uid'];
	$employee_name=addslashes($_POST['employee_name']);
	$employee_contact=addslashes($_POST['employee_contact']);
	$employee_contact2=addslashes($_POST['employee_contact2']);
	$employee_email=addslashes($_POST['employee_email']);
	$employee_address=addslashes($_POST['employee_address']);
	$employee_details=addslashes($_POST['employee_details']);
	$employee_aadhaar=addslashes($_POST['employee_aadhaar']);
	$status=$_POST['status'];
	
	if(!empty($_FILES['image']['name']))
	{
	$update_sql="UPDATE tb_employee SET
	employee_name='$employee_name',
	employee_contact='$employee_contact', 
	employee_contact2='$employee_contact2', 
	employee_email='$employee_email', 
	employee_address='$employee_address', 
	employee_details='$employee_details', 
	employee_aadhaar='$employee_aadhaar', 
	image='$file_name', 
	status='$status'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and employee_id='".$_REQUEST['id']."' and IsDel='0'";
	}
	else
	{
	$update_sql="UPDATE tb_employee SET
	employee_name='$employee_name',
	employee_contact='$employee_contact', 
	employee_email='$employee_email', 
	employee_address='$employee_address', 
	employee_details='$employee_details', 
	employee_aadhaar='$employee_aadhaar', 
	status='$status'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and employee_id='".$_REQUEST['id']."' and IsDel='0'";
	}
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	header('location:employee_list.php?status=successEdit');
	exit;
}
$sql="SELECT * FROM tb_employee WHERE admin_id='".$_SESSION['admin_session_uid']."' and employee_id='".$_REQUEST['id']."' and IsDel='0'";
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
                                <h4 class="m-b-20 header-title">Edit Employee</h4>
								
                                <form class="form-horizontal" role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="row">
									<!--Coloumn 1 Start-->
                                    <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Employee Name</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="employee_name" placeholder="Some text value..." value="<?=$fetch['employee_name'];?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Employee Contact No</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="employee_contact" placeholder="Some text value..." value="<?=$fetch['employee_contact'];?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Employee Contact No (Optional)</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="employee_contact2" placeholder="Some text value..." value="<?=$fetch['employee_contact2'];?>" >
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Employee Email</label>
                                                <div class="col-md-10">
                                                    <input type="email" class="form-control" name="employee_email" placeholder="Some text value..." value="<?=$fetch['employee_email'];?>" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Employee Join Date</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="join_date" placeholder="Some text value..."  id="datepicker-autoclose" value="<?=$fetch['date'];?>">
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
                                                <label class="col-md-2 control-label">Employee Aadhaar No</label>
                                                <div class="col-md-10">
                                                    <input type="text" class="form-control" name="employee_aadhaar" placeholder="Some text value..." value="<?=$fetch['employee_aadhaar'];?>" >
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Address</label>
                                                <div class="col-md-10">
                                                    <textarea class="form-control" rows="4" name="employee_address"> <?=$fetch['employee_address'];?></textarea>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-md-2 control-label">Details</label>
                                                <div class="col-md-10">
                                                    <textarea class="form-control" rows="4" name="employee_details"> <?=$fetch['employee_details'];?></textarea>
                                                </div>
                                            </div>
                                    </div>
									<!--Coloumn 2 End-->
                                </div>
                                <!-- end row -->
								<div class="row">
									<center>
										<input type="submit" name="employeeEdit" class="btn btn-custom btn-bordered" value="Save">&nbsp;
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