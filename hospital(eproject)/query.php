
<?php
include("dbcon.php");
session_start();
//register

$reguserName =$reguserEmail =$reguserPass = $reguserConfirmPass ="";
$reguserNameErr =$reguserEmailErr =$reguserPassErr = $reguserConfirmPassErr ="";

if(isset($_POST['register'])){

    $reguserName = $_POST['regUserName'];
    $reguserEmail = $_POST['regUserEmail'];
    $reguserPass = $_POST['regUserPass'];
    $reguserConfirmPass =$_POST['regUserConfirmPass'];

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

    // confirm pass validation
    else{

        if($reguserPass != $reguserConfirmPass){
         
            $reguserConfirmPassErr = "Password not matched";

        }
    }

    if(empty($reguserNameErr) && empty($reguserEmailErr) && empty($reguserPassErr) && empty($reguserConfirmPassErr)){

$query = $pdo -> prepare("insert into user(name,email,password) values (:rname,:remail,:rpass)");

$query -> bindParam("rname" , $reguserName);
$query -> bindParam("remail" , $reguserEmail);
$query -> bindParam("rpass" , $reguserPass);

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

$query = $pdo -> prepare("select * from user where email = :logemail");
$query -> bindParam("logemail",$loginuserEmail);
$query -> execute();
 
$login = $query -> fetch(PDO :: FETCH_ASSOC);

if($login){

    if($loginuserPass == $login['password']){

     if($login['role_id'] == 1){
        $_SESSION['adminId'] = $login['id'];
        $_SESSION['adminEmail'] = $login['email'];
        $_SESSION['adminName'] = $login['name'];

        echo"<script>alert('admin login successfuly');location.assign('admin/html/index.php')</script>";

     }

     elseif($login['role_id'] == 2){

        $_SESSION['hospitalId'] = $login['id'];
        $_SESSION['hospitalName'] = $login['name'];
        $_SESSION['hospitalEmail'] = $login['email'];

                echo "<script> alert('hospital login succesfully');location.assign('hospital/html/index.php')</script>";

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
           
?>