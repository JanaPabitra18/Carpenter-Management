<?php 
ob_start();
session_start();
include("lib/dbconn.php");?>
<?php if(!empty($_SESSION['admin_session_login']) and $_SESSION['admin_session_login']==true){header('location:dashboard.php');} ?>
<?php
//Admin Login Submit
  if(isset($_POST['AdminLoginSubmit']))
  {
  	$email=$_POST['emailaddress'];
	$password=$_POST['password'];
	$select_sql="select * from tb_admin where admin_email='$email' and admin_password='$password' and status=1";
	$select_res=mysqli_query($con,$select_sql) or die(mysqli_error($con));
	if(mysqli_num_rows($select_res)>0)
	{
		$user_details=mysqli_fetch_array($select_res);
		$_SESSION['admin_session_uid']=$user_details['admin_id'];
		$_SESSION['admin_session_login']='true';
		header('location:dashboard.php');
	}
	else
	{
		header('location:index.php?login=error');
	}
  }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Carpenter | Admin</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Coderthemes" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <link rel="shortcut icon" href="assets/images/favicon.ico">

        <!-- Bootstrap core CSS -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="assets/css/metisMenu.min.css" rel="stylesheet">
        <!-- Icons CSS -->
        <link href="assets/css/icons.css" rel="stylesheet">
        <!-- Custom styles for this template -->
        <link href="assets/css/style.css" rel="stylesheet">

    </head>


    <body  style="background: url('assets/images/wood.png');background-repeat: repeat;">

        <!-- HOME -->
        <section>
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">

                        <div class="wrapper-page">

                            <div class="m-t-40 card-box">
                                <div class="text-center">
                                    <h2 class="text-uppercase m-t-0 m-b-30">
                                        <a href="index.php" class="text-success">
											<img src="logo/1687603418_carpenter-logo-png-transparent.png" alt="logo" style="width: 50%;"/>
                                        </a>
                                    </h2>
                                    <h4 class="text-uppercase font-bold m-b-0">Sign In</h4>
                                </div>
								<?php
									if(isset($_REQUEST['login']) and $_REQUEST['login']=="error")
									{
								?>
											<div class="alert alert-danger alert-dismissible fade in" role="alert">
                                                <button type="button" class="close" data-dismiss="alert"
                                                        aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                                <strong>Oh Sorry!</strong> Enter a valid username or password.
                                            </div>
								<?php
									}
								?>
                                <div class="account-content">
                                    <form class="form-horizontal" action="" method="post">

                                        <div class="form-group m-b-20">
                                            <div class="col-xs-12">
                                                <label for="emailaddress">Email address</label>
                                                <input class="form-control" type="email" id="emailaddress" name="emailaddress" required="" placeholder="john@deo.com">
                                            </div>
                                        </div>

                                        <div class="form-group m-b-20">
                                            <div class="col-xs-12">
                                                <!--<a href="pages-forget-password.html" class="text-muted pull-right font-14">Forgot your password?</a>-->
                                                <label for="password">Password</label>
                                                <input class="form-control" type="password" required="" id="password" name="password" placeholder="Enter your password">
                                            </div>
                                        </div>

                                        <!--<div class="form-group m-b-30">
                                            <div class="col-xs-12">
                                                <div class="checkbox checkbox-primary">
                                                    <input id="checkbox5" type="checkbox">
                                                    <label for="checkbox5">
                                                        Remember me
                                                    </label>
                                                </div>
                                            </div>
                                        </div>-->

                                        <div class="form-group account-btn text-center m-t-10">
                                            <div class="col-xs-12">
												<input class="btn btn-lg btn-primary btn-block" type="submit" value="Sign In" name="AdminLoginSubmit">
                                            </div>
                                        </div>

                                    </form>

                                    <div class="clearfix"></div>

                                </div>
                            </div>
                            <!-- end card-box-->


                            <!--<div class="row m-t-50">
                                <div class="col-sm-12 text-center">
                                    <p class="text-muted">Don't have an account? <a href="pages-register.html" class="text-dark m-l-5">Sign Up</a></p>
                                </div>
                            </div>-->

                        </div>
                        <!-- end wrapper -->

                    </div>
                </div>
            </div>
        </section>
        <!-- END HOME -->



        <!-- js placed at the end of the document so the pages load faster -->
        <script src="assets/js/jquery-2.1.4.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
        <script src="assets/js/metisMenu.min.js"></script>
        <script src="assets/js/jquery.slimscroll.min.js"></script>

        <!-- App Js -->
        <script src="assets/js/jquery.app.js"></script>

    </body>
</html>