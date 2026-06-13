<?php
session_start();
if(!empty($_SESSION['username'])){
$title="ctm";

require_once('header.php');

if(!empty($_POST['teacher']) && !empty($_POST['acadyear']) && !empty($_POST['acadhalf']) && !empty($_POST['dept'])  && !empty($_POST['division']) && !empty($_POST['course']) && !empty($_POST['batch']) && !empty($_POST['class'])   ){

    require_once('./adminlogics.class.php');
    $Obj = new adminlogics();
    $verification = $Obj->store_CTM($_POST['teacher'],$_POST['acadyear'],$_POST['acadhalf'],$_POST['dept'],$_POST['division'],$_POST['course'],$_POST['batch'],$_POST['class'] );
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

// Retrieve Teacher
$verification5 = $obj->retrieve_users();
if(!empty($verification5['status']) && $verification5['status']==1){

}

// Retrieve Academic Year
$verification6 = $obj->retrieve_academicyears();
if(!empty($verification6['status']) && $verification6['status']==1){

}

// Retrieve Course
$verification7 = $obj->retrieve_courses();
if(!empty($verification7['status']) && $verification7['status']==1){

}
?>

      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title fw-semibold mb-4 float-start">Course Teacher Mapping</h5>
            <a href="./CTM.php" class="btn btn-sm btn-primary mb-4 float-end">View All</a>
          </div>
          <div class="card-body">
            

            <form action="./addCTM.php" method="post" enctype="multipart/form-data">


                    
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Teacher</label>
                    <select name="teacher" required id="division" class="form-select">
                    <?php
                    if(!empty($verification5['status']) && $verification5['status']==1){
                        if($verification5['count']>0){
                            for($i=0;$i<$verification5['count'];$i++){
                                ?>
                                <option value="<?php echo $verification5['userId'][$i]; ?>"><?php echo $verification5['username'][$i]; ?></option>
                                <?php
                            }
                        }
                    }
                    ?>
                    </select>
                </div>

                 
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Academic Year</label>
                    <select name="acadyear" required id="dept" class="form-select">
                    <?php
                    if(!empty($verification6['status']) && $verification6['status']==1){
                        if($verification6['count']>0){
                            for($i=0;$i<$verification6['count'];$i++){
                                ?>
                                <option value="<?php echo $verification6['academicYearId'][$i]; ?>"><?php echo $verification6['acadyear'][$i]; ?></option>
                                <?php
                            }
                        }
                    }
                    ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Academic half</label>
                    <select name="acadhalf" required id="dept" class="form-select">
                        <option value="1">1</option>
                        <option value="2">2</option>
                    </select>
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

                
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Course</label>
                    <select name="course" required id="division" class="form-select">
                    <?php
                    if(!empty($verification7['status']) && $verification7['status']==1){
                        if($verification7['count']>0){
                            for($i=0;$i<$verification7['count'];$i++){
                                ?>
                                <option value="<?php echo $verification7['CourseId'][$i]; ?>"><?php echo $verification7['CourseName'][$i]; ?></option>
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