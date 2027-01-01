<?php
require_once ("../config.php");
require_once ("../function.php");
if (!isset($_SESSION['Username'])) {
    header("Location: ../Login.php");
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Dashboard - Brand</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i&amp;display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Cookie">
    <link rel="stylesheet" href="../assets/fonts/fontawesome-all.min.css">
    <link rel="stylesheet" href="../assets/fonts/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/fonts/ionicons.min.css">
    <link rel="stylesheet" href="../assets/fonts/fontawesome5-overrides.min.css">
    <link rel="stylesheet" href="../assets/css/Footer-Dark-icons.css">
    <link rel="stylesheet" href="../assets/css/Hero-Clean-images.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css">
    <link rel="stylesheet" href="../assets/css/Pretty-Header-.css">
    <link rel="stylesheet" href="../assets/css/Simple-Bootstrap-Chat.css">
    <link rel="stylesheet" href="../dist/css/style.css">

    <style>
    .chat-btn{
        background-color: #ff8800;
        color: white;
        position: fixed;
        bottom: 15px;
        right: 60px;
        border-radius: 50%;
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        border: none;
        cursor: pointer;
        
        
    }

    .btn-orange {
            background-color: orange;
            border-color: orange;
            color: white;
            bottom: 50px;
        right: 30px;
        border-radius: 30%;
        width: 90px;
        height: 40px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        border: none;
        
        }
        .btn-orange:hover {
            background-color: darkorange;
            border-color: darkorange;

        }


    </style>
       
</head>

<body id="page-top">
    <div id="wrapper">
        <nav class="navbar navbar-dark align-items-start sidebar sidebar-dark accordion bg-gradient-primary p-0" style="background: var(--bs-orange);">
                <div class="container-fluid d-flex flex-column p-0"><a class="navbar-brand d-flex justify-content-center align-items-center sidebar-brand m-0" href="#">
                        <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-ticket-alt"></i></div>
                        <div class="sidebar-brand-text mx-3"><span>dabeerni</span>
                    </div>
                    
                    </a>
                    <div class="sidebar-brand-text mx-3 text-white  ">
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
        echo " Welcome to " . htmlspecialchars($row['CompName']) . "<br>";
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
                        <div class="container-fluid"><button class="btn btn-link d-md-none rounded-circle me-3" id="sidebarToggleTop" type="button"><i class="fas fa-bars" style="color: var(--bs-orange);"></i></button>
                            <form class="d-none d-sm-inline-block me-auto ms-md-3 my-2 my-md-0 mw-100 navbar-search">
                                <div class="input-group"><input class="bg-light form-control border-0 small" type="text" placeholder="Search for ..."><button class="btn btn-primary py-0" type="button" style="background: var(--bs-orange);border-color: rgb(255,255,255);border-top-color: rgb(255,;border-right-color: 255,;border-bottom-color: 255);border-left-color: 255,;"><i class="fas fa-search"></i></button></div>
                            </form>
                            <ul class="navbar-nav flex-nowrap ms-auto">
                                <li class="nav-item dropdown d-sm-none no-arrow"><a class="dropdown-toggle nav-link" aria-expanded="false" data-bs-toggle="dropdown" href="searh.php"><i class="fas fa-search"></i></a>
                                    <div class="dropdown-menu dropdown-menu-end p-3 animated--grow-in" aria-labelledby="searchDropdown">
                                        <form class="me-auto navbar-search w-100">
                                            <div class="input-group"><input class="bg-light form-control border-0 small" type="text" placeholder="Search for ...">
                                                <div class="input-group-append"><button class="btn btn-primary py-0" type="button"><i class="fas fa-search"></i></button></div>
                                            </div>
                                        </form>
                                    </div>
                                </li>
                                <li class="nav-item dropdown no-arrow mx-1">
                                    <div class="nav-item dropdown no-arrow"><a class="dropdown-toggle nav-link" aria-expanded="false" data-bs-toggle="dropdown" href="#"><span class="badge bg-danger badge-counter">3+</span><i class="fas fa-bell fa-fw"></i></a>
                                        <div class="dropdown-menu dropdown-menu-end dropdown-list animated--grow-in">
                                            <h6 class="dropdown-header">alerts center</h6><a class="dropdown-item d-flex align-items-center" href="#">
                                                <div class="me-3">
                                                    <div class="bg-primary icon-circle"><i class="fas fa-file-alt text-white"></i></div>
                                                </div>
                                                <div><span class="small text-gray-500">December 12, 2019</span>
                                                    <p>A new monthly report is ready to download!</p>
                                                </div>
                                                </a><a class="dropdown-item d-flex align-items-center" href="#">
                                                <div class="me-3">
                                                    <div class="bg-success icon-circle"><i class="fas fa-donate text-white"></i></div>
                                                </div>
                                                <div><span class="small text-gray-500">December 7, 2019</span>
                                                    <p>$290.29 has been deposited into your account!</p>
                                                </div>
                                            </a><a class="dropdown-item d-flex align-items-center" href="#">
                                                <div class="me-3">
                                                    <div class="bg-warning icon-circle"><i class="fas fa-exclamation-triangle text-white"></i></div>
                                                </div>
                                                <div><span class="small text-gray-500">December 2, 2019</span>
                                                    <p>Spending Alert: We've noticed unusually high spending for your account.</p>
                                                </div>
                                            </a><a class="dropdown-item text-center small text-gray-500" href="showalerts.php">Show All Alerts</a>
                                        </div>
                                    </div>
                                </li>
                                <li class="nav-item dropdown no-arrow">
                                    <div class="nav-item dropdown no-arrow"><a class="dropdown-toggle nav-link" aria-expanded="false" data-bs-toggle="dropdown" href="#"><img class="border rounded-circle img-profile" src="assets/img/avatars/avatar1.jpeg"></a>
                                            <div class="dropdown-menu shadow dropdown-menu-end animated--grow-in">
                                                <a class="dropdown-item" href="companyprofile.php"><i class="fas fa-user fa-sm fa-fw me-2 text-gray-400"></i>&nbsp;Profile</a>
                                                <a class="dropdown-item" href="../forgot-password.php"><i class="fas fa-key fa-sm fa-fw me-2 text-gray-400"></i>&nbsp;Chang password</a>
                                                <a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i>&nbsp;Logout</a>
                                            </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                </nav>

           
                <div class="container-fluid">
                    <h3 class="text-dark mb-4">Appointment</h3>
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <p class="text-primary m-0 fw-bold">Date Added</p>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive table mt-2" id="dataTable" role="grid" aria-describedby="dataTable_info">
                                <table class="table my-0" id="dataTable">
                                    <thead>
                                        <tr>
                                            <th>date</th>
                                            <th>time</th>
                                            <th>Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    <?php

                                    // جلب معرف الحساب الخاص بالمستخدم من الجلسة
                                    
                                    
                                    $sql = "SELECT * FROM appointment
                                    JOIN company ON company.CompID = appointment.CompID
                                    JOIN account ON company.AccID = account.AccID
                                    WHERE company.AccID = $AccID and AppDate > now() - INTERVAL 2 DAY
                                    ORDER BY AppDate DESC ,AppTime DESC";
                                    $result = $con->query($sql);

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {

                                            echo "<tr>";
                                           
                                            echo "<td id='AppTime'>" . htmlspecialchars($row['AppDate']) . "</td>";
                                            echo "<td id='AppTime'>" . htmlspecialchars($row['AppTime']) . "</td>";
                                            echo "<td id='AppDetails'>" . htmlspecialchars($row['AppDetails']) . "</td>";
                                            echo "</tr>";
                                        }
                                    
                                    
                                    } else {
                                        echo "No Data to show";
                                    }
                                    ?>




                                         
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3">
                             <!-- Modal تعديل بروفايل-->
                             <div class="mt-3">
                                <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#addUserModal"> ADD</button>
                            </div>

                            <?php

// بدء الجلسة إذا لم تكن قد بدأت
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// التحقق من تسجيل الدخول
if (!isset($_SESSION['Username'])) {
    header("Location: ../Login.php");
    exit();
}

// التحقق من إرسال النموذج
if (isset($_POST['btn_add'])) {
     $AccID = $_SESSION['AccID'];
    $AppTime = trim($_POST['AppTime']);
    $AppDate = trim($_POST['AppDate']);
    $AppDetails = trim($_POST['AppDetails']);

    // تحقق من أن جميع الحقول تحتوي على بيانات
    if (!empty($AccID) && !empty($AppTime) && !empty($AppDate) && !empty($AppDetails)) {
        // التحقق من اتصال قاعدة البيانات
        if (!$con) {
            die("Connection failed: " . mysqli_connect_error());
        }
       
        // استخدام معاملات مهيأة (Prepared Statements) لإدخال البيانات
        $sql = "INSERT INTO appointment (CompID, AppTime, AppDate, AppDetails) 
                VALUES ( (SELECT Company.CompID 
                                FROM Company 
                                JOIN account ON Company.AccID = account.AccID 
                                WHERE account.AccID = ?) , ?, ?, ?)";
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








                                                    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="addUserModalLabel">ADD</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <form method="POST" action="">
                                                                        <div class="mb-3">
                                                                            <label for="phone" class="form-label">Time</label>
                                                                            <input type="time" class="form-control" id="AppTime" name="AppTime" required>
                                                                        </div> 
                                                                        <div class="mb-3">
                                                                            <label for="phone1" class="form-label">Date</label>
                                                                            <input type="date" class="form-control" id="AppDate"  name="AppDate"required>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label for="phone2" class="form-label">Details</label>
                                                                            <input type="text" class="form-control" id="AppDetails" name="AppDetails" required>
                                                                        </div> 

                                                                        <br><br>
                                                                        <button type="submit" class="btn btn-primary" id="btn_add" name="btn_add">Add</button>


                                                                    </form> 
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>

                
 
    
            <div class="container-fluid">
                    <h3 class="text-dark mb-4">BOOK YOURS</h3>
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <p class="text-primary m-0 fw-bold">Data</p>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive table mt-2" id="dataTable" role="grid" aria-describedby="dataTable_info">
                                <table class="table my-0" id="dataTable">
                                    <thead>
                                        <tr>
                                            <th>name</th>
                                            <th>Phone</th>
                                            <th>date</th>
                                            <th>time</th>
                                            <th>Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    <?php

                                    // جلب معرف الحساب الخاص بالمستخدم من الجلسة
                                    
                                    
                                    $sql = "SELECT * FROM appointment
                                    JOIN company ON company.CompID = appointment.CompID
                                    JOIN client ON client.ClientID = appointment.ClientID
                                    JOIN account ON company.AccID = account.AccID
                                    WHERE company.AccID = $AccID and AppDate > now() - INTERVAL 2 DAY ORDER BY AppDate DESC ,AppTime DESC";
                                    $result = $con->query($sql);

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {

                                            echo "<tr>";
                                            echo "<td id='AppTime'>" . htmlspecialchars($row['Fname']) ." ".  htmlspecialchars($row['Mname']) ." ". htmlspecialchars($row['Lname']) .  "</td>";
                                            echo "<td id='AppTime'>" . htmlspecialchars($row['Clientphone']) . "</td>";
                                            echo "<td id='AppTime'>" . htmlspecialchars($row['AppDate']) . "</td>";
                                            echo "<td id='AppTime'>" . htmlspecialchars($row['AppTime']) . "</td>";
                                            echo "<td id='AppDetails'>" . htmlspecialchars($row['AppDetails']) . "</td>";
                                            echo "</tr>";
                                        }
                                    
                                    
                                    } else {
                                        echo "No Data to show";
                                    }
                                    ?>




                                         
                                    </tbody>
                                </table>
                            </div>

   





                
            </div>
        </div>
    </div>

    <footer class="site-footer has-top-divider">
        <div class="container">
            <div class="site-footer-inner">
                
            <div class="brand footer-brand">
                    <a href="#">
                        <img class="asset-light" src="/assets/img/d.svg" alt="">
                        <img class="asset-dark" src="dist/images/logo-dark.svg" alt="Logo">
                    </a>
                </div>
                <ul class="footer-links list-reset">
                    <li>
                        <a href="contact.php">Contact</a>
                    </li>
                    <li>
                        <a href="info.php">About Us</a>
                    </li>
                    <li>
                        <a href="login.php">Login</a>
                    </li>
                </ul>
                <ul class="footer-social-links list-reset">
                    <li>
                        <a href="#">
                            <span class="screen-reader-text">Facebook</span>
                            <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6.023 16L6 9H3V6h3V4c0-2.7 1.672-4 4.08-4 1.153 0 2.144.086 2.433.124v2.821h-1.67c-1.31 0-1.563.623-1.563 1.536V6H13l-1 3H9.28v7H6.023z" fill="#FFF"/>
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span class="screen-reader-text">Twitter</span>
                            <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16 3c-.6.3-1.2.4-1.9.5.7-.4 1.2-1 1.4-1.8-.6.4-1.3.6-2.1.8-.6-.6-1.5-1-2.4-1-1.7 0-3.2 1.5-3.2 3.3 0 .3 0 .5.1.7-2.7-.1-5.2-1.4-6.8-3.4-.3.5-.4 1-.4 1.7 0 1.1.6 2.1 1.5 2.7-.5 0-1-.2-1.5-.4C.7 7.7 1.8 9 3.3 9.3c-.3.1-.6.1-.9.1-.2 0-.4 0-.6-.1.4 1.3 1.6 2.3 3.1 2.3-1.1.9-2.5 1.4-4.1 1.4H0c1.5.9 3.2 1.5 5 1.5 6 0 9.3-5 9.3-9.3v-.4C15 4.3 15.6 3.7 16 3z" fill="#FFF"/>
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span class="screen-reader-text">Google</span>
                            <svg width="16" height="16" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.9 7v2.4H12c-.2 1-1.2 3-4 3-2.4 0-4.3-2-4.3-4.4 0-2.4 2-4.4 4.3-4.4 1.4 0 2.3.6 2.8 1.1l1.9-1.8C11.5 1.7 9.9 1 8 1 4.1 1 1 4.1 1 8s3.1 7 7 7c4 0 6.7-2.8 6.7-6.8 0-.5 0-.8-.1-1.2H7.9z" fill="#FFF"/>
                            </svg>
                        </a>
                    </li>
                </ul>
                <div class="footer-copyright">&copy; 2024 Dbrni, all rights reserved</div>
            </div>
        </div>
        
        <!-- whatsapp-->
        <div>
                <div class="row padMar vichomChat d-none">
                    <div class="col-12 col-xl-12 padMar text-end">
                        <h5 class="text-primary padMar margenesCajas"><i class="icon ion-android-arrow-dropleft"></i>&nbsp; Hide messages</h5>
                    </div>
                    <div class="col-12 col-xl-12 padMar">
                        <p class="text-muted margenesCompletas10px"><strong class="text-primary">USUARIO:</strong><strong>&nbsp;</strong>kjflskjflksfjs fslñfksdñlfkñlsdf fs´ñlf´dsñlf´dsñlf f´sñdflsd´fñldsf´sd fsdñflsd´ñfl</p>
                        <p class="text-muted margenesCompletas10px"><strong class="text-primary">AGENTE:</strong><strong>&nbsp; </strong>gdlkkgdlgñldf gdlkkgldkfgkdkgk ytrmn,trmn fdkllkgdlkgd m,yrt &nbsp;ytrolkm,.,gd</p>
                        <p class="text-muted margenesCompletas10px"><strong class="text-primary">USUARIO:</strong><strong>&nbsp;</strong>kjflskjflksfjs fslñfksdñlfkñlsdf fs´ñlf´dsñlf´dsñlf f´sñdflsd´fñldsf´sd fsdñflsd´ñfl</p>
                        <p class="text-muted margenesCompletas10px"><strong class="text-primary">AGENTE:</strong><strong>&nbsp; </strong>gdlkkgdlgñldf gdlkkgldkfgkdkgk ytrmn,trmn fdkllkgdlkgd m,yrt &nbsp;ytrolkm,.,gd</p>
                        <p class="text-muted margenesCompletas10px"><strong class="text-primary">USUARIO:</strong><strong>&nbsp;</strong>kjflskjflksfjs fslñfksdñlfkñlsdf fs´ñlf´dsñlf´dsñlf f´sñdflsd´fñldsf´sd fsdñflsd´ñfl</p>
                    </div>
                    <div class="col-11 col-sm-11 col-md-11 col-lg-11 col-xl-11 padMar margenesCompletas10px"><input class="form-control-sm vichomChatInput" type="text" placeholder="Write your message"><button class="btn btn-primary mx-auto d-block margenesTxts" type="button">SEND</button></div>
                </div><button class="btn btn-primary btn-Oscuro chat-btn " data-bss-hover-animate="tada" type="button" data-bs-toggle="modal" data-bs-target="#modalChat" style="border-radius: 128.6px;width: 45.75px;height: 47px;background: #00ff0a;border-color: rgb(255, 255, 255);border-top-color: rgb(255,;border-right-color: 255,;border-bottom-color: 255);border-left-color: 255,;"><i class="fab fa-whatsapp" style="font-size: 28px;margin-top: 2px;margin-left: -1px;"></i></button>
                <div class="modal left fade in vichomChat" role="dialog" tabindex="-1" id="modalChat" aria-labelledby="modalChatLabel">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <div class="col-12 col-lg-12 col-xl-12 padMar text-end">
                                    <h5 class="text-primary padMar margenesCajas pointer" data-bs-dismiss="modal"><i class="icon ion-android-arrow-dropleft"></i>&nbsp; Hide messages</h5>
                                </div><button type="button" class="btn-close d-none" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="col-12 col-xl-12 padMar">
                                    <p class="text-muted margenesCompletas10px"><strong class="text-primary">USUARIO:</strong><strong>&nbsp;</strong>kjflskjflksfjs fslñfksdñlfkñlsdf fs´ñlf´dsñlf´dsñlf f´sñdflsd´fñldsf´sd fsdñflsd´ñfl</p>
                                    <p class="text-muted margenesCompletas10px"><strong class="text-primary">AGENTE:</strong><strong>&nbsp; </strong>gdlkkgdlgñldf gdlkkgldkfgkdkgk ytrmn,trmn fdkllkgdlkgd m,yrt &nbsp;ytrolkm,.,gd</p>
                                    <p class="text-muted margenesCompletas10px"><strong class="text-primary">USUARIO:</strong><strong>&nbsp;</strong>kjflskjflksfjs fslñfksdñlfkñlsdf fs´ñlf´dsñlf´dsñlf f´sñdflsd´fñldsf´sd fsdñflsd´ñfl</p>
                                    <p class="text-muted margenesCompletas10px"><strong class="text-primary">AGENTE:</strong><strong>&nbsp; </strong>gdlkkgdlgñldf gdlkkgldkfgkdkgk ytrmn,trmn fdkllkgdlkgd m,yrt &nbsp;ytrolkm,.,gd</p>
                                    <p class="text-muted margenesCompletas10px"><strong class="text-primary">USUARIO:</strong><strong>&nbsp;</strong>kjflskjflksfjs fslñfksdñlfkñlsdf fs´ñlf´dsñlf´dsñlf f´sñdflsd´fñldsf´sd fsdñflsd´ñfl</p>
                                </div>
                            </div>
                
                            <div class="modal-footer">
                                <div class="col-11 col-sm-11 col-md-11 col-lg-11 col-xl-11 padMar margenesCompletas10px"><input class="form-control-sm vichomChatInput" type="text" placeholder="Write your message"><button class="btn btn-primary mx-auto d-block margenesTxts" type="button">SEND</button></div>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <a class="border rounded d-inline scroll-to-top" href="#page-top"><i class="fas fa-angle-up"></i></a>

        </div>
    </footer>
    <script src="../assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/js/chart.min.js"></script>
    <script src="../assets/js/bs-init.js"></script>
    <script src="../assets/js/theme.js"></script>
    
</body>

</html>




















 