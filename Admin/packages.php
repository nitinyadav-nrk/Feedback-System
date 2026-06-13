<?php
session_start();
if(!empty($_SESSION['username'])){
$title="packages";
require_once('./header.php');

require_once('./adminlogics.class.php');
$obj = new adminlogics();
$verification = $obj->retrieve_packages();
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
            <h5 class="card-title fw-semibold mb-4 float-start">Packages</h5>
            <a href="./addpackages.php" class="btn btn-sm btn-primary mb-4 float-end">Add packages</a>
          </div>
          <div class="card-body">
           
            

            <table id="data_table" class="table table-bordered">
                <thead>
                <tr>
                    <th>sno</th>
                    <th>Image</th>
                    <th>Heading</th>
                    <th>rating</th>
                    <th>Days & nights</th>
                    <th>Expert Mobile Number</th>
                    <th>Description</th>
                    <th>created_at</th>
                </tr>
                </thead>
                <tbody>
                <?php
                if(!empty($verification['status']) && $verification['status']==1){
                    if($verification['count']>0){
                        for($i=0;$i<$verification['count'];$i++){
                            ?>
                          <tr>
                              <td><?php echo $i+1; ?></td>
                              <td><img src="../DBimages/<?php echo $verification['image'][$i] ?>" style="width: 100px;height:100px" alt=""></td>
                              <td><?php echo $verification['heading'][$i] ?></td>
                              <td><?php echo $verification['rating'][$i] ?></td>
                              <td><?php echo $verification['days'][$i].' days & '. $verification['nights'][$i].' nights ' ?></td>
                              <td><?php echo $verification['expert_no'][$i] ?></td>
                              <td><?php echo $verification['description'][$i] ?></td>
                              <td><?php echo $verification['created_at'][$i] ?></td>
                          </tr>
                <?php
                        }
                    }else{
                        echo "No Packages Found";
                    }
                }else{
                    echo "No Packages Found";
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
