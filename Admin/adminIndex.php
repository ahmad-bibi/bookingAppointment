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
      max-height: 100vh;
  width: 100%;
      object-fit: cover;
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

                <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel" data-interval="2000">
          <ol class="carousel-indicators">
            <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
          </ol>
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="../assets/img/a.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
              <img src="../assets/img/a1.png" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
              <img src="../assets/img/a2.png" class="d-block w-100" alt="...">
            </div>
          </div>
          <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">السابق</span>
          </a>
          <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">التالي</span>
          </a>
        </div>

        <!-- Text categories -->
        <div class="container mt-4">
    
          <div class="row">
            <div class="col-md-12">
              <div class="text-category" id="category1">
                <h2>فئات الشركات</h2>
                <p>يقدم موقع <strong>دبرني</strong> مجموعة واسعة من الفئات التي تشمل الشركات والخدمات المتنوعة. سواء كنت تبحث عن عيادات طبية، صالونات تجميل، مطاعم، أو حتى خدمات منزلية، نوفر لك جميع الفئات تحت سقف واحد لسهولة الوصول والحجز.</p>
              </div>
              <div class="text-category" id="category2">
                <h2>طريقة الحجز</h2>
                <p>عملية الحجز في <strong>دبرني</strong> سهلة وبسيطة. كل ما عليك فعله هو اختيار الفئة المناسبة، ثم تحديد الخدمة المطلوبة، واختيار الموعد المناسب لك. بعد ذلك، يمكنك تأكيد الحجز والدفع عبر الإنترنت باستخدام أي من طرق الدفع المتاحة.</p>
              </div>
              <div class="text-category" id="category3">
                <h2>طرق الدفع</h2>
                <p>يقبل <strong>دبرني</strong> عدة طرق للدفع لتسهيل العملية على العملاء. يمكنك الدفع باستخدام البطاقة الائتمانية، بطاقة الخصم، أو عبر التحويل البنكي. نسعى دائمًا لتوفير خيارات دفع آمنة وسهلة لتلبية احتياجاتك.</p>
              </div>
              <div class="text-category" id="category4">
                <h2>سياسة الالتزام بالحجز</h2>
                <p>الالتزام بالحجوزات المؤكدة هو جزء أساسي من سياسة <strong>دبرني</strong>. في حال عدم الالتزام بالحجز، نحتفظ بالحق في حذف حسابك أو عدم استرداد الرسوم المدفوعة. لذا نرجو منك التأكد من قدرتك على الالتزام بالموعد المحدد لتجنب أي مشاكل.</p>
              </div>
            </div>
          </div>
        </div>
      </main>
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