<?php
session_start();
if(!empty($_SESSION['username'])){
$title="acad";

require_once('header.php');

if(!empty($_POST['acad']) ){

    require_once('./adminlogics.class.php');
    $Obj = new adminlogics();
    $verification = $Obj->store_academicyears($_POST['acad']);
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
            <h5 class="card-title fw-semibold mb-4 float-start">Add new Academic Year</h5>
            <a href="./acad_years.php" class="btn btn-sm btn-primary mb-4 float-end">View Added Academic Years</a>
          </div>
          <div class="card-body">
            

            <form action="./add_acad_year.php" method="post" enctype="multipart/form-data">
              
              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Enter Academic Year</label>
                <input type="text" name="acad" placeholder="e.g., 2023-24" id="" required class="form-control" />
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