<?php
session_start();
if(!empty($_SESSION['username'])){
$title="ctm";
require_once('./header.php');

require_once('./adminlogics.class.php');
$obj = new adminlogics();
$verification = $obj->retrieve_CTM();
if(!empty($verification['status']) && $verification['status']==1){

}
?>
<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap4.css">

</head>
      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title fw-semibold mb-4 float-start">Course Teacher Mapping</h5>
            <a href="./addCTM.php" class="btn btn-sm btn-primary mb-4 float-end">Add new</a>
          </div>
          <div class="card-body" style="overflow-x:scroll;">
           
            

            <table id="data_table" class="table table-bordered" >
                <thead>
                <tr>
                    <th>CTM ID</th>
                    <th>Teacher Name</th>
                    <th>Academic Year</th>
                    <th>Academic Half</th>
                    <th>Dept </th>
                    <th>Division</th>
                    <th>Course</th>
                    <th>Batch</th>
                    <th>class</th>
                    <th>Created_at</th>
                </tr>
                </thead>
                <tbody>
                <?php
                if(!empty($verification['status']) && $verification['status']==1){
                    if($verification['count']>0){
                        for($i=0;$i<$verification['count'];$i++){
                            ?>
                          <tr>
                              <td><?php echo $verification['CTMId'][$i] ?></td>
                              <td><?php echo $verification['TeacherName'][$i] ?></td>
                              <td><?php echo $verification['AcademicYear'][$i] ?></td>
                              <td><?php echo $verification['AcademicHalf'][$i] ?></td>
                              <td><?php echo $verification['DepartmentName'][$i] ?></td>
                              <td><?php echo $verification['DivisionName'][$i] ?></td>
                              <td><?php echo $verification['CourseName'][$i] ?></td>
                              <td><?php echo $verification['BatchName'][$i] ?></td>
                              <td><?php echo $verification['ClassName'][$i] ?></td>
                              <td><?php echo $verification['created_at'][$i] ?></td>
                          </tr>
                <?php
                        }
                    }else{
                        echo "No Mappings Found";
                    }
                }else{
                    echo "No Mappings Found";
                }

                ?>
                </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

<?php
require_once('./footer.php');
}else{
  header('location:login.php');
}
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap4.js"></script>

<script>
  new DataTable('#data_table');

</script>
