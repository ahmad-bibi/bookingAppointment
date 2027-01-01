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
    <style>
    body {
    
      background-color: #f8f9fa;
    }
    .carousel img {
      max-height: 300px;
  width: 100%;
      object-fit: fill;
    }
    .text-category h2 {
      color: #ff6600; /* لون برتقالي */
      font-size: 1.75em;
      margin-top: 20px;
      text-align: center;
    }
    .text-category p {
      font-size: 1.1em;
      line-height: 1.6;
      color: #555;
      text-align: justify;
      margin: 10px 0;
    }
    .text-category {
      padding: 20px;
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      margin-bottom: 20px;
      display: none; /* إخفاء العناصر في البداية */
    }
    .section-title {
      text-align: center;
      margin-top: 40px;
      color: #ff6600;
    }
  </style>
</head>

<body id="page-top">
    <div id="wrapper">
        <nav class="navbar navbar-dark align-items-start sidebar sidebar-dark accordion bg-gradient-primary p-0" style="background: var(--bs-orange);">
            <div class="container-fluid d-flex flex-column p-0">
                <a class="navbar-brand d-flex justify-content-center align-items-center sidebar-brand m-0" href="adminIndex.php">
                    <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-ticket-alt"></i></div>
                    <div class="sidebar-brand-text mx-3"><span>Dabeerni</span></div>

                </a>
                <div class="sidebar-brand-text mx-3">Welcome <?php   echo  $_SESSION['Username'];?></div>
                <hr class="sidebar-divider my-0">
                <ul class="navbar-nav text-light" id="accordionSidebar">
                    <li class="nav-item"><a class="nav-link" href="add-user.php"><span>add user</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="appointment_audit.php"><span>appointment_audit</span></a></li>
                    <li class="nav-item">
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseMaintenance" aria-expanded="true" aria-controls="collapseMaintenance"><span>maitenamce</span>
                        </a>
                            <div id="collapseMaintenance" class="collapse" aria-labelledby="headingMaintenance" data-bs-parent="#accordionSidebar">
                                <div class="bg-white py-2 collapse-inner rounded">
                                    <a class="collapse-item" href="backup.php"> Backup</a>
                                    <a class="collapse-item" href="restore.php"> restore_backup</a>
                                </div>
                            </div>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="forgot-password.php"><span>change Password</span></a></li>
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
                                                <button class="btn btn-primary py-0 active" type="button"><i class="fas fa-search"></i></button>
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
                    <h3 class="text-dark mb-4"> after Appointment Update </h3>
                    <div class="card shadow">
                        <div class="card-header py-3">
                            <p class="text-primary m-0 fw-bold">appointment Table</p>
                        </div>
                        <div class="card-body">
                            <table class="table my-0" id="dataTable">
                                <thead>
                                    <tr>
                                        <th>Appointment ID</th>
                                        <th >company ID</th>
                                        <th>company Name</th>
                                        <th>client ID</th>
                                        <th>change date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    require_once ("../config.php");
                                    require_once ("../function.php");
                                    $sql = "SELECT * FROM appointment_audit JOIN company ON company.CompID=appointment_audit.CompID ORDER BY chang_date DESC";
                                    $result = $con->query($sql);

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td id='editUsername'>" . $row['AppID'] . "</td>";
                                            echo "<td id='editUsername'>" . $row['CompID'] . "</td>";
                                            echo "<td id='CompName'>" . $row['CompName'] . "</td>";
                                            echo "<td id='editEmail'>" . $row['ClientID'] . "</td>";
                                            echo "<td id='editAccessLevel'>" . $row['chang_date'] . "</td>";
                                            echo "<td>";
                                            echo "</td>";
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
                
  </div>
  </div></div>
                </footer>
        </div>
        <a class="border rounded d-inline scroll-to-top" href="#page-top"><i class="fas fa-angle-up"></i></a>
    </div>
    <script src="../assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/js/chart.min.js"></script>
    <script src="../assets/js/bs-init.js"></script>
    <script src="../assets/js/theme.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

  <script>
    $(document).ready(function(){
      var categories = ['#category1', '#category2', '#category3', '#category4'];
      var currentIndex = 0;

      function showNextCategory() {
        $(categories[currentIndex]).fadeOut(1000, function() {
          currentIndex = (currentIndex + 1) % categories.length;
          $(categories[currentIndex]).fadeIn(1000, function() {
            setTimeout(showNextCategory, 2000); // تغيير النص كل 5 ثوانٍ
          });
        });
      }

      $(categories[currentIndex]).fadeIn(1000, function() {
        setTimeout(showNextCategory, 2000); // بدء العرض النصي
      });
    });
  </script>
  
</body>

</html>