<?php include "common/header.php";?>
<!--====================================================php Code Section Start==================================================================-->
<?php
if(isset($_POST['SiteEdit']))
{
	$date = date('m/d/Y');
		$substr=strtotime('now');
		$image=$_FILES['site_logo']['name'];
	$file_name=$substr."_".$image;
		$file_path="logo/".$file_name;
		$FILE_TYPE=$_FILES['site_logo']['type'];
		if(!empty($_FILES['site_logo']['name']))
		{
			if($FILE_TYPE == "image/jpg" || $FILE_TYPE == "image/png" || $FILE_TYPE == "image/jpeg" || $FILE_TYPE == "image/gif" || $FILE_TYPE == "image/JPG" || $FILE_TYPE == "image/PNG" || $FILE_TYPE == "image/JPEG" || $FILE_TYPE == "image/GIF")
			copy($_FILES['site_logo']['tmp_name'],$file_path);
			else
			{
			header('location:my_sitesetup.php?status=error');
			exit;
			}
		}
		
	$site_name=addslashes($_POST['site_name']);
	$site_moto=addslashes($_POST['site_moto']);
	$site_session_start=addslashes($_POST['site_session_start']);
	$site_session_end=addslashes($_POST['site_session_end']);
	
	if(!empty($_FILES['site_logo']['name']))
	{
	$update_sql="UPDATE tb_site SET
	site_name='$site_name',
	site_moto='$site_moto', 
	site_session_start='$site_session_start', 
	site_session_end='$site_session_end', 
	site_logo='$file_name'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
	}
	else
	{
	$update_sql="UPDATE tb_site SET
	site_name='$site_name', 
	site_session_start='$site_session_start', 
	site_session_end='$site_session_end',
	site_moto='$site_moto'
	WHERE admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0'";
	}
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	header('location:my_sitesetup.php?status=successEdit');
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
                                            <img src="logo/<?php echo $site_details['site_logo'];?>" class="img-circle img-thumbnail" alt="logo-image" style="border-radius:5px">
                                        </div>

                                        <div class="">
                                            <h4 class="m-b-5"><?php echo $site_details['site_name'];?></h4>
                                            <p class="text-muted"><?php echo $site_details['site_moto'];?></p>
                                        </div>
                                    </div>

                                </div> <!-- end card-box -->

                            </div> <!-- end col -->
                        </div> <!-- end row -->

                        <div class="m-t-30">
                            <ul class="nav nav-tabs tabs-bordered">
                                <li class="active">
                                    <a href="#home-b1" data-toggle="tab" aria-expanded="true">
                                        Site Details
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
									<?php if(isset($_REQUEST['status']) and $_REQUEST['status']=="successEdit") {?>
										<div class="alert alert-success alert-white alert-dismissible fade in" role="alert">
                                           <button type="button" class="close" data-dismiss="alert"
                                                        aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                              </button>
                                              <strong>Well done!</strong> You have successfully update your Site details.
                                        </div>
									<?php } ?>
									<?php if(isset($_REQUEST['status']) and $_REQUEST['status']=="error") {?>
										<div class="alert alert-danger alert-white alert-dismissible fade in" role="alert">
                                           <button type="button" class="close" data-dismiss="alert"
                                                        aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                              </button>
                                              <strong>Opps!</strong> Upload A Valid Image.
                                        </div>
									<?php } ?>
                                        <div class="col-md-4">
                                            <!-- Personal-Information -->
                                            <div class="panel panel-default panel-fill">
                                                <div class="panel-heading">
                                                    <h3 class="panel-title">Site Information</h3>
                                                </div>
                                                <div class="panel-body">
                                                    <div class="m-b-20">
                                                        <strong>Site Name</strong>
                                                        <br>
                                                        <p class="text-muted"><?php echo $site_details['site_name'];?></p>
                                                    </div>
                                                    <div class="m-b-20">
                                                        <strong>Site Moto</strong>
                                                        <br>
                                                        <p class="text-muted"><?php echo $site_details['site_moto'];?></p>
                                                    </div>
                                                    <div class="m-b-20">
                                                        <strong>Site Session Start</strong>
                                                        <br>
                                                        <p class="text-muted"><?php echo $site_details['site_session_start'];?></p>
                                                    </div>
                                                    <div class="m-b-20">
                                                        <strong>Site Session End</strong>
                                                        <br>
                                                        <p class="text-muted"><?php echo $site_details['site_session_end'];?></p>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Personal-Information -->
                                        </div>


                                        <div class="col-md-8">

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
                                                    <label for="site_name">Site Name</label>
                                                    <input type="text" value="<?php echo $site_details['site_name'];?>" id="site_name" name="site_name" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label for="site_moto">Site Moto</label>
                                                    <input type="text" value="<?php echo $site_details['site_moto'];?>" id="site_moto" name="site_moto" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label for="site_moto">Site Session Start</label>
                                                    <input type="text" value="<?php echo $site_details['site_session_start'];?>"  placeholder="mm/dd/yyyy" id="datepicker-autoclose" name="site_session_start" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label for="site_moto">Site Session End</label>
                                                    <input type="text" value="<?php echo $site_details['site_session_end'];?>"  placeholder="mm/dd/yyyy" id="datepicker" name="site_session_end" class="form-control">
                                                </div>
												<div class="form-group m-b-0">
                                                    <label for="logo_image">Site Logo</label>
                                                    <input type="file" class="filestyle" name="site_logo" data-buttonname="btn-primary">
                                                </div>
												<div class="form-group m-b-0"><br>
                                                <input class="btn btn-primary waves-effect waves-light w-md" type="submit" value="Save" name="SiteEdit">
                                                </div>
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