<?php
$title="packages";

require_once('header.php');

if(!empty($_POST['heading']) && !empty($_POST['nights']) && !empty($_POST['days']) && !empty($_POST['rating']) && !empty($_POST['mobile']) && !empty($_POST['description']) ){
    $image = $_FILES['image']['name'];
   $image_type = $_FILES['image']['type'];
   $image_size = $_FILES['image']['size'];
   $image_tem_local = $_FILES['image']['tmp_name'];
   $image_name = uniqid() . "-" . basename($image);
   $image_store = "../DBimages/" .$image_name;
   move_uploaded_file($image_tem_local,$image_store);

    require_once('./adminlogics.class.php');
    $Obj = new adminlogics();
    $verification = $Obj->store_packages($_POST['heading'],$_POST['nights'],$_POST['days'],$_POST['rating'],$_POST['mobile'],$_POST['description'],$image_name);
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
            <h5 class="card-title fw-semibold mb-4 float-start">Add new Packages</h5>
            <a href="./packages.php" class="btn btn-sm btn-primary mb-4 float-end">View Added packages</a>
          </div>
          <div class="card-body">
            

            <form action="./addpackages.php" method="post" enctype="multipart/form-data">
              <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Heading</label>
                <input type="text" name="heading" required placeholder="Enter Package Main Heading" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
              </div>
              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">No. Of Nights Stay</label>
                <input type="number" name="nights" required placeholder="Enter No. of Nights to be stayed" class="form-control" id="exampleInputPassword1">
              </div>
              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">No. Of Days Stay</label>
                <input type="number" name="days" required placeholder="Enter No. of days to be stayed" class="form-control" id="exampleInputPassword1">
              </div>
              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Select Rating of this package</label>
                <select name="rating" required id="rating" class="form-select">
                  <option value="">-select-</option>
                  <option value="1">1</option>
                  <option value="2">2</option>
                  <option value="3">3</option>
                  <option value="4">4</option>
                  <option value="5">5</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Expert Mobile Number</label>
                <input type="text" required name="mobile" placeholder="Enter Package Expert Mobile Number" class="form-control" id="exampleInputPassword1">
              </div>
              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Upload Package Image</label>
                <input type="file" required name="image" placeholder="Enter Package Expert Mobile Number" class="form-control" id="exampleInputPassword1">
              </div>
              <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Enter Description</label>
                <textarea name="description" rows="10" required class="form-control" id="description1" placeholder="Describe indetail about the package.."></textarea>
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
  .create( document.querySelector( '#description1' ) )
  .catch( error => {
      console.error( error );
  } );
</script>