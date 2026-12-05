<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["user_type"] !== "student") {
    header("Location: login.php");
    exit;
}

// تحويل الطالب إلى صفحة عرض طلباته
header("Location: my_requests.php");
exit;
?>