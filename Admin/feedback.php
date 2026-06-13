<?php
session_start();
if(!empty($_SESSION['username'])){
$title="feedback";
require_once('./header.php');

require_once('./adminlogics.class.php');
$obj = new adminlogics();
$verification = $obj->retrieve_feedback();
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
            <h5 class="card-title fw-semibold mb-4 float-start">All Configured Feedbacks</h5>
            <a href="./activateFeedback.php" class="btn btn-sm btn-primary mb-4 float-end">Acticate new</a>
          </div>
          <div class="card-body" style="overflow-x:scroll;">
           
            

            <table id="data_table" class="table table-bordered" >
                <thead>
                <tr>
                    <th>#</th>
                    <th>Feedback Name</th>
                    <th>Academic Year</th>
                    <th>Academic Half</th>
                    <th>Sem</th>
                    <th>Dept </th>
                    <th>Division</th>
                    <th>Batch</th>
                    <th>class</th>
                    <th>Created_at</th>
                    <th>Action</th>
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
                              <td><?php echo $verification['feedbackName'][$i] ?></td>
                              <td><?php echo $verification['AcademicYear'][$i] ?></td>
                              <td><?php echo $verification['AcademicHalf'][$i] ?></td>
                              <td><?php echo $verification['sem'][$i] ?></td>
                              <td><?php echo $verification['DepartmentName'][$i] ?></td>
                              <td><?php echo $verification['DivisionName'][$i] ?></td>
                              <td><?php echo $verification['BatchName'][$i] ?></td>
                              <td><?php echo $verification['ClassName'][$i] ?></td>
                              <td><?php echo $verification['created_at'][$i] ?></td>
                              <td>
                                <?php
                                if($verification['status1'][$i]==1){
                                  ?>
                                    <a href="feedback_action.php?id=<?php echo $verification['sno'][$i] ?>&action=stop" class="btn btn-sm btn-outline-danger">Stop</a>
                                  <?php
                                }else{
                                  ?>
                                    <a href="feedback_action.php?id=<?php echo $verification['sno'][$i] ?>&action=start" class="btn btn-sm btn-outline-success">start</a>
                                  <?php
                                }
                                ?>
                              </td>
                          </tr>
                <?php
                        }
                    }else{
                        echo "No Feedbacks Found";
                    }
                }else{
                    echo "No Feedbacks Found";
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
