<?php
// if(!empty($_GET['dept']) && !empty($_GET['class']) && !empty($_GET['batch']) && !empty($_GET['division'])){

session_start();
if(empty($_SESSION['student'])){
if(!empty($_POST['username'])  &&  !empty($_POST['password']) && !empty($_POST['csrf']) ){
  if(!empty($_GET['dept']) ){
    if($_POST['username']==$_POST['password']){
      require_once('./logics.class.php');
      $obj = new logics();
      $verification = $obj->login($_POST['username'],$_GET['dept'],$_GET['class'],$_GET['batch'],$_GET['division']);

      if(!empty($verification['status'])&& $verification['status']==1){
        $_SESSION['student']=$verification['RegistrationNumber'];
          $_SESSION['FirstName']=$verification['FirstName'];
          $_SESSION['DeptId']=$verification['DeptId'];
          $_SESSION['ClassId']=$verification['ClassId'];
          $_SESSION['BatchId']=$verification['BatchId'];
          $_SESSION['DivisionId']=$verification['DivisionId'];
          $_SESSION['sem']=$_GET['sem'];
          header('location: index.php');
      }
      else{
        $err = 'Invalid Credentials';
      }
    }else{
      $err = 'Invalid Credentials';
    }
  }else{
    $err = 'Please access from the link which was sent to your mail';
  }
  // echo "3213545";
}

?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>starex university</title>
  <link rel="shortcut icon" type="image/png" href="./assets/images/logos/starexlogo.png" />
  <link rel="stylesheet" href="./assets/css/styles.min.css" />
</head>

<body>
<div class="bg-light container-fluid border-bottom d-flex justify-content-between">
        <img src="./assets/images/starex.png" width="173px" alt="" />
        <a href="./Admin/index.php" class="my-auto p-1 btn btn-sm btn-primary">Admin Login</a>
    </div>
    <div class="panel">
        <img src="./assets/images/stareximage.png" width="1535" height="650" alt="not work" />
    </div>
   

  
  <Body Wrapper>
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <div
      class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                <h1 class="text-center">Student Login</h1>
                <p class="text-danger text-center font-weight-bold"><?php if(!empty($err)){ echo $err; } ?></p>
                <form action="./login.php<?php if(!empty($_GET['dept']) && !empty($_GET['class']) && !empty($_GET['batch']) && !empty($_GET['division'])){ echo'?dept='.$_GET['dept'].'&class='.$_GET['class'].'&batch='.$_GET['batch'].'&division='.$_GET['division'].'&sem='.$_GET['sem'].''; } ?>" method="post">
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
                  <a href="./index.html" >Sign In</a>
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
// }else{
//   echo "<h2 style='color:red;'>Un-Authorized Access to this page </h2>Contact Admin for more Information";
// }
?>