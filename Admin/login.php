<?php
session_start();
if(empty($_SESSION['username'])){
if(!empty($_POST['username'])  &&  !empty($_POST['password']) && !empty($_POST['csrf']) ){
    require_once('./adminlogics.class.php');
    $obj = new adminlogics();
    $verification = $obj->login($_POST['username'],$_POST['password']);

    if(!empty($verification['status'])&& $verification['status']==1){
        $_SESSION['username']=$_POST['username'];
        $_SESSION['role']=$verification['role'];
        $_SESSION['dept']=$verification['dept'];
        $_SESSION['deptId']=$verification['deptId'];
        header('location: index.php');
    }
    else{
      $err = 'Invalid Credentials';
    }
  }

?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Starex university</title>
  <link rel="shortcut icon" type="image/png" href="./assets/images/starexlogo.png" />
  <link rel="stylesheet" href="./assets/css/styles.min.css" />
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <div
      class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                <h1 class="text-center">Admin</h1>
                <p class="text-danger text-center font-weight-bold"><?php if(!empty($err)){ echo $err; } ?></p>
                <form action="./login.php" method="post">
                  <input type="hidden"  name="csrf" value="querty#123" id="csrf" />
                  <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                  </div>
                  <div class="mb-4">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="exampleInputPassword1">
                  </div>
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                      <input class="form-check-input primary" type="checkbox" value="" id="flexCheckChecked" checked>
                      <label class="form-check-label text-dark" for="flexCheckChecked">
                        Remeber this Device
                      </label>
                    </div>
                  </div>
                  <input type="submit" name="submit" class="btn btn-primary w-100 py-8 fs-4 mb-4 rounded-2" value="Login"  id="">
                  <!-- <a href="./index.html" >Sign In</a> -->
                  <div class="d-flex align-items-center justify-content-center">
                    
                    <a class="text-primary fw-bold ms-2" href="../index.php">Go to Home</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="./assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="./assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
}else{
    header('location: index.php');
}
?>