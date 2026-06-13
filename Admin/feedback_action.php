<?php
if(!empty($_GET['id']) ){

    require_once('./adminlogics.class.php');
    $Obj = new adminlogics();

    if($_GET['action']=='stop'){
        $verification = $Obj->action_feedback($_GET['id']);
        if(!empty($verification['status']) && $verification['status']==1){
            ?>
            <script>
                alert('Feedback Successfully Stopped');
                window.location.href="feedback.php";
            </script>
            <?php
        }else{
            ?>
            <script>
                alert('Failed to Stop');
                window.location.href="feedback.php";
            </script>
            <?php
        }
    }elseif($_GET['action']=='start'){
        $verification = $Obj->action_feedback1($_GET['id']);
        if(!empty($verification['status']) && $verification['status']==1){
            ?>
            <script>
                alert('Feedback Successfully Restarted');
                window.location.href="feedback.php";
            </script>
            <?php
        }else{
            ?>
            <script>
                alert('Failed to Start');
                window.location.href="feedback.php";
            </script>
            <?php
        }
    }

}

?>