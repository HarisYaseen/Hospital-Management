<?php
session_start();
session_destroy();
header("Location: /hms/public/login.php");
exit;
