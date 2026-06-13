<?php
session_start();
if(!empty($_SESSION['username'])){
$title="students";

require_once('header.php');

if(!empty($_POST['RegistrationNumber']) && !empty($_POST['FirstName']) && !empty($_POST['MiddleName']) && !empty($_POST['LastName'])  && !empty($_POST['PhoneNumber']) && !empty($_POST['EmailId']) && !empty($_POST['ParentsPhoneNumber']) && !empty($_POST['ParentsEmailId'])  && !empty($_POST['dept']) && !empty($_POST['class']) && !empty($_POST['batch']) && !empty($_POST['division'])   ){

    require_once('./adminlogics.class.php');
    $Obj = new adminlogics();
    $verification = $Obj->store_student($_POST['RegistrationNumber'],$_POST['FirstName'],$_POST['MiddleName'],$_POST['LastName'],$_POST['PhoneNumber'],$_POST['EmailId'],$_POST['ParentsPhoneNumber'],$_POST['ParentsEmailId'],$_POST['dept'],$_POST['class'],$_POST['batch'],$_POST['division'] );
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
//Retrieve Batch
$verification3 = $obj->retrieve_batch();
if(!empty($verification3['status']) && $verification3['status']==1){

}
// Retrieve classes
$verification1 = $obj->retrieve_classes();
if(!empty($verification1['status']) && $verification1['status']==1){

}
// Retrieve Dept
$verification2 = $obj->retrieve_dept();
if(!empty($verification2['status']) && $verification2['status']==1){

}

// Retrieve Division
$verification4 = $obj->retrieve_divisions();
if(!empty($verification4['status']) && $verification4['status']==1){

}
?>

      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title fw-semibold mb-4 float-start">Add new Student</h5>
            <a href="./students.php" class="btn btn-sm btn-primary mb-4 float-end">View Added Students</a>
            <a href="./uploadstudent.php" class="btn btn-sm btn-primary mb-4 float-end" style="margin-right: 10px;">Upload Students Data</a>
          </div>
          <div class="card-body">
            

            <form action="./addstudent.php" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="RegistrationNumber" class="form-label">Enter Student Registration Number</label>
                    <input type="text"  name="RegistrationNumber" class="form-control" placeholder="Reg Number" required id="RegistrationNumber" />
                </div>
                <div class="mb-3">
                    <label for="FirstName" class="form-label">Enter  First Name</label>
                    <input type="text"  name="FirstName" class="form-control" placeholder="FirstName" required id="FirstName" />
                </div>
                <div class="mb-3">
                    <label for="MiddleName" class="form-label">Enter Middle Name</label>
                    <input type="text"  name="MiddleName" class="form-control" placeholder="MiddleName" required id="MiddleName" />
                </div>
                <div class="mb-3">
                    <label for="LastName" class="form-label">Enter Last Name</label>
                    <input type="text"  name="LastName" class="form-control" placeholder="LastName" required id="LastName" />
                </div>
                <div class="mb-3">
                    <label for="PhoneNumber" class="form-label">Enter Phone Number</label>
                    <input type="text"  name="PhoneNumber" class="form-control" placeholder="PhoneNumber" required id="PhoneNumber" />
                </div>
                <div class="mb-3">
                    <label for="EmailId" class="form-label">Enter Email Address</label>
                    <input type="email"  name="EmailId" class="form-control" placeholder="EmailId" required id="EmailId" />
                </div>
                <div class="mb-3">
                    <label for="ParentsPhoneNumber" class="form-label">Enter Parent's Mobile Number</label>
                    <input type="text"  name="ParentsPhoneNumber" class="form-control" placeholder="ParentsPhoneNumber" required id="ParentsPhoneNumber" />
                </div>
                <div class="mb-3">
                    <label for="ParentsEmailId" class="form-label">Enter Parent's Email Address</label>
                    <input type="email"  name="ParentsEmailId" class="form-control" placeholder="ParentsEmailId" required id="ParentsEmailId" />
                </div>

                 
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Dept</label>
                    <select name="dept" required id="dept" class="form-select">
                    <?php
                    if($_SESSION['role']=='coordinator'){
                        ?><option value="<?php echo $_SESSION['deptId'] ?>"><?php echo $_SESSION['dept'] ?></option><?php
                      }else{
                    if(!empty($verification2['status']) && $verification2['status']==1){
                        if($verification2['count']>0){
                            for($i=0;$i<$verification2['count'];$i++){
                                ?>
                                <option value="<?php echo $verification2['DepartmentId'][$i]; ?>"><?php echo $verification2['DepartmentName'][$i]; ?></option>
                                <?php
                            }
                        }
                    }
                }
                    ?>
                    </select>
                </div>
                
              
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Class</label>
                    <select name="class" required id="class" class="form-select">
                    <?php
                    if(!empty($verification1['status']) && $verification1['status']==1){
                        if($verification1['count']>0){
                            for($i=0;$i<$verification1['count'];$i++){
                                ?>
                                <option value="<?php echo $verification1['classId'][$i]; ?>"><?php echo $verification1['className'][$i]; ?></option>
                                <?php
                            }
                        }
                    }
                    ?>
                    </select>
                </div>

               

                
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Batch</label>
                    <select name="batch" required id="batch" class="form-select">
                    <?php
                    if(!empty($verification3['status']) && $verification3['status']==1){
                        if($verification3['count']>0){
                            for($i=0;$i<$verification3['count'];$i++){
                                ?>
                                <option value="<?php echo $verification3['batchId'][$i]; ?>"><?php echo $verification3['batchName'][$i]; ?></option>
                                <?php
                            }
                        }
                    }
                    ?>
                    </select>
                </div>


                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Division</label>
                    <select name="division" required id="division" class="form-select">
                    <?php
                    if(!empty($verification4['status']) && $verification4['status']==1){
                        if($verification4['count']>0){
                            for($i=0;$i<$verification4['count'];$i++){
                                ?>
                                <option value="<?php echo $verification4['DivisionId'][$i]; ?>"><?php echo $verification4['DivisionName'][$i]; ?></option>
                                <?php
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