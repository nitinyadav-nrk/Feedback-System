<?php
session_start();
if(!empty($_SESSION['username'])){
$title="contact";
require_once('./header.php');

require_once('./adminlogics.class.php');
$obj = new adminlogics();
$verification = $obj->contact();
if(!empty($verification['status']) && $verification['status']==1){

}
?>
      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title fw-semibold mb-4 float-start">Contact Responses</h5>
            
          </div>
          <div class="card-body">
            

            <table class="table table-bordered">
                <tr>
                    <th>sno</th>
                    <th>name</th>
                    <th>email</th>
                    <th>Mobile Number</th>
                    <th>subject</th>
                    <th>Message</th>
                    <th>created_at</th>
                </tr>
                <?php
                if(!empty($verification['status']) && $verification['status']==1){
                    if($verification['count']>0){
                        for($i=0;$i<$verification['count'];$i++){
                            ?>
                          <tr>
                              <td><?php echo $i+1; ?></td>
                              <td><?php echo $verification['name'][$i] ?></td>
                              <td><?php echo $verification['email'][$i] ?></td>
                              <td><?php echo $verification['mobile'][$i] ?></td>
                              <td><?php echo $verification['subject'][$i] ?></td>
                              <td><?php echo $verification['message'][$i] ?></td>
                              <td><?php echo $verification['created_at'][$i] ?></td>
                          </tr>
                <?php
                        }
                    }else{
                        echo "No Contact Responses Found";
                    }
                }else{
                    echo "No Contact Responses Found";
                }

                ?>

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