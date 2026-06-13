<?php
session_start();
if(!empty($_SESSION['username'])){
$title="reports";

require_once('header.php');

if(!empty($_POST['teacher']) ){

    require_once('./adminlogics.class.php');
    $Obj = new adminlogics();
    $verification = $Obj->getReports($_POST['teacher']);
    if(!empty($verification['status']) && $verification['status']==1){

    }else{
        ?>
		<script>
			alert('No Reports Found');
		</script>
		<?php
    }

}

require_once('./adminlogics.class.php');
$obj = new adminlogics();

// Retrieve Teacher
$verification5 = $obj->retrieve_users();
if(!empty($verification5['status']) && $verification5['status']==1){

}
// Retrieve Teacher
$verification6 = $obj->getFacultyByDept($_SESSION['deptId']);
if(!empty($verification6['status']) && $verification6['status']==1){

}
?>

      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title fw-semibold mb-4 float-start">Reports</h5>
            <!-- <a href="./dept.php" class="btn btn-sm btn-primary mb-4 float-end">View Added Departments</a> -->
          </div>
          <div class="card-body">
            

            <form action="./generateReport.php" method="post" enctype="multipart/form-data">
              
              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Select Faculty</label>
                <select name="teacher" required id="teacher" class="form-select">
                  <option value="">-Select Faculty-</option>
                  <?php
                  if($_SESSION['role']=='coordinator'){
                    if(!empty($verification6['status']) && $verification6['status']==1){
                      if($verification6['count']>0){
                          for($i=0;$i<$verification6['count'];$i++){
                              ?>
                              <option value="<?php echo $verification6['userName'][$i]; ?>"><?php echo $verification6['userName'][$i]; ?></option>
                              <?php
                          }
                      }
                    }

                  }elseif($_SESSION['role']=='faculty'){
                    ?>
                    <option value="<?php echo $_SESSION['username']; ?>"><?php echo $_SESSION['username']; ?></option>
                    <?php
                  }else{
                    if(!empty($verification5['status']) && $verification5['status']==1){
                        if($verification5['count']>0){
                            for($i=0;$i<$verification5['count'];$i++){
                                ?>
                                <option value="<?php echo $verification5['username'][$i]; ?>"><?php echo $verification5['username'][$i]; ?></option>
                                <?php
                            }
                        }
                    }
                  }
                    ?>
                  </select>
              </div>
              
              <button type="submit" class="btn btn-primary">Get Reports</button>
            </form>
          </div>
        </div>
        <br>
        <!-- <div class="card">
          <div class="card-body">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>Academic Year</th>
                  <th>Academic Half</th>
                  <th>Teacher Name</th>
                  <th>Course Code</th>
                  <th>Course Name</th>
                  <th>Course Type</th>
                  <th>Dept</th>
                  <th>Sem</th>
                  <th>Division</th>
                  <th>Batch</th>
                  <th>Q1</th>
                  <th>Q2</th>
                  <th>Q3</th>
                  <th>Q4</th>
                  <th>Q5</th>
                  <th>Q6</th>
                  <th>Q7</th>
                  <th>Q8</th>
                  <th>Recorded At</th>
                </tr>
              </thead>
              <tbody>
            
            <?php
            if(!empty($verification['status']) && $verification['status']==1){
              for($i=0;$i<$verification['count'];$i++){
                $acadyear = $verification['AcademicYear'][$i];
                ?>
                <tr>
                  <td><?php echo $verification['AcademicYear'][$i] ?></td>
                  <td><?php echo $verification['AcademicHalf'][$i] ?></td>
                  <td><?php echo $verification['TeacherName'][$i] ?></td>
                  <td><?php echo $verification['CourseCode'][$i] ?></td>
                  <td><?php echo $verification['CourseName'][$i] ?></td>
                  <td><?php echo $verification['CourseType'][$i] ?></td>
                  <td><?php echo $verification['Dept'][$i] ?></td>
                  <td><?php echo $verification['Sem'][$i] ?></td>
                  <td><?php echo $verification['Division'][$i] ?></td>
                  <td><?php echo $verification['Batch'][$i] ?></td>
                  <td><?php echo $verification['Q1'][$i] ?></td>
                  <td><?php echo $verification['Q2'][$i] ?></td>
                  <td><?php echo $verification['Q3'][$i] ?></td>
                  <td><?php echo $verification['Q4'][$i] ?></td>
                  <td><?php echo $verification['Q5'][$i] ?></td>
                  <td><?php echo $verification['Q6'][$i] ?></td>
                  <td><?php echo $verification['Q7'][$i] ?></td>
                  <td><?php echo $verification['Q8'][$i] ?></td>
                  <td><?php echo $verification['created_at'][$i] ?></td>
                </tr>

                <?php

              }

            }else{
              ?>
              <tr colspan="13">
                <td>No Records Found</td>
              </tr>
              <?php
            }
            ?>
            </tbody>
            </table>
            

          </div>
        </div> -->

      </div>
    </div>
  </div>

<?php
require_once('./footer.php');
}else{
  header('location: login.php');
}
?>