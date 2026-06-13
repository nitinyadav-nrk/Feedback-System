<?php
session_start();
if(!empty($_SESSION['username'])){
$title="user";
require_once('./header.php');

require_once('./adminlogics.class.php');
$obj = new adminlogics();
$verification = $obj->retrieve_users();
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
            <h5 class="card-title fw-semibold mb-4 float-start">Users</h5>
            <a href="./adduser.php" class="btn btn-sm btn-primary mb-4 float-end">Add new user</a>
          </div>
          <div class="card-body" style="overflow-x:scroll;">
           
            

            <table id="data_table" class="table table-bordered" >
                <thead>
                <tr>
                    <th>UserId</th>
                    <th>user Name</th>
                    <th>first Name</th>
                    <th>middle Name</th>
                    <th>last Name</th>
                    <th>mobile Number</th>
                    <th>email</th>
                    <th>password</th>
                    <th>usertype</th>
                    <th>dept</th>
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
                              <td><?php echo $verification['userId'][$i] ?></td>
                              <td><?php echo $verification['username'][$i] ?></td>
                              <td><?php echo $verification['FirstName'][$i] ?></td>
                              <td><?php echo $verification['MiddleName'][$i] ?></td>
                              <td><?php echo $verification['LastName'][$i] ?></td>
                              <td><?php echo $verification['MobileNumber'][$i] ?></td>
                              <td><?php echo $verification['Email'][$i] ?></td>
                              <td><?php echo $verification['password'][$i] ?></td>
                              <td><?php echo $verification['userType'][$i] ?></td>
                              <td><?php echo $verification['DeptId'][$i] ?></td>
                              <td><?php echo $verification['created_at'][$i] ?></td>
                          </tr>
                <?php
                        }
                    }else{
                        echo "No Dept Found";
                    }
                }else{
                    echo "No Dept Found";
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
  header('location: login.php');
}
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap4.js"></script>

<script>
  new DataTable('#data_table');

</script>
