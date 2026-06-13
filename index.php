<?php
session_start();

if (!empty($_SESSION['student'])) {
    require_once('./logics.class.php');
    $obj = new logics();
    $verification = $obj->getTeacherId($_SESSION['DeptId'], $_SESSION['ClassId'], $_SESSION['BatchId'], $_SESSION['DivisionId']);

    if (!isset($_SESSION['current_form'])) {
        $_SESSION['current_form'] = 0;
    }

    if (!empty($verification['status']) && $verification['status'] == 1) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $formIndex = $_POST['form_index'];
            $ratings = [];
            foreach ($_POST as $key => $value) {
                if (preg_match('/^rating_(\d+)_(\d+)$/', $key, $matches)) {
                    $index = $matches[1];
                    $question = $matches[2];
                    $ratings[$index][$question] = $value;
                }
            }
            // Process $ratings array (for example, save to database)
            // Mark the form as submitted
            $_SESSION['submitted_forms'][$formIndex] = true;

            // Prepare data for FeedbackData function
            $studentName = $_SESSION['FirstName'];
            $acadYear = $verification['AcademicYear'][$formIndex];
            $academicHalf = $verification['AcademicHalf'][$formIndex];
            $class = $verification['ClassName'][$formIndex] . ' ' . $verification['DepartmentName'][$formIndex];
            $sem = $_SESSION['sem'];
            $division = $verification['DivisionName'][$formIndex];
            $teacher = $verification['TeacherName'][$formIndex];
            $courseCode = $verification['CourseCode'][$formIndex];
            $courseName = $verification['CourseName'][$formIndex];
            $courseType = $verification['CourseType'][$formIndex];
            $batch = $verification['BatchName'][$formIndex];
            $question1 = $ratings[$formIndex][1] ?? null;
            $question2 = $ratings[$formIndex][2] ?? null;
            $question3 = $ratings[$formIndex][3] ?? null;
            $question4 = $ratings[$formIndex][4] ?? null;
            $question5 = $ratings[$formIndex][5] ?? null;
            $question6 = $ratings[$formIndex][6] ?? null;
            $question7 = $ratings[$formIndex][7] ?? null;
            $question8 = $ratings[$formIndex][8] ?? null;

            // Call FeedbackData function with all parameters
            $result = $obj->FeedbackData($acadYear, $academicHalf,$teacher,$courseCode,$courseName,$courseType, $class, $sem, $division,$batch,   $question1, $question2, $question3, $question4, $question5, $question6, $question7, $question8,base64_encode($studentName));

            // Increment the current form index
            $_SESSION['current_form']++;
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Starex university</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="bg-light container-fluid border-bottom d-flex justify-content-between">
        <img src="./assets/images/starex.png" width="173px" alt="" />
        <a href="./logout.php" class="my-auto p-1 btn btn-sm btn-primary">LogOut</a>
    </div>
    <br><br>
    <div class="container">
        <h2 class="alert alert-success">Welcome, <?php echo $_SESSION['FirstName'] ?>!</h2>
        <?php
        if (!empty($verification['status']) && $verification['status'] == 1) {
            if ($verification['count'] > 0) {
                $i = $_SESSION['current_form'];
                if ($i < $verification['count']) {
                    $totalForms = $verification['count'];
                    $formsLeft = $totalForms - $i;
        ?>
        <div class="card">
            <div class="card-header">
                <h2 class="text-center">AY <?php echo $verification['AcademicYear'][$i]; ?>: <?php echo ($verification['AcademicHalf'][$i] == 1) ? "Odd Semester" : "Even Semester"; ?></h2>
                <div class="d-flex justify-content-around">
                    <h5>Class: <b><?php echo $verification['ClassName'][$i] . ' ' . $verification['DepartmentName'][$i]; ?></b></h5>
                    <h5>Sem: <b><?php echo $_SESSION['sem']; ?></b></h5>
                    <h5>Div: <b><?php echo $verification['DivisionName'][$i]; ?></b></h5>
                </div>
                <div class="d-flex justify-content-around">
                    <h6>Faculty Member: <b>Prof. <?php echo $verification['TeacherName'][$i]; ?></b></h6>
                    <h6>Course Code and Name: <b><?php echo $verification['CourseCode'][$i] . ' : ' . $verification['CourseName'][$i] . ' (' . $verification['CourseType'][$i] . ')'; ?></b></h6>
                </div>
            </div>
            <div class="card-body">
                <p class="text-danger text-center">***Note: 1 is the lowest rating and 5 is the highest rating. (5 - Excellent, 4 - Very Good 3 - Good 2 - Average  1 - Below Average)***</p>
                <br>
                <p class="text-center">You have <?php echo $formsLeft; ?> form(s) left out of <?php echo $totalForms; ?>.</p>
                <form action="" method="post">
                    <input type="hidden" name="form_index" value="<?php echo $i; ?>">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th></th>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>5</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $questions = [
                                'Punctuality',
                                'Subject Knowledge',
                                'Preparation of Subject',
                                'Explaining Ability',
                                'Problem/Doubt Solving Ability',
                                'Encouraging Participation & Discussion in Online Class',
                                'Use of Real Life Examples and Physical Models',
                                'General Behavior with Students'
                            ];
                            foreach ($questions as $qIndex => $question) {
                            ?>
                            <tr>
                                <th style="width: 400px;"><?php echo ($qIndex + 1) . '. ' . $question; ?></th>
                                <?php for ($rating = 1; $rating <= 5; $rating++) { ?>
                                <td>
                                    <input type="radio" class="form-check-input" name="rating_<?php echo $i; ?>_<?php echo $qIndex + 1; ?>" value="<?php echo $rating; ?>" required>
                                </td>
                                <?php } ?>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <br>
                    <center>
                        <input type="submit" name="submit" class="btn btn-primary" value="<?php echo ($i == $totalForms - 1) ? 'Submit' : 'Next'; ?>">
                    </center>
                </form>
            </div>
        </div>
        <br>
        <?php
                } else {
                    echo "<h3>Thank you for submitting all the forms. Please <a href='./logout.php'>logout</a>.</h3>";
                }
            } else {
                echo "No Feedback Found";
            }
        } else {
            echo "No Feedback Found";
        }
        ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
<?php
} else {
    header('location: login.php');
}
?>
