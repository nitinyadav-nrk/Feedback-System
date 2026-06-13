<?php
session_start();
if(!empty($_SESSION['username'])){
$title="courses";

require_once('header.php');

if(!empty($_POST['course']) && !empty($_POST['courseType']) && !empty($_POST['courseCode'])  ){

    require_once('./adminlogics.class.php');
    $Obj = new adminlogics();
    $verification = $Obj->store_course($_POST['course'],$_POST['courseType'],$_POST['courseCode']);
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
            <h5 class="card-title fw-semibold mb-4 float-start">Add new Course</h5>
            <a href="./courses.php" class="btn btn-sm btn-primary mb-4 float-end">View Added Courses</a>
          </div>
          <div class="card-body">
            

            <form action="./addcourse.php" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="course" class="form-label">Enter Course Name</label>
                    <input type="text"  name="course" class="form-control" placeholder="e.g., PHP" required id="" />
                </div>
                

                <div class="mb-3">
                    <label for="courseType" class="form-label">Select Course Type</label>
                    <select name="courseType" required id="courseType" class="form-select">
                    <option value="">-select-</option>
                    <option value="Theory">Theory</option>
                    <option value="Lab">Lab</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="courseCode" class="form-label">Enter Course Code</label>
                    <input type="text"  name="courseCode" class="form-control" placeholder="e.g., MCA25L" required id="courseCode" />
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