<?php
ob_start();
session_start();
include("lib/dbconn.php");
session_destroy();
?>
<script>
location.href="index.php";
</script>


