<?php
session_start();
if(!empty($_SESSION['username'])){
$title="classes";

require_once('header.php');

if(!empty($_POST['className']) && !empty($_POST['DeptId'])  ){

    require_once('./adminlogics.class.php');
    $Obj = new adminlogics();
    $verification = $Obj->store_classes($_POST['className'],$_POST['DeptId']);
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
            <h5 class="card-title fw-semibold mb-4 float-start">Add new Class</h5>
            <a href="./classes.php" class="btn btn-sm btn-primary mb-4 float-end">View Added Classes</a>
          </div>
          <div class="card-body">
            

            <form action="./addclasses.php" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="className" class="form-label">Select Class</label>
                    <select name="className" required id="className" class="form-select">
                    <option value="">-select-</option>
                    <option value="FE">FE</option>
                    <option value="SE">SE</option>
                    <option value="TE">TE</option>
                    <option value="BE">BE</option>
                    <option value="FY">FY</option>
                    <option value="SY">SY</option>
                    </select>
                </div>
                
              
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Department</label>
                    <select name="DeptId" required id="dept" class="form-select">
                    <?php
                    if(!empty($verification['status']) && $verification['status']==1){
                        if($verification['count']>0){
                            for($i=0;$i<$verification['count'];$i++){
                                ?>
                                <option value="<?php echo $verification['DepartmentId'][$i]; ?>"><?php echo $verification['DepartmentName'][$i]; ?></option>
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