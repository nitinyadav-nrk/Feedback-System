<?php
$title="blogs";
require_once('./header.php');

require_once('./adminlogics.class.php');
$obj = new adminlogics();
$verification = $obj->retrieve_blogs();
if(!empty($verification['status']) && $verification['status']==1){

}
?>
      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title fw-semibold mb-4 float-start">Blogs</h5>
            <a href="./addblogs.php" class="btn btn-sm btn-primary mb-4 float-end">Add Blogs</a>
          </div>
          <div class="card-body">
            

            <table class="table table-bordered">
                <tr>
                    <th>sno</th>
                    <th>Image</th>
                    <th>Heading</th>
                    <th>Meta Data</th>
                    <th>Description</th>
                    <th>created_at</th>
                </tr>
                <?php
                if(!empty($verification['status']) && $verification['status']==1){
                    if($verification['count']>0){
                        for($i=0;$i<$verification['count'];$i++){
                            ?>
                          <tr>
                              <td><?php echo $i+1; ?></td>
                              <td><img src="../DBimages/<?php echo $verification['image'][$i] ?>" style="width: 100px;height:100px" alt=""></td>
                              <td><?php echo $verification['heading'][$i] ?></td>
                              <td><?php echo $verification['meta'][$i] ?></td>
                              <td><?php echo $verification['description'][$i] ?></td>
                              <td><?php echo $verification['created_at'][$i] ?></td>
                          </tr>
                <?php
                        }
                    }else{
                        echo "No Blogs Found";
                    }
                }else{
                    echo "No Blogs Found";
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
?>a