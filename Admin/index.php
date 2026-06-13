<?php
session_start();
if(!empty($_SESSION['username'])){
$title="home";
require_once('./header.php');
?>
      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title fw-semibold mb-4 float-start">Instructions to use</h5>
            
          </div>
          <div class="card-body">
            <ul>
              <li></li>
              <li></li>
              <li></li>
              <li></li>
              
            </ul>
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