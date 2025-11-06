<?php include "common/header.php";?>
<!--====================================================php Code Section Start==================================================================-->

<?php
if(isset($_POST['ProfileAdd']))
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
			header('location:my_profile.php?status=error');
			exit;
			}
		}
		
	$admin_id=$substr;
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
	$update_sql="INSERT INTO tb_admin SET
	admin_id='$admin_id',
	admin_email='$admin_email',
	contact_no='$contact_no', 
	admin_name='$admin_name', 
	admin_details='$admin_details', 
	admin_address='$admin_address', 
	admin_password='$admin_password', 
	admin_invest_amount='$admin_invest_amount', 
	admin_invest_due_amount='$admin_invest_due_amount', 
	admin_invest_percentage='$admin_invest_percentage', 
	admin_image='$file_name'";
	}
	else
	{
	$update_sql="INSERT INTO tb_admin SET
	admin_id='$admin_id',
	admin_email='$admin_email',
	contact_no='$contact_no', 
	admin_name='$admin_name', 
	admin_details='$admin_details', 
	admin_address='$admin_address', 
	admin_password='$admin_password',
	admin_invest_amount='$admin_invest_amount', 
	admin_invest_due_amount='$admin_invest_due_amount', 
	admin_invest_percentage='$admin_invest_percentage'";
	}
	$update_res=mysqli_query($con,$update_sql) or die(mysqli_error($con));
	header('location:my_profile_list.php?status=successEdit');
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

                        <div class="m-t-30">
                            <ul class="nav nav-tabs tabs-bordered">
                                <li class="active">
                                    <a href="#profile-b1" data-toggle="tab" aria-expanded="true">
                                        Add
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content">
                                
                                <div class="tab-pane active" id="profile-b1">
                                    <!-- Personal-Information -->
                                    <div class="panel panel-default panel-fill">
                                        <div class="panel-heading">
                                            <h3 class="panel-title">Add New Partner</h3>
                                        </div>
                                        <div class="panel-body">
                                            <form role="form" method="post" action="" enctype="multipart/form-data">
                                                <div class="form-group">
                                                    <label for="FullName">Full Name</label>
                                                    <input type="text" id="FullName" name="admin_name" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label for="Email">Email</label>
                                                    <input type="admin_email" id="Email" name="admin_email" class="form-control">
                                                </div>
												<div class="form-group">
                                                    <label for="InvestPercentage">Invest Percentage</label>
                                                    <input type="text" id="InvestPercentage" name="admin_invest_percentage" class="form-control">
                                                </div>
												<div class="form-group">
                                                    <label for="InvestAmount">Invest Amount</label>
                                                    <input type="text" id="InvestAmount" name="admin_invest_amount" class="form-control">
                                                </div>
												<div class="form-group">
                                                    <label for="InvestDueAmount">Invest Due Amount </label>
                                                    <input type="text" id="InvestDueAmount" name="admin_invest_due_amount" class="form-control">
                                                </div>
												<div class="form-group">
                                                    <label for="ContactNo">Contact No</label>
                                                    <input type="text" id="ContactNo" name="contact_no" class="form-control">
                                                </div>
												<div class="form-group m-b-0">
                                                    <label for="AdminImage">Upload Image</label>
                                                    <input type="file" class="filestyle" name="admin_image" data-buttonname="btn-primary">
                                                </div>
                                                <div class="form-group">
                                                    <label for="Password">Password</label>
                                                    <input type="admin_password" placeholder="6 - 15 Characters" id="Password" name="admin_password" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label for="AboutMe">About Me</label>
                                                    <textarea style="height: 125px" id="AboutMe" name="admin_details" class="form-control"></textarea>
                                                </div>
												<div class="form-group">
                                                    <label for="Address">Location</label>
                                                    <textarea style="height: 50px" id="Address" name="admin_address" class="form-control"></textarea>
                                                </div>
                                                <input class="btn btn-primary waves-effect waves-light w-md" type="submit" value="Save" name="ProfileAdd">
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