<?php
session_start();
if(!empty($_SESSION['username'])){
$title="students";
require_once('./header.php');

require_once('./adminlogics.class.php');
$obj = new adminlogics();
$verification = $obj->retrieve_students();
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
            <h5 class="card-title fw-semibold mb-4 float-start">Students</h5>
            <a href="./addstudent.php" class="btn btn-sm btn-primary mb-4 float-end">Add new Student</a>
          </div>
          <div class="card-body" style="overflow-x:scroll;">
           
            

            <table id="data_table" class="table table-bordered" >
                <thead>
                <tr>
                  <th>#</th>
                    <th>Resgistration Number</th>
                    <th>First Name</th>
                    <th>Middle Name</th>
                    <th>Last Name</th>
                    <th>Phone Number</th>
                    <th>Email Id</th>
                    <th>Parent's Phone Number</th>
                    <th>Parent's Email Id</th>
                    <th>Dept</th>
                    <th>Class</th>
                    <th>Batch</th>
                    <th>Division</th>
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
                              <td><?php echo $i+1 ?></td>
                              <td><?php echo $verification['RegistrationNumber'][$i] ?></td>
                              <td><?php echo $verification['FirstName'][$i] ?></td>
                              <td><?php echo $verification['MiddleName'][$i] ?></td>
                              <td><?php echo $verification['LastName'][$i] ?></td>
                              <td><?php echo $verification['PhoneNumber'][$i] ?></td>
                              <td><?php echo $verification['EmailId'][$i] ?></td>
                              <td><?php echo $verification['ParentsPhoneNumber'][$i] ?></td>
                              <td><?php echo $verification['ParentsEmailId'][$i] ?></td>
                              <td><?php echo $verification['DepartmentName'][$i] ?></td>
                              <td><?php echo $verification['className'][$i] ?></td>
                              <td><?php echo $verification['batchName'][$i] ?></td>
                              <td><?php echo $verification['DivisionName'][$i] ?></td>
                              <td><?php echo $verification['created_at'][$i] ?></td>
                          </tr>
                <?php
                        }
                    }else{
                        echo "No Students Found";
                    }
                }else{
                    echo "No Students Found";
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
