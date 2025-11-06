<?php
ob_start();
session_start();
include_once('lib/dbconn.php');


// Get details

    $users_arr = array();
							//Available current Stock
                         $sql_bill_cur="select * from tb_bill where admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0'";
                         $res_bill_cur=mysqli_query($con,$sql_bill_cur) or die(mysqli_error($con));
						 $sum_raw_add_cur=0;
						 while($fetch_bill_cur=mysqli_fetch_array($res_bill_cur))
						 {
                                    $sql_add_cur="select sum(purchase_quantity) as sum_p_cur from tb_purchase where purchase_item_id='".$_REQUEST['id']."' and status='1' and IsDel='0' and purchase_bill_id='".$fetch_bill_cur['bill_id']."'";
                                    $res_add_cur=mysqli_query($con,$sql_add_cur) or die(mysqli_error($con));
									$fetch_add_cur=mysqli_fetch_array($res_add_cur);
									$sum_raw_add_cur+=$fetch_add_cur['sum_p_cur'];
						 }
						 
						$sum_raw_cut_cur=0;
                        $sql_cut_cur="select sum(cut_raw_quantity) as sum_c_cur from tb_cut_raw where cut_raw_item='".$_REQUEST['id']."' and admin_id='".$_SESSION['admin_session_uid']."' and status='1' and IsDel='0'";
                        $res_cut_cur=mysqli_query($con,$sql_cut_cur) or die(mysqli_error($con));
						$fetch_cut_cur=mysqli_fetch_array($res_cut_cur);
						$sum_raw_cut_cur+=$fetch_cut_cur['sum_c_cur'];
						
						$available_cur=$sum_raw_add_cur-$sum_raw_cut_cur;


        $users_arr[] = array("cut_raw_available" => $available_cur);
   

    // encoding array to json format
    echo json_encode($users_arr);
    exit;

?>