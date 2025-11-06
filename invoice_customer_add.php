<?php 
ob_start();
session_start();
include_once('lib/dbconn.php');


	$date = date('m/d/Y');
	$admin_id=$_SESSION['admin_session_uid'];
	$customer_name=addslashes($_REQUEST['customer_name']);
	$customer_contact=addslashes($_REQUEST['customer_contact_add']);
	$customer_gst=addslashes($_REQUEST['customer_gst']);
	$customer_pan=addslashes($_REQUEST['customer_pan']);
	$customer_email=addslashes($_REQUEST['customer_email']);
	$customer_address=addslashes($_REQUEST['customer_address']);
	$customer_details=addslashes($_REQUEST['customer_details']);
	
	
	$insert_sql="INSERT INTO tb_customer
	(admin_id, customer_name, customer_contact, customer_gst, customer_pan, customer_email, customer_address, customer_details, date)
	VALUES 
	('$admin_id','$customer_name','$customer_contact','$customer_gst','$customer_pan','$customer_email','$customer_address','$customer_details','$date')";
	$insert_res=mysqli_query($con,$insert_sql) or die(mysqli_error($con));
	$customer_id=mysqli_insert_id($con);
	
    // Get details

    $users_arr = array();

        $users_arr[] = array("customer_id" => $customer_id);
   

    // encoding array to json format
    echo json_encode($users_arr);
    exit;
?>