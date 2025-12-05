<?php
session_start();
session_unset();
session_destroy();
header("Location: /crm-ticket-system/public/login.php");
exit;
?>
