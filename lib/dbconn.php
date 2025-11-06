<?php
/* ---------------------- LOCAL DATABASE ------------------------------- */

define("DB_USER","root");			// MySQL database user
define("DB_PSW","");		// MySQL user password
define("DB_HOST","localhost");		// MySQL hostname
define("DB_DATABASE","erp");   		// MySQL database name

#---------------------Connnection-------------------------------------------
// Create connection
$con=mysqli_connect(DB_HOST,DB_USER,DB_PSW,DB_DATABASE);
if (!$con)
{
  die("DB Connection Error !!! : " . mysqli_error() );
}

?>