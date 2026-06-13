<?php
require_once('dbcredentials.class.php');

class adminlogics extends dbcredentials{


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


    public function login($username,$password){
        $result = array();

        $result['status']=0;

        $connection = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $connection->prepare(
            // "SELECT userType FROM  users WHERE username=? AND Password=?"
            "SELECT  users.userType,users.DeptId,departments.DepartmentName
             FROM users 
             JOIN departments ON users.DeptId = departments.DepartmentId 
             WHERE users.username=? AND users.Password=?"
             
            );

        $query->bind_param('ss',$username,$password);
        if($query->execute()){
            $query->bind_result($role,$deptId,$dept);
            while($query->fetch()){
                $result['role']=$role;
                $result['dept']=$dept;
                $result['deptId']=$deptId;
                $result['status']=1;

            }

        }

        return $result;

    }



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


    public function getFacultyByDept($deptId){
        $res = array();

        $res['status']=0;

        $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $con->prepare(
            "SELECT  userId,username from users WHERE DeptId=? "
        
        );
        $query->bind_param('s',$deptId);

        if($query->execute()){
            $query->bind_result($userId,$userName);
            $i=0;
            while($query->fetch()){
                $res['userId'][$i]=$userId;
                $res['userName'][$i]=$userName;

                $i++;
            }
            $res['count']=$i;

            $res['status']=1;
        }else{
            $err = "Not Executed";
        }

        return $res;
    }

    public function getReports($teacher){
        $res = array();

        $res['status']=0;

        $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $con->prepare(
            "SELECT  AcademicYear,AcademicHalf,TeacherName,CourseCode,CourseName,CourseType,Dept,Sem,Division,Batch,Q1,Q2,Q3,Q4,Q5,Q6,Q7,Q8,created_at from result WHERE TeacherName=? "
        
        );
        $query->bind_param('s',$teacher);

        if($query->execute()){
            $query->bind_result($AcademicYear,$AcademicHalf,$TeacherName,$CourseCode,$CourseName,$CourseType,$Dept,$Sem,$Division,$Batch,$Q1,$Q2,$Q3,$Q4,$Q5,$Q6,$Q7,$Q8,$created_at);
            $i=0;
            while($query->fetch()){
                $res['AcademicYear'][$i]=$AcademicYear;
                $res['AcademicHalf'][$i]=$AcademicHalf;
                $res['TeacherName'][$i]=$TeacherName;
                $res['CourseCode'][$i]=$CourseCode;
                $res['CourseName'][$i]=$CourseName;
                $res['CourseType'][$i]=$CourseType;
                $res['Dept'][$i]=$Dept;
                $res['Division'][$i]=$Division;
                $res['Sem'][$i]=$Sem;
                $res['Batch'][$i]=$Batch;
                $res['Q1'][$i]=$Q1;
                $res['Q2'][$i]=$Q2;
                $res['Q3'][$i]=$Q3;
                $res['Q4'][$i]=$Q4;
                $res['Q5'][$i]=$Q5;
                $res['Q6'][$i]=$Q6;
                $res['Q7'][$i]=$Q7;
                $res['Q8'][$i]=$Q8;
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


    public function FeedbackStatusCheck($sem,$dept,$division,$batch,$class){
        $res = array();

        $res['status']=0;

        $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $con->prepare("SELECT status FROM feedback WHERE Sem=? AND DeptId=? DivisionId=? AND BatchId=? AND ClassId=? ");
        $query->bind_param('sssss',$sem,$dept,$division,$batch,$class);

        if($query->execute()){
            $query->bind_result($status);
            
            while($query->fetch()){
                
                $res['status_key']=$status;
                
            }
            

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

    // Adding data
    public function store_dept($dept){
        $res = array();

        $res['status']=0;

        $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $con->prepare("INSERT INTO departments (DepartmentName) values (?)");

        $query->bind_param('s',$dept);

        if($query->execute()){
            $res['status']=1;
        }else{
            $err = "Not Executed";
        }

        return $res;
    }

    public function retrieve_dept(){
        $res = array();

        $res['status']=0;

        $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $con->prepare("SELECT DepartmentId,DepartmentName,created_at FROM departments WHERE status=1 ORDER BY DepartmentId DESC");

        if($query->execute()){
            $query->bind_result($DepartmentId,$DepartmentName,$created_at);
            $i=0;
            while($query->fetch()){
                $res['DepartmentId'][$i]=$DepartmentId;
                $res['DepartmentName'][$i]=$DepartmentName;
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

// For Users data
    public function store_users($username,$FirstName,$MiddleName,$LastName,$MobileNumber,$Email,$password,$userType,$DeptId){
        $res = array();

        $res['status']=0;

        $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $con->prepare("INSERT INTO users (username,FirestName,MiddleName,LastName,MobileNumber,Email,password,userType,DeptId) values (?,?,?,?,?,?,?,?,?)");

        $query->bind_param('sssssssss',$username,$FirstName,$MiddleName,$LastName,$MobileNumber,$Email,$password,$userType,$DeptId);

        if($query->execute()){
            $res['status']=1;
        }else{
            $err = "Not Executed";
        }

        return $res;
    }

    public function retrieve_users(){
        $res = array();

        $res['status']=0;

        $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $con->prepare(
            "SELECT users.userId, users.username, users.FirestName, users.MiddleName, users.LastName, 
                    users.MobileNumber, users.Email, users.password, users.userType, 
                    departments.DepartmentName, users.created_at 
             FROM users 
             JOIN departments ON users.DeptId = departments.DepartmentId 
             WHERE users.status = 1 
             ORDER BY users.created_at DESC"
        );

        if($query->execute()){
            $query->bind_result($userId,$username,$FirstName,$MiddleName,$LastName,$MobileNumber,$Email,$password,$userType,$DeptId,$created_at);
            $i=0;
            while($query->fetch()){
                $res['userId'][$i]=$userId;
                $res['username'][$i]=$username;
                $res['FirstName'][$i]=$FirstName;
                $res['MiddleName'][$i]=$MiddleName;
                $res['LastName'][$i]=$LastName;
                $res['MobileNumber'][$i]=$MobileNumber;
                $res['Email'][$i]=$Email;
                $res['password'][$i]=$password;
                $res['userType'][$i]=$userType;
                $res['DeptId'][$i]=$DeptId;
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


// For Academic Years data
    public function store_academicyears($acadyear){
        $res = array();

        $res['status']=0;

        $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $con->prepare("INSERT INTO academicyears (acadyear) values (?)");

        $query->bind_param('s',$acadyear);

        if($query->execute()){
            $res['status']=1;
        }else{
            $err = "Not Executed";
        }

        return $res;
    }

    public function retrieve_academicyears(){
        $res = array();

        $res['status']=0;

        $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

        $query = $con->prepare("SELECT academicYearId,acadyear,created_at FROM academicyears WHERE status=1 ORDER BY created_at DESC");

        if($query->execute()){
            $query->bind_result($academicYearId,$acadyear,$created_at);
            $i=0;
            while($query->fetch()){
                $res['academicYearId'][$i]=$academicYearId;
                $res['acadyear'][$i]=$acadyear;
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


    
// For Classes data
public function store_classes($className,$DeptId){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare("INSERT INTO classes (className,DeptId) values (?,?)");

    $query->bind_param('ss',$className,$DeptId);

    if($query->execute()){
        $res['status']=1;
    }else{
        $err = "Not Executed";
    }

    return $res;
}

public function retrieve_classes(){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare(
        "SELECT classes.classId, classes.className, 
                departments.DepartmentName, classes.created_at 
         FROM classes 
         JOIN departments ON classes.DeptId = departments.DepartmentId 
         WHERE classes.status = 1 
         ORDER BY classes.created_at DESC"
    );

    if($query->execute()){
        $query->bind_result($classId,$className,$DeptName,$created_at);
        $i=0;
        while($query->fetch()){
            $res['classId'][$i]=$classId;
            $res['className'][$i]=$className;
            $res['DeptName'][$i]=$DeptName;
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


// For Division data
public function store_division($DivisionName,$ClassId,$AcadId,$AcadHalfId){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare("INSERT INTO divisions (DivisionName,ClassId,AcadId,AcadHalfId) values (?,?,?,?)");

    $query->bind_param('ssss',$DivisionName,$ClassId,$AcadId,$AcadHalfId);

    if($query->execute()){
        $res['status']=1;
    }else{
        $err = "Not Executed";
    }

    return $res;
}

public function retrieve_divisions(){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare(
        "SELECT divisions.DivisionId, divisions.DivisionName,  divisions.AcadHalfId, 
                classes.className,academicyears.acadYear, divisions.created_at 
         FROM divisions 
         JOIN classes ON divisions.ClassId = classes.classId 
         JOIN academicyears ON divisions.AcadId=academicyears.academicYearId 
         WHERE divisions.status = 1 
         ORDER BY divisions.created_at DESC"
    );

    if($query->execute()){
        $query->bind_result($DivisionId,$DivisionName,$AcadHalf,$className,$acadYear,$created_at);
        $i=0;
        while($query->fetch()){
            $res['DivisionId'][$i]=$DivisionId;
            $res['DivisionName'][$i]=$DivisionName;
            $res['className'][$i]=$className;
            $res['acadYear'][$i]=$acadYear;
            $res['AcadHalf'][$i]=$AcadHalf;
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

// For Course data
public function store_course($CourseName,$CourseType,$CourseCode){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare("INSERT INTO courses (CourseName,CourseType,CourseCode) values (?,?,?)");

    $query->bind_param('sss',$CourseName,$CourseType,$CourseCode);

    if($query->execute()){
        $res['status']=1;
    }else{
        $err = "Not Executed";
    }

    return $res;
}

public function retrieve_courses(){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare(
        "SELECT CourseId,CourseName,CourseType,CourseCode,created_at 
         FROM courses WHERE status=1
         ORDER BY created_at DESC"
    );

    if($query->execute()){
        $query->bind_result($CourseId,$CourseName,$CourseType,$CourseCode,$created_at);
        $i=0;
        while($query->fetch()){
            $res['CourseId'][$i]=$CourseId;
            $res['CourseName'][$i]=$CourseName;
            $res['CourseType'][$i]=$CourseType;
            $res['CourseCode'][$i]=$CourseCode;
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



// For Course data
public function store_batch($BatchName,$ClassId,$DeptId,$CourseId,$AcadHalf){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare("INSERT INTO batch (BatchName,ClassId,DeptId,CourseId,AcadHalf) values (?,?,?,?,?)");

    $query->bind_param('sssss',$BatchName,$ClassId,$DeptId,$CourseId,$AcadHalf);

    if($query->execute()){
        $res['status']=1;
    }else{
        $err = "Not Executed";
    }

    return $res;
}

public function retrieve_batch(){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare(
        "SELECT batch.batchId, batch.BatchName,  classes.className, 
                departments.DepartmentName,courses.CourseName, batch.AcadHalf, batch.created_at 
         FROM batch 
         JOIN classes ON batch.ClassId = classes.classId 
         JOIN departments ON batch.DeptId=departments.DepartmentId 
         JOIN courses ON batch.CourseId=courses.CourseId 
         WHERE batch.status = 1 
         ORDER BY batch.created_at DESC"
    );

    if($query->execute()){
        $query->bind_result($batchId,$batchName,$ClassName,$DepartmentName,$CourseName,$AcadHalf,$created_at);
        $i=0;
        while($query->fetch()){
            $res['batchId'][$i]=$batchId;
            $res['batchName'][$i]=$batchName;
            $res['ClassName'][$i]=$ClassName;
            $res['DepartmentName'][$i]=$DepartmentName;
            $res['CourseName'][$i]=$CourseName;
            $res['AcadHalf'][$i]=$AcadHalf;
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



// For Course data
public function store_student($RegistrationNumber,$FirstName,$MiddleName,$LastName,$PhoneNumber,$EmailId,$ParentsPhoneNumber,$ParentsEmailId,$DeptId,$ClassId,$BatchId,$DivisionId){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare("INSERT INTO students (RegistrationNumber,FirstName,MiddleName,LastName,PhoneNumber,EmailId,ParentsPhoneNumber,ParentsEmailId,DeptId,ClassId,BatchId,DivisionId) values (?,?,?,?,?,?,?,?,?,?,?,?)");

    $query->bind_param('ssssssssssss',$RegistrationNumber,$FirstName,$MiddleName,$LastName,$PhoneNumber,$EmailId,$ParentsPhoneNumber,$ParentsEmailId,$DeptId,$ClassId,$BatchId,$DivisionId);

    if($query->execute()){
        $res['status']=1;
    }else{
        $err = "Not Executed";
    }

    return $res;
}

public function retrieve_students(){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare(
        "SELECT students.RegistrationNumber, students.FirstName,students.MiddleName,students.LastName,students.PhoneNumber, students.EmailId,students.ParentsPhoneNumber,students.ParentsEmailId, departments.DepartmentName, classes.className, batch.batchName, divisions.DivisionName,   students.created_at 
         FROM students 
         JOIN classes ON students.ClassId = classes.classId 
         JOIN departments ON students.DeptId=departments.DepartmentId 
         JOIN batch ON students.BatchId=batch.batchId 
         JOIN divisions ON students.DivisionId=divisions.DivisionId 
         WHERE students.status = 1 
         ORDER BY students.created_at DESC"
    );

    if($query->execute()){
        $query->bind_result($RegistrationNumber,$FirstName,$MiddleName,$LastName,$PhoneNumber,$EmailId,$ParentsPhoneNumber,$ParentsEmailId,$DepartmentName,$className,$batchName,$DivisionName,$created_at);
        $i=0;
        while($query->fetch()){
            $res['RegistrationNumber'][$i]=$RegistrationNumber;
            $res['FirstName'][$i]=$FirstName;
            $res['MiddleName'][$i]=$MiddleName;
            $res['LastName'][$i]=$LastName;
            $res['PhoneNumber'][$i]=$PhoneNumber;
            $res['EmailId'][$i]=$EmailId;
            $res['ParentsPhoneNumber'][$i]=$ParentsPhoneNumber;
            $res['ParentsEmailId'][$i]=$ParentsEmailId;
            $res['DepartmentName'][$i]=$DepartmentName;
            $res['className'][$i]=$className;
            $res['batchName'][$i]=$batchName;
            $res['DivisionName'][$i]=$DivisionName;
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

// For CTM data
public function store_CTM($teacher,$acadyear,$acadhalf,$dept,$division,$course,$batch,$class){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare("INSERT INTO courseteachermapping (AcadId,AcademicHalf,DeptId,DivisionId,CourseId,UserId,BatchId,classId) values (?,?,?,?,?,?,?,?)");

    $query->bind_param('ssssssss',$acadyear,$acadhalf,$dept,$division,$course,$teacher,$batch,$class);

    if($query->execute()){
        $res['status']=1;
    }else{
        $err = "Not Executed";
    }

    return $res;
}

public function retrieve_CTM(){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare(
        "SELECT courseteachermapping.CTMId,academicyears.acadyear, courseteachermapping.AcademicHalf,departments.DepartmentName,divisions.DivisionName,courses.CourseName, users.username,batch.batchName,classes.className,   courseteachermapping.created_at 
         FROM courseteachermapping 
         JOIN classes ON courseteachermapping.ClassId = classes.classId 
         JOIN departments ON courseteachermapping.DeptId=departments.DepartmentId 
         JOIN batch ON courseteachermapping.BatchId=batch.batchId 
         JOIN divisions ON courseteachermapping.DivisionId=divisions.DivisionId 
         JOIN academicyears ON courseteachermapping.AcadId=academicyears.AcademicYearId 
         JOIN courses ON courseteachermapping.CourseId=courses.CourseId 
         JOIN users ON courseteachermapping.UserId=users.userId 
         WHERE courseteachermapping.status = 1 
         ORDER BY courseteachermapping.created_at DESC"
    );

    if($query->execute()){
        $query->bind_result($CTMId,$AcademicYear,$AcademicHalf,$DepartmentName,$DivisionName,$CourseName,$TeacherName,$BatchName,$ClassName,$created_at);
        $i=0;
        while($query->fetch()){
            $res['CTMId'][$i]=$CTMId;
            $res['AcademicYear'][$i]=$AcademicYear;
            $res['AcademicHalf'][$i]=$AcademicHalf;
            $res['DepartmentName'][$i]=$DepartmentName;
            $res['DivisionName'][$i]=$DivisionName;
            $res['CourseName'][$i]=$CourseName;
            $res['TeacherName'][$i]=$TeacherName;
            $res['BatchName'][$i]=$BatchName;
            $res['ClassName'][$i]=$ClassName;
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


// For Feedback data
public function store_feedback($feedbackName,$acadyear,$acadhalf,$sem,$dept,$division,$batch,$class){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare("INSERT INTO feedback (feedbackName,AcadId,AcademicHalf,sem,DeptId,DivisionId,BatchId,classId) values (?,?,?,?,?,?,?,?)");

    $query->bind_param('ssssssss',$feedbackName,$acadyear,$acadhalf,$sem,$dept,$division,$batch,$class);

    if($query->execute()){
        $res['status']=1;
    }else{
        $err = "Not Executed";
    }

    return $res;
}

public function retrieve_feedback(){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare(
        "SELECT feedback.sno,feedback.feedbackName,academicyears.acadyear, feedback.AcademicHalf,feedback.sem,departments.DepartmentName,divisions.DivisionName,batch.batchName,classes.className,   feedback.status, feedback.created_at 
         FROM feedback 
         JOIN classes ON feedback.ClassId = classes.classId 
         JOIN departments ON feedback.DeptId=departments.DepartmentId 
         JOIN batch ON feedback.BatchId=batch.batchId 
         JOIN divisions ON feedback.DivisionId=divisions.DivisionId 
         JOIN academicyears ON feedback.AcadId=academicyears.AcademicYearId 
         ORDER BY feedback.created_at DESC"
    );

    if($query->execute()){
        $query->bind_result($sno,$feedbackName,$AcademicYear,$AcademicHalf,$sem,$DepartmentName,$DivisionName,$BatchName,$ClassName,$status,$created_at);
        $i=0;
        while($query->fetch()){
            $res['sno'][$i]=$sno;
            $res['feedbackName'][$i]=$feedbackName;
            $res['AcademicYear'][$i]=$AcademicYear;
            $res['AcademicHalf'][$i]=$AcademicHalf;
            $res['sem'][$i]=$sem;
            $res['DepartmentName'][$i]=$DepartmentName;
            $res['DivisionName'][$i]=$DivisionName;
            $res['BatchName'][$i]=$BatchName;
            $res['ClassName'][$i]=$ClassName;
            $res['status1'][$i]=$status;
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

public function action_feedback($id){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare("UPDATE feedback set status=0 WHERE sno=?");

    $query->bind_param('s',$id);

    if($query->execute()){
        $res['status']=1;
    }else{
        $err = "Not Executed";
    }

    return $res;
}

public function action_feedback1($id){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare("UPDATE feedback set status=1 WHERE sno=?");

    $query->bind_param('s',$id);

    if($query->execute()){
        $res['status']=1;
    }else{
        $err = "Not Executed";
    }

    return $res;
}

public function getStudentsByFeedback($DeptId,$ClassId,$BatchId,$DivisionId){
    $res = array();

    $res['status']=0;

    $con = new mysqli($this->hostname(),$this->username(),$this->password(),$this->DB());

    $query = $con->prepare("SELECT RegistrationNumber,FirstName,LastName,EmailId FROM students WHERE DeptId=? AND ClassId=? AND BatchId=? AND DivisionId=? AND status=1");

    $query->bind_param('ssss',$DeptId,$ClassId,$BatchId,$DivisionId);

    if($query->execute()){

        $query->bind_result($RegistrationNumber,$FirstName,$LastName,$EmailId);
        $i=0;
        while($query->fetch()){
            $res['RegistrationNumber'][$i]=$RegistrationNumber;
            $res['FirstName'][$i]=$FirstName;
            $res['LastName'][$i]=$LastName;
            $res['EmailId'][$i]=$EmailId;
            $i++;
        }
        $res['count']=$i;

        $res['status']=1;
    }else{
        $err = "Not Executed";
    }

    return $res;
}




}







?>
