<?php
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

session_start();
if(!empty($_SESSION['username'])){
$title="students";

require_once('header.php');

if(isset($_POST['submit'])  ){
    require_once('./adminlogics.class.php');
    $Obj = new adminlogics();

    $filename=$_FILES['student_data']['name'];
    $file_ext=pathinfo($filename,PATHINFO_EXTENSION);

    $allowed_ext = ['csv','xls','xlsx'];

    if(in_array($file_ext,$allowed_ext)){
        $inputFileNamePath = $_FILES['student_data']['tmp_name'];
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($inputFileNamePath);
        $data = $spreadsheet->getActiveSheet()->toArray();

        $count=0;
        foreach($data as $row){
            if($count>0){
                $verification = $Obj->store_student($row['0'],$row['1'],$row['2'],$row['3'],$row['4'],$row['5'],$row['6'],$row['7'],$row['8'],$row['9'],$row['10'],$row['11'] );
            }else{
                $count="1";
            }
            
        }

    if(!empty($verification['status']) && $verification['status']==1){
        ?>
		<script>
			alert('Data Successfully Uploaded');
		</script>
		<?php
    }else{
        ?>
		<script>
			alert('Failed to Upload Data');
		</script>
		<?php
    }
}else{
    ?>
    <script>
        alert('Invalid File');
    </script>
    <?php
}

}

?>

      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title fw-semibold mb-4 float-start">Add new Student</h5>
            <a href="./students.php" class="btn btn-sm btn-primary mb-4 float-end">View Added Students</a>
          </div>
          <div class="card-body">
            

            <form action="./uploadstudent.php" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="student_data" class="form-label">Upload Student Data (CSV,XL,XLSX)</label>
                    <input type="file"  name="student_data" class="form-control" placeholder="Reg Number" required id="student_data" />
                </div>
              <button type="submit" name="submit" class="btn btn-primary">Submit</button>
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