<?php
session_start();
if(!empty($_SESSION['username'])){
$title="divisions";

require_once('header.php');

if(!empty($_POST['DivisionName']) && !empty($_POST['ClassId']) && !empty($_POST['AcadId']) && !empty($_POST['AcadHalfId'])  ){

    require_once('./adminlogics.class.php');
    $Obj = new adminlogics();
    $verification = $Obj->store_division($_POST['DivisionName'],$_POST['ClassId'],$_POST['AcadId'],$_POST['AcadHalfId']);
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
$verification = $obj->retrieve_academicyears();
if(!empty($verification['status']) && $verification['status']==1){

}
// Retrieve classes
$verification1 = $obj->retrieve_classes();
if(!empty($verification1['status']) && $verification1['status']==1){

}
?>

      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title fw-semibold mb-4 float-start">Add new Division</h5>
            <a href="./divisions.php" class="btn btn-sm btn-primary mb-4 float-end">View Added Divisiona</a>
          </div>
          <div class="card-body">
            

            <form action="./adddivision.php" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="DivisionName" class="form-label">Select Division Name</label>
                    <select name="DivisionName" required id="DivisionName" class="form-select">
                    <option value="">-select-</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                    <option value="E">E</option>
                    </select>
                </div>
                
                
              
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Academic Year</label>
                    <select name="AcadId" required id="AcadId" class="form-select">
                    <?php
                    if(!empty($verification['status']) && $verification['status']==1){
                        if($verification['count']>0){
                            for($i=0;$i<$verification['count'];$i++){
                                ?>
                                <option value="<?php echo $verification['academicYearId'][$i]; ?>"><?php echo $verification['acadyear'][$i]; ?></option>
                                <?php
                            }
                        }
                    }
                    ?>
                    </select>
                </div>
              
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Class</label>
                    <select name="ClassId" required id="ClassId" class="form-select">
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