<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ .'/PHPMailer/src/Exception.php';
require __DIR__ .'/PHPMailer/src/PHPMailer.php';
require __DIR__ .'/PHPMailer/src/SMTP.php';

session_start();
if(!empty($_SESSION['username'])){
$title="feedback";

require_once('header.php');
require_once('footer.php');


if (!empty($_POST['feedbackName']) && !empty($_POST['acadyear']) && !empty($_POST['acadhalf']) && !empty($_POST['sem']) && !empty($_POST['dept'])  && !empty($_POST['division']) &&  !empty($_POST['batch']) && !empty($_POST['class'])) {

    require_once('./adminlogics.class.php');
    $Obj = new adminlogics();

    // Store feedback
    $verification = $Obj->store_feedback($_POST['feedbackName'], $_POST['acadyear'], $_POST['acadhalf'], $_POST['sem'], $_POST['dept'], $_POST['division'], $_POST['batch'], $_POST['class']);
    
    if (!empty($verification['status']) && $verification['status'] == 1) {
        // Feedback successfully stored, now retrieve related students
        $students = $Obj->getStudentsByFeedback($_POST['dept'], $_POST['class'], $_POST['batch'], $_POST['division']);
        
        if (!empty($students['status']) && $students['status']==1) {


            // Auto Email Sending Script
            $email = 'nitinyadav.nrk@gmail.com';
            $fullname = 'Nitin yadav';

            date_default_timezone_set('Asia/Kolkata');
            $current_date = date('Y-m-d H:i:s');

            $mail= new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host='smtp.gmail.com';
            $mail->SMTPAuth=true;
            $mail->Username = 'nitinyadav.nrk@gmail.com';
            $mail->Password = 'dzjfcbpuwzmoyzyb';
            $mail->SMTPSecure='ssl';
            $mail->Port=465;

            $mail->setFrom('nitinyadav.nrk@gmail.com' ,'Starex Feedback');
            // $mail->addAddress($email);
            // $mail->isHTML(true);

            for($i=0;$i<$students['count'];$i++){
                
                $mail->addAddress($students['EmailId'][$i], $students['FirstName'][$i] . ' ' . $students['LastName'][$i]);
                $mail->isHTML(true);
                $mail->Subject = 'starex-Feedback Activation Alert!';
                $mail->Body = '
                <div style="border: 2px solid black; width: 80%;margin-left: auto;margin-right: auto;padding: 10px;">
                    <div style="display: flex;background-color: rgb(224, 221, 228);">
                        <div style="padding: 10px;">
                            <img src=".\Admin\assets\images\starex.png" width="173" height="76" alt="Starex University">
                        </div>
                    </div>
                    <br>
                    <hr>
                    <br>
                    <h3>Dear <b>' . $students['FirstName'][$i] . ' ' . $students['LastName'][$i] . ',</b></h3>
                    <br>
                    <p>Recently we have activated feedback, Please go through the below-mentioned link to give your valuable feedback, We appreciate your Time & Effort for giving the feedback</p>
                    <br>
                    <a href="http://localhost/collegemanagement/login.php?dept='.$_POST['dept'].'&class='.$_POST['class'].'&batch='.$_POST['batch'].'&division='.$_POST['division'].'&sem='.$_POST['sem'].'">Click here to give feedback</a>
                    <br>
                    <b>Login Credentials</b>
                    <p>username: <b>Your Registration Number</b></p>
                    <p>password: <b>Your Registration Number</b></p>
                    <br>
                    
                    <p><b>Regards!</b><br>
                        Team starex,<br>
                        Dept.of B-tech,<br>
                        Starex University Gurugram Haryana
                    </p>
                </div>
                <br><br>
                <p>Alerts Generated on <b>' . $current_date . '</b></p>
                <i>**This is an auto-generated email. Please do not reply to this email.**</i>';

                $mail->send();
                $mail->clearAddresses();
            }

            // Auto Email Sending Script End

            ?>

            <script>
                alert('Feedback Successfully Activated and Students Retrieved and count is <?php echo $students['count'] ?>');
                console.log(<?php echo json_encode($students); ?>); // For debugging purposes
            </script>
            <?php
            
        } else {
            ?>
            <script>
                alert('Feedback Successfully Activated but Failed to Retrieve Students');
            </script>
            <?php
        }
    } else {
        ?>
        <script>
            alert('Failed to send feedback');
        </script>
        <?php
    }
}



require_once('./adminlogics.class.php');
$obj = new adminlogics();
//Retrieve Batch
$verification3 = $obj->retrieve_batch();
if(!empty($verification3['status']) && $verification3['status']==1){

}
// Retrieve classes
$verification1 = $obj->retrieve_classes();
if(!empty($verification1['status']) && $verification1['status']==1){

}
// Retrieve Dept
$verification2 = $obj->retrieve_dept();
if(!empty($verification2['status']) && $verification2['status']==1){

}

// Retrieve Division
$verification4 = $obj->retrieve_divisions();
if(!empty($verification4['status']) && $verification4['status']==1){

}

// Retrieve Academic Year
$verification6 = $obj->retrieve_academicyears();
if(!empty($verification6['status']) && $verification6['status']==1){

}

?>

      <div class="container-fluid">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title fw-semibold mb-4 float-start">Activate Feedback</h5>
            <a href="./feedback.php" class="btn btn-sm btn-primary mb-4 float-end">View All</a>
          </div>
          <div class="card-body">
            

            <form action="./activateFeedback.php" method="post" enctype="multipart/form-data">   
                <div class="mb-3">
                    <label for="feedbackName" class="form-label">Feedback Name</label>
                    <input type="text" name="feedbackName" placeholder="e.g., Feedback 1" id="feedbackName" class="form-control" required>
                </div>

                 
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Academic Year</label>
                    <select name="acadyear" required id="dept" class="form-select">
                    <?php
                    if(!empty($verification6['status']) && $verification6['status']==1){
                        if($verification6['count']>0){
                            for($i=0;$i<$verification6['count'];$i++){
                                ?>
                                <option value="<?php echo $verification6['academicYearId'][$i]; ?>"><?php echo $verification6['acadyear'][$i]; ?></option>
                                <?php
                            }
                        }
                    }
                    ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Academic half</label>
                    <select name="acadhalf" required id="dept" class="form-select">
                        <option value="1">1</option>
                        <option value="2">2</option>
                    </select>
                </div>


                <div class="mb-3">
                    <label for="sem" class="form-label">Select Semester</label>
                    <select name="sem" required id="sem" class="form-select">
                        <option value="I">I</option>
                        <option value="II">II</option>
                        <option value="III">III</option>
                        <option value="IV">IV</option>
                        <option value="V">V</option>
                        <option value="VI">VI</option>
                        <option value="VII">VII</option>
                        <option value="VIII">VIII</option>
                    </select>
                </div>
                
              
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Dept</label>
                    <select name="dept" required id="dept" class="form-select">

                    <?php
                    if($_SESSION['role']=='coordinator'){
                      ?><option value="<?php echo $_SESSION['deptId'] ?>"><?php echo $_SESSION['dept'] ?></option><?php
                    }else{
                        if(!empty($verification2['status']) && $verification2['status']==1){
                            if($verification2['count']>0){
                                for($i=0;$i<$verification2['count'];$i++){
                                    ?>
                                    <option value="<?php echo $verification2['DepartmentId'][$i]; ?>"><?php echo $verification2['DepartmentName'][$i]; ?></option>
                                    <?php
                                }
                            }
                        }
                    }
                    ?>
                    
                    </select>
                </div>

                
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Division</label>
                    <select name="division" required id="division" class="form-select">
                    <?php
                    if(!empty($verification4['status']) && $verification4['status']==1){
                        if($verification4['count']>0){
                            for($i=0;$i<$verification4['count'];$i++){
                                ?>
                                <option value="<?php echo $verification4['DivisionId'][$i]; ?>"><?php echo $verification4['DivisionName'][$i]; ?></option>
                                <?php
                            }
                        }
                    }
                    ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Batch</label>
                    <select name="batch" required id="batch" class="form-select">
                    <?php
                    if(!empty($verification3['status']) && $verification3['status']==1){
                        if($verification3['count']>0){
                            for($i=0;$i<$verification3['count'];$i++){
                                ?>
                                <option value="<?php echo $verification3['batchId'][$i]; ?>"><?php echo $verification3['batchName'][$i]; ?></option>
                                <?php
                            }
                        }
                    }
                    ?>
                    </select>
                </div>
              
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Select Class</label>
                    <select name="class" required id="class" class="form-select">
                    <?php
                    if(!empty($verification1['status']) && $verification1['status']==1){
                        if($verification1['count']>0){
                            for($i=0;$i<$verification1['count'];$i++){
                                ?>
                                <option value="<?php echo $verification1['classId'][$i]; ?>"><?php echo $verification1['className'][$i]; ?></option>
                                <?php
                            }
                        }
                    }
                    ?>
                    </select>
                </div>
              
              <button type="submit" class="btn btn-primary">Activate Feedback</button>
            </form>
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