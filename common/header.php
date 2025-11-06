<?php 
error_reporting(0);
ob_start();
session_start();
include("lib/dbconn.php");?>
<?php if(!isset($_SESSION['admin_session_uid']) and $_SESSION['admin_session_login']!=true){header('location:index.php');} 

//Get Admin Details
  if($_SESSION['admin_session_login']==true && $_SESSION['admin_session_uid']!="")
  {
	$select_sql="select * from tb_admin where admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0'";
	$select_res=mysqli_query($con,$select_sql) or die(mysqli_error($con));
	$admin_details=mysqli_fetch_array($select_res);
  }

//Get Site Details
  if($_SESSION['admin_session_login']==true && $_SESSION['admin_session_uid']!="")
  {
	$select_sql_site="select * from tb_site where admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0'";
	$select_res_site=mysqli_query($con,$select_sql_site) or die(mysqli_error($con));
	$site_details=mysqli_fetch_array($select_res_site);
  }
  
  if(!isset($_REQUEST['session_start_from']) and !isset($_REQUEST['session_start_from']))
  {
	  $_REQUEST['session_start_from']=$site_details['site_session_start'];
	  $_REQUEST['session_end']=$site_details['site_session_end'];
  }
	if(isset($_REQUEST['session_start_from']))
		$session_start_from=date("Y-m-d", strtotime($_REQUEST['session_start_from']));
	if(isset($_REQUEST['session_end']))
		$session_end=date("Y-m-d", strtotime($_REQUEST['session_end']));
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title><?php echo $site_details['site_name'];?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Coderthemes" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />

        <link rel="shortcut icon" href="assets/images/favicon.ico">

        <!--Morris Chart CSS -->
		<link rel="stylesheet" href="assets/plugins/morris/morris.css">

        
        <!-- Plugins css-->
        <link href="assets/plugins/bootstrap-tagsinput/css/bootstrap-tagsinput.css" rel="stylesheet" />
        <link rel="stylesheet" href="assets/plugins/switchery/switchery.min.css">
        <link href="assets/plugins/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/plugins/timepicker/bootstrap-timepicker.min.css" rel="stylesheet">
		<link href="assets/plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css" rel="stylesheet">
		<link href="assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
		<link href="assets/plugins/clockpicker/css/bootstrap-clockpicker.min.css" rel="stylesheet">
		<link href="assets/plugins/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
        <!-- Summernote css -->
        <link href="assets/plugins/summernote/summernote.css" rel="stylesheet" />

        <!-- DataTables -->
        <link href="assets/plugins/datatables/jquery.dataTables.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/datatables/buttons.bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/datatables/responsive.bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/datatables/scroller.bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/datatables/dataTables.colVis.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/datatables/dataTables.bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/plugins/datatables/fixedColumns.dataTables.min.css" rel="stylesheet" type="text/css"/>

        <!-- Sweet Alert -->
        <link href="assets/plugins/sweet-alert2/sweetalert2.min.css" rel="stylesheet" type="text/css">

        <!--Morris Chart CSS -->
		<link rel="stylesheet" href="assets/plugins/morris/morris.css">

        <!-- Bootstrap core CSS -->
        <link href="assets/css/bootstrap.min.css" rel="stylesheet">
        <!-- MetisMenu CSS -->
        <link href="assets/css/metisMenu.min.css" rel="stylesheet">
        <!-- Icons CSS -->
        <link href="assets/css/icons.css" rel="stylesheet">
        <!-- Custom styles for this template -->
        <link href="assets/css/style.css" rel="stylesheet">

    </head>


    <body style="background: url('assets/images/page-bg.jpg');color: #982626;">

        <div id="page-wrapper">

            <!-- Top Bar Start -->
            <div class="topbar">

                <!-- LOGO -->
                <div class="topbar-left">
                    <div class="">
                        <a href="dashboard.php" class="logo">
                            <img src="logo/<?php echo $site_details['site_logo'];?>" alt="logo" class="logo-lg" style="margin-left: 21px;" />
                            <img src="logo/<?php echo $site_details['site_logo'];?>" alt="logo" class="logo-sm hidden" />
                        </a>
                    </div>
                </div>

                <!-- Top navbar -->
                <div class="navbar navbar-default" role="navigation">
                    <div class="container" style="background: #e1c3aa;">
                        <div class="">

                            <!-- Mobile menu button -->
                            <div class="pull-left">
                                <button type="button" class="button-menu-mobile visible-xs visible-sm">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <span class="clearfix"></span>
                            </div>

                            <!-- Top nav left menu -->

                            <!-- Top nav Right menu -->
                            <ul class="nav navbar-nav navbar-right top-navbar-items-right pull-right">
                                <li class="dropdown top-menu-item-xs">
                                    <a href="" class="dropdown-toggle menu-right-item profile" data-toggle="dropdown" aria-expanded="true"><img src="uploads/admin_image/<?php echo $admin_details['admin_image'];?>" alt="user-img" class="img-circle"> </a>
                                    <ul class="dropdown-menu">
                                        <li><a href="my_profile.php"><i class="ti-user m-r-10"></i> Profile</a></li>
                                        <li><a href="my_sitesetup.php"><i class="ti-settings m-r-10"></i> Settings</a></li>
                                        <li class="divider"></li>
                                        <li><a href="logout.php"><i class="ti-power-off m-r-10"></i> Logout</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div> <!-- end container -->
                </div> <!-- end navbar -->
            </div>
            <!-- Top Bar End -->
