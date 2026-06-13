<?php
session_start();
if(!empty($_SESSION['username'])){
$title="batch";

require_once('header.php');

if(!empty($_POST['batch']) && !empty($_POST['class']) && !empty($_POST['dept']) && !empty($_POST['course'])  && !empty($_POST['AcadHalfId'])  ){

    require_once('./adminlogics.class.php');
    $Obj = new adminlogics();
    $verification = $Obj->store_batch($_POST['batch'],$_POST['class'],$_POST['dept'],$_POST['course'],$_POST['AcadHalfId']);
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
$verification3 = $obj->retrieve_courses();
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
?>

      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title fw-semibold mb-4 float-start">Add new Batch</h5>
            <a href="./batch.php" class="btn btn-sm btn-primary mb-4 float-end">View Added Batches</a>
          </div>
          <div class="card-body">
            

            <form action="./addbatch.php" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="batch" class="form-label">Enter Batch Number</label>
                    <input type="text"  name="batch" class="form-control" placeholder="e.g., 5" required id="" />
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
                    <label for="exampleInputPassword1" class="form-label">Select Dept</label>
                    <select name="dept" required id="dept" class="form-select">
                    <?php
                    if(!empty($verification2['status']) && $verification2['status']==1){
                        if($verification2['count']>0){
                            for($i=0;$i<$verification2['count'];$i++){
                                ?>
                                <option value="<?php echo $verification2['DepartmentId'][$i]; ?>"><?php echo $verification2['DepartmentName'][$i]; ?></option>
                                <?php
                            }
                        }
                    }
                    ?>
                    </select>
                </div>

                
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Course</label>
                    <select name="course" required id="course" class="form-select">
                    <?php
                    if(!empty($verification3['status']) && $verification3['status']==1){
                        if($verification3['count']>0){
                            for($i=0;$i<$verification3['count'];$i++){
                                ?>
                                <option value="<?php echo $verification3['CourseId'][$i]; ?>"><?php echo $verification3['CourseName'][$i]; ?></option>
                                <?php
                            }
                        }
                    }
                    ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="AcadHalfId" class="form-label">Select Academic Half ID</label>
                    <select name="AcadHalfId" required id="AcadHalfId" class="form-select">
                    <option value="">-select-</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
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