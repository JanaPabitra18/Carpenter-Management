<?php include "common/header.php";?>
<!--====================================================php Code Section Start==================================================================-->

<?php
$select_sql="select * from tb_admin where admin_id='".$_REQUEST['admin_id']."' and status='1' and IsDel='0'";
$select_res=mysqli_query($con,$select_sql) or die(mysqli_error($con));
$admin_details2=mysqli_fetch_array($select_res);

if(isset($_POST['ProfileEdit']))
{
	$date = date('m/d/Y');
		$substr=strtotime('now');
		$image=$_FILES['admin_image']['name'];
	$file_name=$substr."_".$image;
		$file_path="uploads/admin_image/".$file_name;
		$FILE_TYPE=$_FILES['admin_image']['type'];
		if(!empty($_FILES['admin_image']['name']))
		{
			if($FILE_TYPE == "image/jpg" || $FILE_TYPE == "image/png" || $FILE_TYPE == "image/jpeg" || $FILE_TYPE == "image/gif" || $FILE_TYPE == "image/JPG" || $FILE_TYPE == "image/PNG" || $FILE_TYPE == "image/JPEG" || $FILE_TYPE == "image/GIF")
			copy($_FILES['admin_image']['tmp_name'],$file_path);
			else
			{
				header('location:my_profile_edit.php?status=error');
				exit;
			}
		}
		
	$admin_email=addslashes($_POST['admin_email']);
	$contact_no=addslashes($_POST['contact_no']);
	$admin_name=addslashes($_POST['admin_name']);
	$admin_details=addslashes($_POST['admin_details']);
	$admin_address=addslashes($_POST['admin_address']);
	$admin_password=addslashes($_POST['admin_password']);
	$admin_invest_amount=addslashes($_POST['admin_invest_amount']);
	$admin_invest_due_amount=addslashes($_POST['admin_invest_due_amount']);
	$admin_invest_percentage=addslashes($_POST['admin_invest_percentage']);
	
	if(!empty($_FILES['admin_image']['name']))
	{
		$update_sql="UPDATE tb_admin SET
		admin_email='$admin_email',
		contact_no='$contact_no', 
		admin_name='$admin_name', 
		admin_details='$admin_details', 
		admin_address='$admin_address', 
		admin_password='$admin_password', 
		admin_invest_amount='$admin_invest_amount', 
		admin_invest_due_amount='$admin_invest_due_amount', 
		admin_invest_percentage='$admin_invest_percentage', 
		admin_image='$file_name'
		WHERE admin_id='".$_REQUEST['admin_id']."' and IsDel='0'";
	}
	else
	{
		$update_sql="UPDATE tb_admin SET
		admin_email='$admin_email',
		contact_no='$contact_no', 
		admin_name='$admin_name', 
		admin_details='$admin_details', 
		admin_address='$admin_address', 
		admin_password='$admin_password', 
		admin_invest_amount='$admin_invest_amount', 
		admin_invest_due_amount='$admin_invest_due_amount', 
		admin_invest_percentage='$admin_invest_percentage'
		WHERE admin_id='".$_REQUEST['admin_id']."' and IsDel='0'";
	}
	
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	header('location:my_profile_edit.php?status=successEdit');
	exit;
}
?>
<!--====================================================php Code Section End====================================================================-->


            <!-- Page content start -->
            <div class="page-contentbar">

                <!--left navigation start-->
                <?php include "common/leftSidebar.php";?>
                <!--left navigation end-->

                <!-- START PAGE CONTENT -->
                <div id="page-right-content">
				
					<!-- Start container -->
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="p-0 text-center">
                                    <div class="member-card">
                                        <div class="thumb-xl member-thumb m-b-10 center-block">
                                            <img src="uploads/admin_image/<?php echo $admin_details2['admin_image'];?>" class="img-circle img-thumbnail" alt="profile-image">
                                            <i class="mdi mdi-star-circle member-star text-success" title="verified user"></i>
                                        </div>

                                        <div class="">
                                            <h4 class="m-b-5"><?php echo $admin_details2['admin_name'];?></h4>
                                        </div>
                                    </div>

                                </div> <!-- end card-box -->

                            </div> <!-- end col -->
                        </div> <!-- end row -->

                        <div class="m-t-30">
                            <ul class="nav nav-tabs tabs-bordered">
                                <li class="active">
                                    <a href="#home-b1" data-toggle="tab" aria-expanded="true">
                                        Profile
                                    </a>
                                </li>
                                <li class="">
                                    <a href="#profile-b1" data-toggle="tab" aria-expanded="false">
                                        Settings
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane active" id="home-b1">
                                    <div class="row">
									<?php if(isset($_REQUEST['status']) && $_REQUEST['status']=="success") {?>
										<div class="alert alert-success alert-white alert-dismissible fade in" role="alert">
                                           <button type="button" class="close" data-dismiss="alert"
                                                        aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                              </button>
                                              <strong>Well done!</strong> You have successfully update your profile details.
                                        </div>
									<?php } ?>
                                        <div class="col-md-4">
                                            <!-- Personal-Information -->
                                            <div class="panel panel-default panel-fill">
                                                <div class="panel-heading">
                                                    <h3 class="panel-title">Personal Information</h3>
                                                </div>
                                                <div class="panel-body">
                                                    <div class="m-b-20">
                                                        <strong>Full Name</strong>
                                                        <br>
                                                        <p class="text-muted"><?php echo $admin_details2['admin_name'];?></p>
                                                    </div>
                                                    <div class="m-b-20">
                                                        <strong>Mobile</strong>
                                                        <br>
                                                        <p class="text-muted"><?php echo $admin_details2['contact_no'];?></p>
                                                    </div>
                                                    <div class="m-b-20">
                                                        <strong>Email</strong>
                                                        <br>
                                                        <p class="text-muted"><?php echo $admin_details2['admin_email'];?></p>
                                                    </div>
                                                    <div class="about-info-p m-b-0">
                                                        <strong>Location</strong>
                                                        <br>
                                                        <p class="text-muted"><?php echo $admin_details2['admin_address'];?></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Personal-Information -->

                                            <!-- Social -->
                                            <!--<div class="panel panel-default panel-fill">
                                                <div class="panel-heading">
                                                    <h3 class="panel-title">Social</h3>
                                                </div>
                                                <div class="panel-body">
                                                    <ul class="social-links list-inline m-b-0">
                                                        <li>
                                                            <a title="" data-placement="top" data-toggle="tooltip" class="tooltips" href="" data-original-title="Facebook"><i class="fa fa-facebook"></i></a>
                                                        </li>
                                                        <li>
                                                            <a title="" data-placement="top" data-toggle="tooltip" class="tooltips" href="" data-original-title="Twitter"><i class="fa fa-twitter"></i></a>
                                                        </li>
                                                        <li>
                                                            <a title="" data-placement="top" data-toggle="tooltip" class="tooltips" href="" data-original-title="Skype"><i class="fa fa-skype"></i></a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>-->
                                            <!-- Social -->
                                        </div>


                                        <div class="col-md-8">
                                            <!-- Personal-Information -->
                                            <div class="panel panel-default panel-fill">
                                                <div class="panel-heading">
                                                    <h3 class="panel-title">Biography</h3>
                                                </div>
                                                <div class="panel-body">
                                                    <h5 class="header-title text-uppercase">About</h5>
                                                    <p><?php echo $admin_details2['admin_details'];?></p>
                                                </div>
                                            </div>
                                            <!-- Personal-Information -->

                                        </div>

                                    </div>
                                </div>
                                <div class="tab-pane" id="profile-b1">
                                    <!-- Personal-Information -->
                                    <div class="panel panel-default panel-fill">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">Edit Profile</h3>
                                        </div>
                                        <div class="panel-body">
                                            <form role="form" method="post" action="" enctype="multipart/form-data">
                                                <div class="form-group">
                                                    <label for="FullName">Full Name</label>
                                                    <input type="text" value="<?php echo $admin_details2['admin_name'];?>" id="FullName" name="admin_name" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label for="Email">Email</label>
                                                    <input type="admin_email" value="<?php echo $admin_details2['admin_email'];?>" id="Email" name="admin_email" class="form-control">
                                                </div>
												<div class="form-group">
                                                    <label for="ContactNo">Contact No</label>
                                                    <input type="text" value="<?php echo $admin_details2['contact_no'];?>" id="ContactNo" name="contact_no" class="form-control">
                                                </div>
												<div class="form-group m-b-0">
                                                    <label for="AdminImage">Upload Image</label>
                                                    <input type="file" class="filestyle" name="admin_image" data-buttonname="btn-primary">
                                                </div>
                                                <div class="form-group">
                                                    <label for="Password">Password</label>
                                                    <input type="admin_password" value="<?php echo $admin_details2['admin_password'];?>" placeholder="6 - 15 Characters" id="Password" name="admin_password" class="form-control">
                                                </div>
												<div class="form-group">
                                                    <label for="InvestPercentage">Invest Percentage</label>
                                                    <input type="text" id="InvestPercentage" name="admin_invest_percentage" value="<?php echo $admin_details2['admin_invest_percentage'];?>" class="form-control">
                                                </div>
												<div class="form-group">
                                                    <label for="InvestAmount">Invest Amount</label>
                                                    <input type="text" id="InvestAmount" name="admin_invest_amount" value="<?php echo $admin_details2['admin_invest_amount'];?>" class="form-control">
                                                </div>
												<div class="form-group">
                                                    <label for="InvestDueAmount">Invest Due Amount </label>
                                                    <input type="text" id="InvestDueAmount" name="admin_invest_due_amount" value="<?php echo $admin_details2['admin_invest_due_amount'];?>" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label for="AboutMe">About Me</label>
                                                    <textarea style="height: 125px" id="AboutMe" name="admin_details" class="form-control"><?php echo $admin_details2['admin_details'];?></textarea>
                                                </div>
												<div class="form-group">
                                                    <label for="Address">Location</label>
                                                    <textarea style="height: 50px" id="Address" name="admin_address" class="form-control"><?php echo $admin_details2['admin_address'];?></textarea>
                                                </div>
                                                <input class="btn btn-primary waves-effect waves-light w-md" type="submit" value="Save" name="ProfileEdit">
                                            </form>

                                        </div>
                                    </div>
                                    <!-- Personal-Information -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end container -->

                    <?php include "common/footerCopyight.php";?>  <!-- end footer -->

                </div>
                <!-- End #page-right-content -->

            </div>
            <!-- end .page-contentbar -->
       <?php include "common/footer.php";?> 