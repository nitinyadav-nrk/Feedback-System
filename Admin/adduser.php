<?php
session_start();
if(!empty($_SESSION['username'])){
$title="user";



require_once('header.php');

if(!empty($_POST['username']) && !empty($_POST['firstname']) && !empty($_POST['middlename']) && !empty($_POST['lastname']) && !empty($_POST['mobile']) && !empty($_POST['email']) && !empty($_POST['password']) && !empty($_POST['userType']) && !empty($_POST['dept']) ){

    require_once('./adminlogics.class.php');
    $Obj = new adminlogics();
    $verification = $Obj->store_users($_POST['username'],$_POST['firstname'],$_POST['middlename'],$_POST['lastname'],$_POST['mobile'],$_POST['email'],$_POST['password'],$_POST['userType'],$_POST['dept']);
    if(!empty($verification['status']) && $verification['status']==1){
        ?>
		<script>
			alert('Successfully Added');
		</script>
		<?php
    }else{
        ?>
		<script>
			alert('Failed to send');
		</script>
		<?php
    }

}

require_once('./adminlogics.class.php');
$obj = new adminlogics();
$verification = $obj->retrieve_dept();
if(!empty($verification['status']) && $verification['status']==1){

}
?>

      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title fw-semibold mb-4 float-start">Add new User</h5>
            <a href="./users.php" class="btn btn-sm btn-primary mb-4 float-end">View Added Users</a>
          </div>
          <div class="card-body">
            

            <form action="./adduser.php" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="userType" class="form-label">Select User Type</label>
                    <select name="userType" required id="userType" class="form-select">
                    <option value="">-select-</option>
                    <?php 
                    if($_SESSION['role']=='dean'){
                      ?><option value="Coordinator">Coordinator</option><?php
                    }
                    ?>
                    <option value="faculty">faculty</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Username</label>
                    <input type="text" name="username" required placeholder="Enter username" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">first name</label>
                    <input type="text" name="firstname" required placeholder="Enter firstname" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Middle name</label>
                    <input type="text" name="middlename" required placeholder="Enter middlename" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Last name</label>
                    <input type="text" name="lastname" required placeholder="Enter lastname" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Mobile Number</label>
                    <input type="text" name="mobile" required placeholder="Enter mobile number" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Email</label>
                    <input type="email" name="email" required placeholder="Enter Email Address" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Create password</label>
                    <input type="text" name="password" required placeholder="Create password for user" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                </div>
              
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Department</label>
                    <select name="dept" required id="dept" class="form-select">
                    <?php
                    if($_SESSION['role']=='coordinator'){
                      ?><option value="<?php echo $_SESSION['deptId'] ?>"><?php echo $_SESSION['dept'] ?></option><?php
                    }else{
                      if(!empty($verification['status']) && $verification['status']==1){
                          if($verification['count']>0){
                              for($i=0;$i<$verification['count'];$i++){
                                  ?>
                                  <option value="<?php echo $verification['DepartmentId'][$i]; ?>"><?php echo $verification['DepartmentName'][$i]; ?></option>
                                  <?php
                              }
                          }
                      }
                    }
                    ?>
                    </select>
                </div>
              
              <button type="submit" class="btn btn-primary">Submit</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

<?php
require_once('./footer.php');
}else{
    header('location: login.php');
  }
?>