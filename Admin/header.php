
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Instant Feedback System</title>
  <link rel="shortcut icon" type="image/png" href="./assets/images/starexlogo.png" />
  <link rel="stylesheet" href="./assets/css/styles.min.css" />
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
    <aside class="left-sidebar">
      <!-- Sidebar scroll-->
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="./index.php" class="text-nowrap logo-img">
            <!-- <h1>starex university</h1> -->
             <img src="./assets/images/starex.png" width="173px" alt="">
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">Menus</span>
            </li>
            <li class="sidebar-item">
             <a class="sidebar-link active <?php if(!empty($title) && $title=='home'){ echo "bg-warning"; } ?>" href="./index.php" aria-expanded="false">
                <span>
                  <i class="ti ti-layout-dashboard"></i>
                </span>
                <span class="hide-menu">Dashboard</span>
              </a>

              <?php if(!empty($_SESSION['role']) && $_SESSION['role']=='dean'){ ?>
              
              <a class="sidebar-link active <?php if(!empty($title) && $title=='dept'){ echo "bg-warning"; } ?>" href="./adddept.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Add Departments</span>
              </a>
              <a class="sidebar-link active <?php if(!empty($title) && $title=='user'){ echo "bg-warning"; } ?>" href="./adduser.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Add Users</span>
              </a>
              <a class="sidebar-link active <?php if(!empty($title) && $title=='acad'){ echo "bg-warning"; } ?>" href="./add_acad_year.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Add Academic year</span>
              </a>
              <a class="sidebar-link active <?php if(!empty($title) && $title=='classes'){ echo "bg-warning"; } ?>" href="./addclasses.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Add Classes</span>
              </a>
              <a class="sidebar-link active <?php if(!empty($title) && $title=='divisions'){ echo "bg-warning"; } ?>" href="./adddivision.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Add Divisions</span>
              </a>
              <a class="sidebar-link active <?php if(!empty($title) && $title=='courses'){ echo "bg-warning"; } ?>" href="./addcourse.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Add Course</span>
              </a>
              <a class="sidebar-link active <?php if(!empty($title) && $title=='batch'){ echo "bg-warning"; } ?>" href="./addbatch.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Add Batch</span>
              </a>
              <a class="sidebar-link active <?php if(!empty($title) && $title=='students'){ echo "bg-warning"; } ?>" href="./addstudent.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Add Students</span>
              </a>
              <a class="sidebar-link active <?php if(!empty($title) && $title=='ctm'){ echo "bg-warning"; } ?>" href="./addCTM.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Course Teacher Mapping</span>
              </a>


              <a class="sidebar-link active <?php if(!empty($title) && $title=='reports'){ echo "bg-warning"; } ?>" href="./reports.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Reports</span>
              </a>

              <a class="sidebar-link active <?php if(!empty($title) && $title=='feedback'){ echo "bg-warning"; } ?>" href="./activateFeedback.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Activate Feedback</span>
              </a>
              <?php } ?>

              <!-- Coordinator -->
              <?php if(!empty($_SESSION['role']) && $_SESSION['role']=='coordinator'){ ?>

              <a class="sidebar-link active <?php if(!empty($title) && $title=='user'){ echo "bg-warning"; } ?>" href="./adduser.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Add Users</span>
              </a>
              <a class="sidebar-link active <?php if(!empty($title) && $title=='students'){ echo "bg-warning"; } ?>" href="./addstudent.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Add Students</span>
              </a>
              <a class="sidebar-link active <?php if(!empty($title) && $title=='ctm'){ echo "bg-warning"; } ?>" href="./addCTM.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Course Teacher Mapping</span>
              </a>

              <a class="sidebar-link active <?php if(!empty($title) && $title=='reports'){ echo "bg-warning"; } ?>" href="./reports.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Reports</span>
              </a>

              <a class="sidebar-link active <?php if(!empty($title) && $title=='feedback'){ echo "bg-warning"; } ?>" href="./activateFeedback.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Activate Feedback</span>
              </a>


              <?php } ?>

              <?php if(!empty($_SESSION['role']) && $_SESSION['role']=='faculty'){ ?>
              <a class="sidebar-link active <?php if(!empty($title) && $title=='reports'){ echo "bg-warning"; } ?>" href="./reports.php" aria-expanded="false">
                <span>
                  <i class="ti ti-cards"></i>
                </span>
                <span class="hide-menu">Reports</span>
              </a>

              <?php } ?>




              <a class="sidebar-link active" href="./logout.php" aria-expanded="false">
                <span>
                  <i class="ti ti-logout"></i>
                </span>
                <span class="hide-menu">Logout</span>
              </a>
            </li>
            
            
          </ul>
          
        </nav>
        <!-- End Sidebar navigation -->
      </div>
      <!-- End Sidebar scroll-->
    </aside>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
      <header class="app-header">
        <nav class="navbar navbar-expand-lg navbar-light">
          <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
              <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
              </a>
            </li>
            
          </ul>
          <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
              <li>
                Welcom admin
              </li>
              
              <li class="nav-item dropdown">
                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  <img src="./assets/images/profile/user-1.jpg" alt="" width="35" height="35" class="rounded-circle">
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                  <div class="message-body">
                    
                    <a href="./logout.php" class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </nav>
      </header>
      <!--  Header End -->