<?php
include('../../dbcon.php');
session_start();

//register

$reguserName =$reguserEmail =$reguserPass = $reguserConfirmPass =$reguserPhone= $reguserCity= $reguserAddress="";
$reguserNameErr =$reguserEmailErr =$reguserPassErr = $reguserConfirmPassErr = $reguserPhoneErr=$reguserCityErr =$reguserAddressErr="";

if(isset($_POST['register'])){

    $reguserName = $_POST['regUserName'];
    $reguserEmail = $_POST['regUserEmail'];
    $reguserPass = $_POST['regUserPass'];
    $reguserConfirmPass =$_POST['regUserConfirmPass'];
    $reguserPhone = $_POST['regUserNumber'];
    $reguserCity = $_POST['regUserCity'];
    $reguserAddress = $_POST['regUserAddress'];

    //errors for input is empty
    if(empty($reguserName)){
        $reguserNameErr="Name is required";

    }

    if(empty($reguserEmail)){
        $reguserEmailErr="Email is required";
        
    }


    //email is already exist

    else{

        $query = $pdo -> prepare("select * from user where email  = :uemail");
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

    if(empty($reguserAddress)){
        $reguserAddressErr="Address Pass is required";
        
    }

    if(empty($reguserCity)){
        $reguserCityErr="City Pass is required";
        
    }

    // confirm pass validation
    else{

        if($reguserPass != $reguserConfirmPass){
         
            $reguserConfirmPassErr = "Password not matched";

        }
    }

    if(empty($reguserNameErr) && empty($reguserEmailErr) && empty($reguserPassErr) && empty($reguserConfirmPassErr) && empty($reguserPhoneErr) && empty($reguserAddressErr) && empty($reguserCityErr)){

$query = $pdo -> prepare("insert into hospital(name,email,password,phonenumber,address,city) values (:rname,:remail,:rpass,:rnumber,:raddress,:rcity)");

$query -> bindParam("rname" , $reguserName);
$query -> bindParam("remail" , $reguserEmail);
$query -> bindParam("rpass" , $reguserPass);
$query -> bindParam("rnumber" , $reguserPhone);
$query -> bindParam("raddress" , $reguserAddress);
$query -> bindParam("rcity" , $reguserCity);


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

$query = $pdo -> prepare("select * from hospital where email = :logemail");
$query -> bindParam("logemail",$loginuserEmail);
$query -> execute();
 
$login = $query -> fetch(PDO :: FETCH_ASSOC);

if($login){

    if($loginuserPass == $login['password']){

    if($login['roleid'] == 2){

        $_SESSION['hospitalId'] = $login['id'];
        $_SESSION['hospitalName'] = $login['name'];
        $_SESSION['hospitalEmail'] = $login['email'];

        echo"<script>alert('$_SESSION[hospitalName] login succesfully');location.assign('index.php')</script>";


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


//approved 

if(isset($_POST['hospApproveapp'])){

    $pId = $_POST['pId'];
    $status ="Both_Approved";
    $query = $pdo -> prepare("update appointment set status = :approved where p_id =:pid");
    $query -> bindParam("pid",$pId);
    $query -> bindParam("approved",$status);
    $query -> execute();
    echo "<script>alert('approved !!!!')</script>";

}
 //rejectted
 if(isset($_POST['Hosprejectapp'])){

    $pId =$_POST['pId'];
    $statusrej ='Hospital_Rejected';
    $query = $pdo -> prepare("update appointment set status = :status where p_id =:pId");
    $query -> bindParam("pId",$pId);
    $query-> bindParam("status",$statusrej);
    $query -> execute();
    echo "<script>alert('rejected')</script>";
    
              }

              
            
           