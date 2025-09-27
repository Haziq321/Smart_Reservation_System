<?php
session_start();
session_destroy();
header("Location: /Smart_Reservation_System/index.php");
exit();
?>
