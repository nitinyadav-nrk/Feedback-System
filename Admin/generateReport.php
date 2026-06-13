<?php
require_once('./dompdf/autoload.inc.php');
use Dompdf\Dompdf;

$dompdf = new Dompdf();

if (!empty($_POST['teacher'])) {
    require_once('./adminlogics.class.php');
    $Obj = new adminlogics();
    $verification = $Obj->getReports($_POST['teacher']);
    if (empty($verification['status']) || $verification['status'] != 1) {
        ?>
        <script>
            alert('No Reports Found');
        </script>
        <?php
    }
}

if (!empty($verification['status']) && $verification['status'] == 1) {
    $sumQ1 = $sumQ2 = $sumQ3 = $sumQ4 = $sumQ5 = $sumQ6 = $sumQ7 = $sumQ8 = 0;
    $count = $verification['count'];

    for ($i = 0; $i < $count; $i++) {
        $AcademicYear = $verification['AcademicYear'][$i];
        $AcademicHalf = $verification['AcademicHalf'][$i];
        $TeacherName = $verification['TeacherName'][$i];
        $CourseCode = $verification['CourseCode'][$i];
        $CourseName = $verification['CourseName'][$i];
        $CourseType = $verification['CourseType'][$i];
        $Dept = $verification['Dept'][$i];
        $Sem = $verification['Sem'][$i];
        $Division = $verification['Division'][$i];
        $Batch = $verification['Batch'][$i];
        $created_at = $verification['created_at'][$i];
        $Q1 = $verification['Q1'][$i];
        $Q2 = $verification['Q2'][$i];
        $Q3 = $verification['Q3'][$i];
        $Q4 = $verification['Q4'][$i];
        $Q5 = $verification['Q5'][$i];
        $Q6 = $verification['Q6'][$i];
        $Q7 = $verification['Q7'][$i];
        $Q8 = $verification['Q8'][$i];

        $sumQ1 += $Q1;
        $sumQ2 += $Q2;
        $sumQ3 += $Q3;
        $sumQ4 += $Q4;
        $sumQ5 += $Q5;
        $sumQ6 += $Q6;
        $sumQ7 += $Q7;
        $sumQ8 += $Q8;
    }

    $averageQ1 = $sumQ1 / $count;
    $averageQ2 = $sumQ2 / $count;
    $averageQ3 = $sumQ3 / $count;
    $averageQ4 = $sumQ4 / $count;
    $averageQ5 = $sumQ5 / $count;
    $averageQ6 = $sumQ6 / $count;
    $averageQ7 = $sumQ7 / $count;
    $averageQ8 = $sumQ8 / $count;

    $attributes = [
        ['desc' => 'Punctuality', 'fs' => 5, 'da' => $averageQ1],
        ['desc' => 'Subject Knowledge', 'fs' => 5, 'da' => $averageQ2],
        ['desc' => 'Preparation of Subject', 'fs' => 5, 'da' => $averageQ3],
        ['desc' => 'Explaining Ability', 'fs' => 5, 'da' => $averageQ4],
        ['desc' => 'Problem / Doubt Solving Ability', 'fs' => 5, 'da' => $averageQ5],
        ['desc' => 'Encouraging participation and discussion in class', 'fs' => 5, 'da' => $averageQ6],
        ['desc' => 'Use of real-life examples and physical models', 'fs' => 5, 'da' => $averageQ7],
        ['desc' => 'General Behaviour with students', 'fs' => 5, 'da' => $averageQ8]
    ];

    foreach ($attributes as &$attribute) {
        $attribute['pd'] = number_format((($attribute['fs'] * 100) / $attribute['da']) - 100, 2);
        if ($attribute['da'] >= 4) {
            $attribute['performance'] = 'Excellent';
        } elseif ($attribute['da'] >= 3) {
            $attribute['performance'] = 'Better';
        } elseif ($attribute['da'] >= 2) {
            $attribute['performance'] = 'Good';
        } else {
            $attribute['performance'] = 'Poor';
        }
    }

    // Calculate overall averages
    $totalFS = $totalDA = $totalPD = 0;
    foreach ($attributes as $attribute) {
        $totalFS += $attribute['fs'];
        $totalDA += $attribute['da'];
        $totalPD += $attribute['pd'];
    }
    $averageFS = $totalFS / count($attributes);
    $averageDA = $totalDA / count($attributes);
    $averagePD = $totalPD / count($attributes);

    if ($averageDA >= 4) {
        $avg_performance = 'Excellent';
    } elseif ($averageDA >= 3) {
        $avg_performance = 'Better';
    } elseif ($averageDA >= 2) {
        $avg_performance = 'Good';
    } else {
        $avg_performance = 'Poor';
    }

    $html = '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Report</title>
        <style>
            body {
                margin: 0;
                padding: 0;
                border: 3px solid black;
            }
            .main-div {
                margin-left: 5%;
                margin-right: 5%;
            }
            .justify-content-around {
                display: flex;
                justify-content: space-around;
            }
            .justify-content-between {
                display: flex;
                justify-content: space-between;
            }
            .text-center {
                text-align: center;
            }
            .text-right {
                text-align: end;
            }
            .text-left {
                text-align: start;
            }
            .text-danger {
                color: red;
            }
            .table {
                width: 100%;
                border: 1px solid black;
                border-collapse: collapse;
            }
            .th, .td {
                border: 1px solid black;
            }
        </style>
    </head>
    <body>
        <div class="main-div">
            <div class="justify-content-around text-center">
                <div>
                    <h3>Hopes Foundation <br>Finolex Academy of Management and Technology, Ratnagiri <br> <u>Individual Feedback Report</u></h3>
                </div>
            </div>
            <hr>
            <div class="div2">
                <h3 class="text-center">Academic Year ' . $AcademicYear . ' (Second Half of 2023)</h3>
                <div class="justify-content-around">
                    <p>Feedback Date: <b>' . $created_at . '</b></p>
                    <p>Feedback No: <b>2</b></p>
                </div>
            </div>
            <hr>
            <div class="justify-content-around">
                <table>
                    <tr>
                        <td class="text-right">Faculty Name:</td>
                        <th class="text-left">' . $TeacherName . '</th>
                    </tr>
                    <tr>
                        <td class="text-right">Course Code & Name:</td>
                        <th class="text-left">' . $CourseCode . ' & ' . $CourseName . '</th>
                    </tr>
                </table>
            </div>
            <hr>
            <div class="justify-content-around">
                <table>
                    <tr>
                        <td class="text-right">Program:</td>
                        <th class="text-left">' . $Dept . '</th>
                    </tr>
                    <tr>
                        <td class="text-right">Semester:</td>
                        <th class="text-left">' . $Sem . '</th>
                    </tr>
                    <tr>
                        <td class="text-right">Division:</td>
                        <th class="text-left">' . $Division . '</th>
                    </tr>
                    <tr>
                        <td class="text-right">Batch:</td>
                        <th class="text-left">' . $Batch . '</th>
                    </tr>
                </table>
                <table>
                    <tr>
                        <td class="text-right">No of Faculty teaching the class:</td>
                        <th class="text-left">5</th>
                    </tr>
                    <tr>
                        <td class="text-right">No of students Participated:</td>
                        <th class="text-left">' . $count . '</th>
                    </tr>
                </table>
            </div>
            <hr>
            <p class="text-danger text-center"><b>Attribute wise Faculty Score on scale (1-5) - Below 2: Poor, 2 To < 3: Good, 3 To < 4: Better, 4 To 5: Excellent</b></p>
            <hr>
            <div>
                <table class="table">
                    <thead>
                        <tr>
                            <th class="th">Attribute</th>
                            <th class="th">Description</th>
                            <th class="th">Faculty Score (FS)</th>
                            <th class="th">Division Average (DA)</th>
                            <th class="th">Percentage Difference (PD)</th>
                            <th class="th">Performance (Based on faculty score)</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">';
                        foreach ($attributes as $index => $attribute) {
                            $html .= '<tr>
                                <td class="td">' . chr(65 + $index) . '</td>
                                <td class="td">' . $attribute['desc'] . '</td>
                                <td class="td">' . $attribute['fs'] . '</td>
                                <td class="td">' . number_format($attribute['da'], 2) . '</td>
                                <td class="td">' . $attribute['pd'] . '</td>
                                <td class="td">' . $attribute['performance'] . '</td>
                            </tr>';
                        }
                    $html .= '<tr>
                         <th class="th">I</th>
                        <th class="th">Average</th>
                        <th class="th">' . number_format($averageFS, 2) . '</th>
                        <th class="th">' . number_format($averageDA, 2) . '</th>
                        <th class="th">' . number_format($averagePD, 2) . '</th>
                        <th class="th">'.$avg_performance.'</th>
                    </tr>
                </tbody>
            </table>
            <p>*PD = [(FS * 100) / DA] – 100</p>
        </div>
        <hr>
        <div>
            <h3>Concluding remarks from the committee:</h3>
            <div class="text-right">
                <p>Appreciable performance in attributes: ......................</p>
                <p>Need to work on attributes: ......................</p>
                <br><br><br>
                <b>Convener, Feedback Committee</b>
            </div>
        </div>
    </div>
</body>
</html>';

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream('new file', array('Attachment' => 0));
}
?>
