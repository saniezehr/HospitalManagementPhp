<?php
include('../../dbcon.php');
session_start();
//register

$reguserName =$reguserEmail =$reguserPass = $reguserConfirmPass =$reguserPhone= $reguserGender="";
$reguserNameErr =$reguserEmailErr =$reguserPassErr = $reguserConfirmPassErr =$reguserPhoneErr= $reguserGenderErr="";

if(isset($_POST['register'])){

    $reguserName = $_POST['regUserName'];
    $reguserEmail = $_POST['regUserEmail'];
    $reguserPass = $_POST['regUserPass'];
    $reguserConfirmPass =$_POST['regUserConfirmPass'];
    $reguserPhone = $_POST['regUserNumber'];
    $reguserGender = $_POST['regUserGender'];


    //errors for input is empty
    if(empty($reguserName)){
        $reguserNameErr="Name is required";

    }

    if(empty($reguserEmail)){
        $reguserEmailErr="Email is required";
        
    }


    //email is already exist

    else{

        $query = $pdo -> prepare("select * from patient where email  = :uemail");
        $query -> bindParam("uemail",$reguserEmail);
        $query -> execute();
        
        $user = $query -> fetch(PDO :: FETCH_ASSOC);

        if($user){

        $reguserEmailErr ="email is already exist";

        }

    }

    
    if(empty($reguserPass)){
        $reguserPassErr="Password is required";
        
    }

    if(empty($reguserConfirmPass)){
        $reguserConfirmPassErr="Confirm Pass is required";
        
    }

    if(empty($reguserPhone)){
        $reguserPhoneErr="Phone Number is required";
        
    }


    if(empty($reguserGender)){
        $reguserGenderErr="Gender is required";

    }
    
    // confirm pass validation
    else{

        if($reguserPass != $reguserConfirmPass){
         
            $reguserConfirmPassErr = "Password not matched";

        }
    }

    if(empty($reguserNameErr) && empty($reguserEmailErr) && empty($reguserPassErr) && empty($reguserConfirmPassErr) && empty($reguserPhoneErr) && empty($reguserGenderErr)){

$query = $pdo -> prepare("insert into patient(name,email,password,phoneNumber ,gender) values (:rname,:remail,:rpass,:rnumber,:rgender)");

$query -> bindParam("rname" , $reguserName);
$query -> bindParam("remail" , $reguserEmail);
$query -> bindParam("rpass" , $reguserPass);
$query -> bindParam("rnumber" , $reguserPhone);
$query -> bindParam("rgender" , $reguserGender);

$query -> execute();

echo"<script>alert('$reguserName your registration is completed ');location.assign('login.php')</script>";

    }
}


//login

$loginuserEmail =$loginuserPass ="";
$loginuserEmailErr =$loginuserPassErr ="";


if(isset($_POST['login'])){

    $loginuserEmail = $_POST['loginEmail'];
    $loginuserPass = $_POST['loginPass'];


    if(empty($loginuserEmail)){

$loginuserEmailErr = "Email is required" ;

    }

    if(empty($loginuserPass)){

        $loginuserPassErr = "Password is required" ;
        
            }

            if(empty($loginuserEmailErr) && empty($loginuserPassErr)){

$query = $pdo -> prepare("select * from patient where email = :logemail");
$query -> bindParam("logemail",$loginuserEmail);
$query -> execute();
 
$login = $query -> fetch(PDO :: FETCH_ASSOC);

if($login){

    if($loginuserPass == $login['password']){

    if($login['role_id'] == 3){

        $_SESSION['patientId'] = $login['id'];
        $_SESSION['patientName'] = $login['name'];
        $_SESSION['patientEmail'] = $login['email'];

        echo"<script>alert('$_SESSION[patientName] login succesfully');location.assign('index.php')</script>";


     }

echo "<script>location.assign('login.php?success = login ')</script>";
     

    }

    else {
        echo "<script>location.assign('login.php?error = invalid ')</script>";
    }


}

else{
    echo "<script>location.assign('login.php?error = notfound ')</script>";

}

            }

}

// appointment form
$pName = $pAge = $pDis = $pTime = $pDate = $pHospital = $pVaccine = "";
$pNameErr = $pAgeErr = $pDisErr = $pTimeErr = $pDateErr = $pHospitalErr = $pVaccineErr = "";

if(isset($_POST['pBook'])){
    $pId = $_SESSION['patientId'];
    $pName = $_POST['p_Name'];
    $pAge = $_POST['p_Age'];
    $pDis = $_POST['p_Dis'];
    $pTime = $_POST['p_Time'];
    $pDate = $_POST['p_Date'];
    $pHospital = $_POST['hId'];
    $pVaccine = $_POST['vId'];

    if(empty($pName)){
        $pNameErr = "Name is required";
    }
    if(empty($pAge)){
        $pAgeErr = "Age is required";
    }
    if(empty($pDis)){
        $pDisErr = "Disease is required";
    }
    if(empty($pTime)){
        $pTimeErr = "Time is required";
    }
    if(empty($pDate)){
        $pDateErr = "Date is required";
    }
    if(empty($pHospital)){
        $pHospitalErr = "Hospital is required";
    }
    if(empty($pVaccine)){
        $pVaccineErr = "Vaccine is required";
    }

    if(empty($pNameErr) && empty($pAgeErr) && empty($pDateErr) && empty($pDisErr) && empty($pTimeErr) && empty($pHospitalErr) && empty($pVaccineErr)){
        $query = $pdo->prepare("insert into appointment(p_name, p_age, p_dis, time, date, v_id, h_id , p_id) values (:p_name, :p_age, :p_dis, :time, :date, :v_id, :h_id, :p_id)");
        $query->bindParam('p_name',$pName);
        $query->bindParam('p_age',$pAge);
        $query->bindParam('p_dis',$pDis);
        $query->bindParam('time',$pTime);
        $query->bindParam('date',$pDate);
        $query->bindParam('v_id',$pVaccine);
        $query->bindParam('h_id',$pHospital);
        $query->bindParam('p_id',$pId);
        $query->execute();
        echo "<script>alert('Appointment booked successfully');location.assign('index.php')</script>";
        
    }
}

?>