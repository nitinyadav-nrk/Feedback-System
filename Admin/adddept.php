<?php
session_start();
if(!empty($_SESSION['username'])){
$title="dept";

require_once('header.php');

if(!empty($_POST['dept']) ){

    require_once('./adminlogics.class.php');
    $Obj = new adminlogics();
    $verification = $Obj->store_dept($_POST['dept']);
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
?>

      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title fw-semibold mb-4 float-start">Add new Department</h5>
            <a href="./dept.php" class="btn btn-sm btn-primary mb-4 float-end">View Added Departments</a>
          </div>
          <div class="card-body">
            

            <form action="./adddept.php" method="post" enctype="multipart/form-data">
              
              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Enter Department</label>
                <input type="text" name="dept" placeholder="e.g., MCA" id="" required class="form-control" />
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