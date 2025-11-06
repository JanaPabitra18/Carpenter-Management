<?php
ob_start();
session_start();
include_once('lib/dbconn.php');


// Get details

    $users_arr = array();
	$sql="select * from tb_customer where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and customer_id=".$_REQUEST['id'];
    $result = mysqli_query($con,$sql);
    $row = mysqli_fetch_array($result);
	
	$value_amount=0;
	$sql0="select * from tb_invoice where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and invoice_customer=".$_REQUEST['id'];
    $result0 = mysqli_query($con,$sql0);
    while($row0 = mysqli_fetch_array($result0))
	{
		$sql01="select * from tb_sale where IsDel='0' and sale_invoice_id='".$row0['invoice_id']."'";
		$result01 = mysqli_query($con,$sql01);
		while($row01 = mysqli_fetch_array($result01))
		{
			$value_amount+=$row01['sale_total'];
		}
	}
	
	$value_pay=0;
	$sql1="select * from tb_customer_payment where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and customer_id=".$_REQUEST['id'];
    $result1 = mysqli_query($con,$sql1);
    while($row1 = mysqli_fetch_array($result1))
	{
		$value_pay+=$row1['customer_payment_amount'];
	}
        $customer_contact = $row['customer_contact'];
        $customer_due_advance = $value_amount-$value_pay;

        $users_arr[] = array("customer_contact" => $customer_contact,"customer_due_advance" => $customer_due_advance);
   

    // encoding array to json format
    echo json_encode($users_arr);
    exit;

?>