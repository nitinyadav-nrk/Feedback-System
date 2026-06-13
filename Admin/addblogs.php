<?php

$title="blogs";
require_once('./header.php');

if(!empty($_POST['heading']) && !empty($_POST['meta']) && !empty($_POST['description']) ){
  $image = $_FILES['image']['name'];
 $image_type = $_FILES['image']['type'];
 $image_size = $_FILES['image']['size'];
 $image_tem_local = $_FILES['image']['tmp_name'];
 $image_name = uniqid() . "-" . basename($image);
 $image_store = "../DBimages/" .$image_name;
 move_uploaded_file($image_tem_local,$image_store);

  require_once('./adminlogics.class.php');
  $Obj = new adminlogics();
  $verification = $Obj->store_blogs($image_name,$_POST['heading'],$_POST['description'],$_POST['meta']);
  if(!empty($verification['status']) && $verification['status']==1){
      ?>
  <script>
    alert('Successfully Sent');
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
<style>
  .ck-editor__editable[role="textbox"] {
                /* Editing area */
                min-height: 300px;
            }
</style>
      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title fw-semibold mb-4 float-start">Add new Blogs</h5>
            <a href="./blogs.php" class="btn btn-sm btn-primary mb-4 float-end">View Added Blogs</a>
          </div>
          <div class="card-body">
            

            <form action="./addblogs.php" method="post" enctype="multipart/form-data">
              <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Blog Heading</label>
                <input type="text" name="heading" required placeholder="Enter Package Main Heading" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
              </div>
              <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Meta Description/Keywords</label>
                <input type="text" name="meta" required placeholder="Enter Meta Information (Keywords / Description)" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
              </div>
              
              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Upload Package Image</label>
                <input type="file" required name="image" placeholder="Enter Package Expert Mobile Number" class="form-control" id="exampleInputPassword1">
              </div>
              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Enter Description</label>
                <textarea name="description" rows="10" required class="form-control" id="description" placeholder="Describe indetail about the Blog.."></textarea>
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
?>

<script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>
<script>
ClassicEditor
  .create( document.querySelector( '#description' ) )
  .catch( error => {
      console.error( error );
  } );
</script>