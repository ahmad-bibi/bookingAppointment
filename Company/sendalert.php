<?php 
require_once("../config.php");
require_once("../function.php");
 if(!isset($_SESSION['Username']))  {header("Location: ../Login.php");}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>User</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i&amp;display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Cookie">
    <link rel="stylesheet" href="../assets/fonts/fontawesome-all.min.css">
    <link rel="stylesheet" href="../assets/css/Footer-Dark-icons.css">
    <link rel="stylesheet" href="../assets/css/Hero-Clean-images.css">
    <link rel="stylesheet" href="../assets/css/Pretty-Header-.css">
    <link rel="stylesheet" href="../assets/css/Simple-Bootstrap-Chat.css">
   
 
</head>

<body id="page-top">
    <div id="wrapper">
    <nav class="navbar navbar-dark align-items-start sidebar sidebar-dark accordion bg-gradient-primary p-0" style="background: var(--bs-orange);">
                <div class="container-fluid d-flex flex-column p-0"><a class="navbar-brand d-flex justify-content-center align-items-center sidebar-brand m-0" href="#">
                        <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-ticket-alt"></i></div>
                        <div class="sidebar-brand-text mx-3"><span>dabeerni</span>
                    </div>
                    
                    </a>
                    <div class="sidebar-brand-text mx-3">
                    <?php
// التحقق من أن المستخدم قام بتسجيل الدخول
if (!isset($_SESSION['AccID'])) {
    die("You must be logged in to view this page.");
}

// جلب معرف الحساب الخاص بالمستخدم من الجلسة
$AccID = $_SESSION['AccID'];

// التحقق من الاتصال بقاعدة البيانات
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// استعلام لجلب المواعيد الخاصة بالعميل الذي قام بتسجيل الدخول
$sql = "SELECT 
            company.CompID,CompName
        FROM company
        JOIN account ON company.AccID = account.AccID
        WHERE account.AccID = ?";

// إعداد الاستعلام
$stmt = $con->prepare($sql);
if (!$stmt) {
    die("Error preparing statement: " . $con->error);
}

// ربط المعاملات
$stmt->bind_param("i", $AccID);

// تنفيذ الاستعلام
if (!$stmt->execute()) {
    die("Error executing statement: " . $stmt->error);
}

// جلب النتائج
$result = $stmt->get_result();

// عرض النتائج
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo " Welcome " . htmlspecialchars($row['CompName']) . "<br>";
    }
} else {
    echo "No data found.";
}


?>

</div>
                    <hr class="sidebar-divider my-0">
                    <ul class="navbar-nav text-light" id="accordionSidebar">
                    <li class="nav-item"><a class="nav-link " href="companyindex.php"><i class="fas fa-tachometer-alt"></i><span>Home</span></a></li>
                    <li class="nav-item"><a class="nav-link active" href="AddAppointment.php"><i class="fas fa-table"></i><span>Add Appointment</span></a></li>
                    <li class="nav-item"><a class="nav-link " href="sendalert.php"><i class="fas fa-tachometer-alt"></i><span>send alert</span></a></li>
 
                    </ul>
                    <div class="text-center d-none d-md-inline"><button class="btn rounded-circle border-0" id="sidebarToggle" type="button"></button></div>
                </div>
        </nav>
        <div class="d-flex flex-column" id="content-wrapper">
            <div id="content">
                <nav class="navbar navbar-light navbar-expand bg-white shadow mb-4 topbar static-top">
                    <div class="container-fluid">
                        <button class="btn btn-link d-md-none rounded-circle me-3" id="sidebarToggleTop" type="button">
                            <i class="fas fa-bars" style="color: var(--bs-orange);"></i>
                        </button>
                        <form class="d-none d-sm-inline-block me-auto ms-md-3 my-2 my-md-0 mw-100 navbar-search">
                            <div class="input-group">
                                <input class="bg-light form-control border-0 small" type="text" placeholder="Search for ...">
                                <button class="btn btn-primary py-0" type="button" style="background: var(--bs-orange);border-color: rgb(255,255,255);border-top-color: rgb(255,255,255);border-right-color: 255,;border-bottom-color: (255,255,255);border-left-color: 255,;">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                        <ul class="navbar-nav flex-nowrap ms-auto">
                            <li class="nav-item dropdown d-sm-none no-arrow">
                                <a class="dropdown-toggle nav-link" aria-expanded="false" data-bs-toggle="dropdown" href="#"><i class="fas fa-search"></i></a>
                                <div class="dropdown-menu dropdown-menu-end p-3 animated--grow-in" aria-labelledby="searchDropdown">
                                    <form class="me-auto navbar-search w-100">
                                        <div class="input-group">
                                            <input class="bg-light form-control border-0 small" type="text" placeholder="Search for ...">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary py-0" type="button"><i class="fas fa-search"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </li>
                        </ul>
                        <div> <a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt fa-sm fa-fw me-2 "></i>&nbsp;Logout</a></div>

                    </div>
                </nav>
                <div class="container-fluid">
                    <h3 class="text-dark mb-4">Send Notification</h3>
                    <!-- محتوى الصفحة هنا -->
                     <?php

// التحقق من إرسال النموذج
if (isset($_POST['btn_send'])) {
    

   $alertdetails = trim($_POST['AlertDetails']);

   // تحقق من أن جميع الحقول تحتوي على بيانات
   if (!empty($AlertDetails)) {
       // التحقق من اتصال قاعدة البيانات
       if (!$con) {
           die("Connection failed: " . mysqli_connect_error());
       }
      
       // استخدام معاملات مهيأة (Prepared Statements) لإدخال البيانات
       $sql = "INSERT INTO alerts  
                set ";
       $stmt = $con->prepare($sql);
       $stmt->bind_param("isss", $AccID, $AppTime, $AppDate, $AppDetails);

       // تنفيذ الاستعلام والتحقق من نجاح العملية
       if ($stmt->execute()) {
           echo "<script> window.location.href='AddAppointment.php';</script>";
       } else {
           echo "<script>alert('Error: " . $stmt->error . "');</script>";
       }

       // إغلاق المعامل والاتصال
       $stmt->close();
       mysqli_close($con);
   } else {
       echo "<script>alert('Please fill all the fields');</script>";
   }
}
    



                     ?>
                    <form method='post'>
                        <div class="mb-3">
                            <label for="notificationTitle" class="form-label">Notice Title</label>
                            <input type="text" class="form-control" id="notificationTitle" placeholder="أدخل عنوان الإشعار" name="AlertDetails">
                        </div>
                        <div class="mb-3">
                            <label for="notificationMessage" class="form-label">Notification Message</label>
                            <textarea class="form-control" id="notificationMessage" rows="4" placeholder="Write Text Notification"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary  " name = "btn_send">Send</button>
                    </form>
                </div>
            </div>

            <footer class="bg-white sticky-footer">
                <footer class="text-center bg-dark"></footer>
                <div class="container my-auto">
                    <div class="text-center my-auto copyright"></div>
                </div>
            </footer>
        </div>
        <a class="border rounded d-inline scroll-to-top" href="#page-top"><i class="fas fa-angle-up"></i></a>
    </div>
    <script src="../assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/js/theme.js"></script>

</body>

</html>