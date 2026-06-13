<?php
require_once('dbcredentials.class.php');

class logics extends dbcredentials{


    public function getContacts(){
        $result = array();

        $result['status']=0;

        $connection = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $connection->prepare("SELECT name,email,mob_no,sub,message FROM contact_us");

        if($query->execute()){
            $query->bind_result($name,$email,$mob_no,$sub,$message);
            $i=1;
            while($query->fetch()){
                $result['name'][$i]=$name;
                $result['email'][$i]=$email;
                $result['mob_no'][$i]=$mob_no;
                $result['sub'][$i]=$sub;
                $result['message'][$i]=$message;
                $i++;
            }
            $result['count']=$i;


            $result['status']=1;
        }

        return $result;

    }

    public function getInquiry(){
        $result = array();

        $result['status']=0;

        $connection = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $connection->prepare("SELECT checkbox,pincode,name,email,mob_no FROM  inquiry");

        if($query->execute()){
            $query->bind_result($checkbox,$pincode,$name,$email,$mob_no);
            $i=1;
            while($query->fetch()){
                $result['checkbox'][$i]=$checkbox;
                $result['pincode'][$i]=$pincode;
                $result['name'][$i]=$name;
                $result['email'][$i]=$email;
                $result['mob_no'][$i]=$mob_no;
                $i++;
            }
            $result['count']=$i;


            $result['status']=1;
        }

        return $result;

    }
    public function getCall(){
        $result = array();

        $result['status']=0;

        $connection = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $connection->prepare("SELECT name,mob_no,pincode,selection,remarks FROM  request_call");

        if($query->execute()){
            $query->bind_result($name,$mob_no,$pincode,$selection,$remarks);
            $i=1;
            while($query->fetch()){
                $result['name'][$i]=$name;
                $result['mob_no'][$i]=$mob_no;
                $result['pincode'][$i]=$pincode;
                $result['selection'][$i]=$selection;
                $result['remarks'][$i]=$remarks;
                $i++;
            }
            $result['count']=$i;


            $result['status']=1;
        }

        return $result;

    }


    public function getTeacherId($dept,$class,$batch,$division){
        $res = array();

        $res['status']=0;

        $connection = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $connection->prepare(
            "SELECT courseteachermapping.CTMId,academicyears.acadyear, courseteachermapping.AcademicHalf,departments.DepartmentName,divisions.DivisionName,courses.CourseName,courses.CourseType,courses.CourseCode, users.username,batch.batchName,classes.className,   courseteachermapping.created_at 
         FROM courseteachermapping 
         JOIN classes ON courseteachermapping.ClassId = classes.classId 
         JOIN departments ON courseteachermapping.DeptId=departments.DepartmentId 
         JOIN batch ON courseteachermapping.BatchId=batch.batchId 
         JOIN divisions ON courseteachermapping.DivisionId=divisions.DivisionId 
         JOIN academicyears ON courseteachermapping.AcadId=academicyears.AcademicYearId 
         JOIN courses ON courseteachermapping.CourseId=courses.CourseId 
         JOIN users ON courseteachermapping.UserId=users.userId 
         WHERE (courseteachermapping.status = 1 && courseteachermapping.DeptId=? AND courseteachermapping.ClassId=? AND courseteachermapping.BatchId=? AND courseteachermapping.DivisionId=?)
         ORDER BY courseteachermapping.created_at DESC"
        //  "SELECT AcadId,AcademicHalf,CourseId,UserId FROM  courseteachermapping WHERE DeptId=? AND ClassId=? AND BatchId=? AND DivisionId=? "
        );

        $query->bind_param('ssss',$dept,$class,$batch,$division);

        if($query->execute()){
            $query->bind_result($CTMId,$AcademicYear,$AcademicHalf,$DepartmentName,$DivisionName,$CourseName,$CourseType,$CourseCode,$TeacherName,$BatchName,$ClassName,$created_at);
            $i=0;
            while($query->fetch()){
                $res['CTMId'][$i]=$CTMId;
                $res['AcademicYear'][$i]=$AcademicYear;
                $res['AcademicHalf'][$i]=$AcademicHalf;
                $res['DepartmentName'][$i]=$DepartmentName;
                $res['DivisionName'][$i]=$DivisionName;
                $res['CourseName'][$i]=$CourseName;
                $res['CourseType'][$i]=$CourseType;
                $res['CourseCode'][$i]=$CourseCode;
                $res['TeacherName'][$i]=$TeacherName;
                $res['BatchName'][$i]=$BatchName;
                $res['ClassName'][$i]=$ClassName;
                $res['created_at'][$i]=$created_at;
                $i++;

            $res['status']=1;

            }
            $res['count']=$i;


        }

        return $res;

    }


    public function login($username,$dept,$class,$batch,$division){
        $result = array();

        $result['status']=0;

        $connection = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $connection->prepare("SELECT RegistrationNumber,FirstName,DeptId,ClassId,BatchId,DivisionId FROM  students WHERE (RegistrationNumber=? AND DeptId=? AND ClassId=? AND BatchId=? AND DivisionId=?) ");
        $query->bind_param('sssss',$username,$dept,$class,$batch,$division);

        if($query->execute()){
            $query->bind_result($RegistrationNumber,$FirstName,$DeptId,$ClassId,$BatchId,$DivisionId);
            
            while($query->fetch()){
                $result['RegistrationNumber']=$RegistrationNumber;
                $result['FirstName']=$FirstName;
                $result['DeptId']=$DeptId;
                $result['ClassId']=$ClassId;
                $result['BatchId']=$BatchId;
                $result['DivisionId']=$DivisionId;

                $result['status']=1;

            }
            


        }

        return $result;

    }


    


    // Check Feedback
    public function check_feedback($DeptId,$ClassId,$BatchId,$DivisionId){
        $res = array();

        $res['status']=0;

        $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $con->prepare("SELECT status from feedback WHERE DeptId=?  ");

        $query->bind_param('s',$DeptId);

        if($query->execute()){
            $query->bind_result($feedbackName);
            while($query->execute()){
                $res['feedbackName']=$feedbackName;
                $res['status']=1;

            }
        }else{
            $err = "Not Executed";
        }

        return $res;
    }

    // $new = $connection->prepare("SELECT feedbackName from feedback WHERE DeptId=? AND ClassId=? AND BatchId=? AND DivisionId=? ");
    // $new->bind_param('ssss',$deptId,$classId,$batchId,$divisionId);

    // if($new->execute()){
    //     $new->bind_result($feedbackName);

    //     while($new->fetch()){
    //         $result['feedbackName']=$feedbackName;
    //         $result['status']=1;
    //     }
    // }
    
    
    



    // Store Packages
    public function store_packages($heading,$nights,$days,$rating,$mobile,$description,$image){
        $res = array();

        $res['status']=0;

        $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $con->prepare("INSERT INTO packages (heading,nights,days,rating,expert_no,description,image) values (?,?,?,?,?,?,?)");

        $query->bind_param('sssssss',$heading,$nights,$days,$rating,$mobile,$description,$image);

        if($query->execute()){
            $res['status']=1;
        }else{
            $err = "Not Executed";
        }

        return $res;
    }

    // Store Blogs
    public function store_blogs($image,$heading,$description,$meta){

        $res = array();

        $res['status']=0;

        $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $con->prepare("INSERT INTO blogs (image,heading,description,meta) values (?,?,?,?)");

        $query->bind_param('ssss',$image,$heading,$description,$meta);

        if($query->execute()){
            $res['status']=1;
        }else{
            $err = "Not Executed";
        }

        return $res;
    }


    
    public function retrieve_packages(){
        $res = array();

        $res['status']=0;

        $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $con->prepare("SELECT sno,image,heading,rating,nights,days,expert_no,description,created_at FROM packages ORDER BY sno DESC");

        if($query->execute()){
            $query->bind_result($sno,$image,$heading,$rating,$nights,$days,$expert_no,$description,$created_at);
            $i=0;
            while($query->fetch()){
                $res['sno'][$i]=$sno;
                $res['image'][$i]=$image;
                $res['heading'][$i]=$heading;
                $res['rating'][$i]=$rating;
                $res['heading'][$i]=$heading;
                $res['nights'][$i]=$nights;
                $res['days'][$i]=$days;
                $res['expert_no'][$i]=$expert_no;
                $res['description'][$i]=$description;
                $res['created_at'][$i]=$created_at;
                $i++;
            }
            $res['count']=$i;

            $res['status']=1;
        }else{
            $err = "Not Executed";
        }

        return $res;
    }


    public function retrieve_blogs(){
        $res = array();

        $res['status']=0;

        $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $con->prepare("SELECT sno,image,heading,meta,description,created_at FROM blogs ORDER BY sno DESC");

        if($query->execute()){
            $query->bind_result($sno,$image,$heading,$meta,$description,$created_at);
            $i=0;
            while($query->fetch()){
                $res['sno'][$i]=$sno;
                $res['image'][$i]=$image;
                $res['heading'][$i]=$heading;
                $res['meta'][$i]=$meta;
                $res['heading'][$i]=$heading;
                $res['description'][$i]=$description;
                $res['created_at'][$i]=$created_at;
                $i++;
            }
            $res['count']=$i;

            $res['status']=1;
        }else{
            $err = "Not Executed";
        }

        return $res;
    }


    public function contact(){
        $res = array();

        $res['status']=0;

        $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $con->prepare("SELECT sno,name,email,phone,subject,message,created_at FROM contact ORDER BY sno DESC");

        if($query->execute()){
            $query->bind_result($sno,$name,$email,$mobile,$subject,$message,$created_at);
            $i=0;
            while($query->fetch()){
                $res['sno'][$i]=$sno;
                $res['name'][$i]=$name;
                $res['email'][$i]=$email;
                $res['mobile'][$i]=$mobile;
                $res['subject'][$i]=$subject;
                $res['message'][$i]=$message;
                $res['created_at'][$i]=$created_at;
                $i++;
            }
            $res['count']=$i;

            $res['status']=1;
        }else{
            $err = "Not Executed";
        }

        return $res;
    }


    // Store Feedback Result
    
    // Store Packages
    public function FeedbackData($AcademicYear,$AcademicHalf,$TeacherName,$CourseCode,$CourseName,$CourseType,$Dept,$Sem,$Division,$Batch,$Q1,$Q2,$Q3,$Q4,$Q5,$Q6,$Q7,$Q8,$student){
        $res = array();

        $res['res_status']=0;

        $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $con->prepare("INSERT INTO result (AcademicYear,AcademicHalf,TeacherName,CourseCode,CourseName,CourseType,Dept,Sem,Division,Batch,Q1,Q2,Q3,Q4,Q5,Q6,Q7,Q8,student) values (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

        $query->bind_param('sssssssssssssssssss',$AcademicYear,$AcademicHalf,$TeacherName,$CourseCode,$CourseName,$CourseType,$Dept,$Sem,$Division,$Batch,$Q1,$Q2,$Q3,$Q4,$Q5,$Q6,$Q7,$Q8,$student);

        if($query->execute()){
            $res['res_status']=1;
        }else{
            $err = "Not Executed";
        }

        return $res;
    }




}







?>
