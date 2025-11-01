<?php
// logout.php
include 'auth_functions.php';

$result = logoutUser();

// إظهار رسالة نجاح تسجيل الخروج
session_start();
$_SESSION['logout_message'] = 'تم تسجيل الخروج بنجاح';

header('Location: login.php');
exit();
?>