<?php
include("lib/dbconn.php");
$TABLE=$_REQUEST['table'];
$IDFIELD=$_REQUEST['id_field'];
$CON=$IDFIELD."='".$_REQUEST['del_id']."'";
mysqli_query($con,"UPDATE ".$TABLE." SET IsDel=1 where ".$CON); 

?>