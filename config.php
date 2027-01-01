<?php

ob_start();   //بدء عملية الاتصال
session_start();  //بدء الجلسة
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 3600)) {
    // الجلسة انتهت بسبب عدم النشاط
    session_unset();
    session_destroy();
} else {
    // تحديث توقيت آخر نشاط
    $_SESSION['LAST_ACTIVITY'] = time();
}
defined('DS') ? null : define('DS', DIRECTORY_SEPARATOR); 

defined('TEMPLATE_FRONT') ? null : define('TEMPLATE_FRONT', __DIR__ . DS . "templates/front");
defined('TEMPLATE_BACK') ? null : define('TEMPLATE_BACK', __DIR__ . DS . "templates/back");

defined('HOST') ? null : define('HOST', "localhost"); //اسم السيرفر الذي سنقوم بالاتصال به
defined('USER') ? null : define('USER', "root"); //اسم المستخدم
defined('PASS') ? null : define('PASS', ""); //كلمة المرور
defined('NAME') ? null : define('NAME', "dabeerniDB"); //اسم قاعدة البيانات

$con = mysqli_connect(HOST, USER ,PASS, NAME);

require_once("function.php");

if(!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}



?>
