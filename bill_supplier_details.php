<?php
ob_start();
session_start();
include_once('lib/dbconn.php');


// Get details

    $users_arr = array();
	$sql="select * from tb_supplier where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and supplier_id=".$_REQUEST['id'];
    $result = mysqli_query($con,$sql);
    $row = mysqli_fetch_array($result);
	
	$value_amount=0;
	$sql0="select * from tb_bill where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and bill_supplier=".$_REQUEST['id'];
    $result0 = mysqli_query($con,$sql0);
    while($row0 = mysqli_fetch_array($result0))
	{
		$sql01="select * from tb_purchase where IsDel='0' and purchase_bill_id='".$row0['bill_id']."'";
		$result01 = mysqli_query($con,$sql01);
		while($row01 = mysqli_fetch_array($result01))
		{
			$value_amount+=$row01['purchase_total'];
		}
	}
	
	$value_pay=0;
	$sql1="select * from tb_supplier_payment where admin_id='".$_SESSION['admin_session_uid']."' and IsDel='0' and supplier_id=".$_REQUEST['id'];
    $result1 = mysqli_query($con,$sql1);
    while($row1 = mysqli_fetch_array($result1))
	{
		$value_pay+=$row1['supplier_payment_amount'];
	}
        $supplier_contact = $row['supplier_contact'];
        $supplier_due_advance = $value_amount-$value_pay;

        $users_arr[] = array("supplier_contact" => $supplier_contact,"supplier_due_advance" => $supplier_due_advance);
   

    // encoding array to json format
    echo json_encode($users_arr);
    exit;

?>