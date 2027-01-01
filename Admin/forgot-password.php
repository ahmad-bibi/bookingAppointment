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
    <title>Change Password</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>User</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i&amp;display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Cookie">
    <link rel="stylesheet" href="../assets/fonts/fontawesome-all.min.css">
    <link rel="stylesheet" href="../assets/css/Footer-Dark-icons.css">
    <link rel="stylesheet" href="../assets/css/Hero-Clean-images.css">
    <link rel="stylesheet" href="../assets/css/Pretty-Header-.css">
    <link rel="stylesheet" href="../assets/css/Simple-Bootstrap-Chat.css">

    <style>
        .body1 {
            background-color: rgba(180, 159, 159, 0.534);
        }
    </style>

</head>

<body class="body1">
    <div id="wrapper">
        <nav class="navbar navbar-dark align-items-start sidebar sidebar-dark accordion bg-gradient-primary p-0"
            style="background: var(--bs-orange);">
            <div class="container-fluid d-flex flex-column p-0">
                <a class="navbar-brand d-flex justify-content-center align-items-center sidebar-brand m-0"
                    href="adminIndex.php">
                    <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-ticket-alt"></i></div>
                    <div class="sidebar-brand-text mx-3"><span>Dabeerni</span></div>
                </a>
                <div class="sidebar-brand-text mx-3">Welcome <?php echo $_SESSION['Username']; ?></div>

                <hr class="sidebar-divider my-0">
                <ul class="navbar-nav text-light" id="accordionSidebar">
                    <li class="nav-item"><a class="nav-link" href="add-user.php"><span>add user</span></a></li>

                    <li class="nav-item">
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                            data-bs-target="#collapseMaintenance" aria-expanded="true"
                            aria-controls="collapseMaintenance">
                            <span>maitenamce</span>
                        </a>
                        <div id="collapseMaintenance" class="collapse" aria-labelledby="headingMaintenance"
                            data-bs-parent="#accordionSidebar">
                            <div class="bg-white py-2 collapse-inner rounded">

                                <a class="collapse-item" href="backup.php"> Backup</a>
                                <a class="collapse-item" href="restore.php"> restore_backup</a>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="forgot-password.php"><span>change Password</span></a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="sendalerts.php"><span>send alerts</span></a></li>

                </ul>
                <div class="text-center d-none d-md-inline">
                    <button class="btn rounded-circle border-0" id="sidebarToggle" type="button"></button>
                </div>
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
                                <input class="bg-light form-control border-0 small" type="text"
                                    placeholder="Search for ...">
                                <button class="btn btn-primary py-0" type="button"
                                    style="background: var(--bs-orange);border-color: rgb(255,255,255);border-top-color: rgb(255,255,255);border-right-color: 255,;border-bottom-color: (255,255,255);border-left-color: 255,;">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                        <ul class="navbar-nav flex-nowrap ms-auto">
                            <li class="nav-item dropdown d-sm-none no-arrow">
                                <a class="dropdown-toggle nav-link" aria-expanded="false" data-bs-toggle="dropdown"
                                    href="#"><i class="fas fa-search"></i></a>
                                <div class="dropdown-menu dropdown-menu-end p-3 animated--grow-in"
                                    aria-labelledby="searchDropdown">
                                    <form class="me-auto navbar-search w-100">
                                        <div class="input-group">
                                            <input class="bg-light form-control border-0 small" type="text"
                                                placeholder="Search for ...">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary py-0" type="button"><i
                                                        class="fas fa-search"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </li>
                        </ul>
                        <div> <a class="dropdown-item" href="logout.php"><i
                                    class="fas fa-sign-out-alt fa-sm fa-fw me-2 "></i>&nbsp;Logout</a></div>

                    </div>

                </nav>
                <div class="container ">
                    <div class="row justify-content-center">
                        <div class="col-md-9 col-lg-12 col-xl-10">
                            <div class="card shadow-lg o-hidden border-0 my-5 ">
                                <div class="card-body p-0">
                                    <div class="row">
                                        <div class="col-lg-6 d-none d-lg-flex">
                                            <div class="flex-grow-1 bg-password-image"
                                                style="background-image: url(&quot;../assets/img/dd.jpg&quot;);"></div>
                                        </div>
                                       
                                        <div class="col-lg-6">
                                            <div class="p-5">
                                                <form class="user" method="post">

                                                    <div class="mb-3"><input class="form-control form-control-user"
                                                            type="password" placeholder="Old Password"
                                                            name="old_password"></div>
                                                    <div class="mb-3"><input class="form-control form-control-user"
                                                            type="password" placeholder="New Password"
                                                            name="new_password"></div>
                                                    <div class="mb-3"><input class="form-control form-control-user"
                                                            type="password" placeholder="Confirm Password"
                                                            name="confirm_password"></div>
                                                    <button class="btn btn-primary d-block btn-user w-100"
                                                        type="submit">Reset Password</button>
                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                        // اسحب اسم المستخدم من الـ session
                                        $username = $_SESSION['Username'];

                                        // اتصل بقاعدة البيانات
                                        $servername = "localhost";
                                        $username_db = "root";
                                        $password_db = "";
                                        $dbname = "dabeernidb";

                                        try {
                                            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username_db, $password_db);
                                            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                                            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                                                $old_password = $_POST['old_password'];
                                                $new_password = $_POST['new_password'];
                                                $confirm_password = $_POST['confirm_password'];

                                                // التحقق من تطابق كلمة المرور القديمة وتحديث كلمة المرور الجديدة إذا تطابقت
                                                $stmt = $conn->prepare("SELECT * FROM Account WHERE Username = :username");
                                                $stmt->bindParam(':username', $username);
                                                $stmt->execute();
                                                $user = $stmt->fetch();


                                                if ($new_password == $confirm_password) {
                                                    $update_stmt = $conn->prepare("UPDATE Account SET Password = :password WHERE Username = :username");
                                                    $update_stmt->bindParam(':password', $new_password);
                                                    $update_stmt->bindParam(':username', $username);
                                                    $update_stmt->execute();
                                                    echo "<center><p style='color:orange;'>Password Changed Successfully</p></center>";
                                                } else {
                                                    echo "<center><p style='color:red;'>Password Doesn't Match</p></center>";
                                                }
                                            } 

                                        } catch (PDOException $e) {
                                            echo "Error: " . $e->getMessage();
                                        }

                                        $conn = null;
                                        ?>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
                <footer class="bg-white sticky-footer">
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