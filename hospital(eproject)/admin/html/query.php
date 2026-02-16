<?php
include('../../dbcon.php');
session_start();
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

$query = $pdo -> prepare("select * from admin where email = :logemail");
$query -> bindParam("logemail",$loginuserEmail);
$query -> execute();
 
$login = $query -> fetch(PDO :: FETCH_ASSOC);
if($login){

    if($loginuserPass == $login['password']){

     if($login['role_id'] == 1){
        $_SESSION['adminId'] = $login['id'];
        $_SESSION['adminEmail'] = $login['email'];
        $_SESSION['adminName'] = $login['name'];

        echo"<script>alert('admin login succesfully');location.assign('index.php')</script>";

     }



echo "<script>location.assign('index.php?success = login ')</script>";
     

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


//edit patient
$pId =$pName= $pEmail =$pPass = $pPhone =$pAge =$pCity = $pAddress = $pDisease = $pGender ="";
$pIdErr =$pNameErr= $pEmailErr =$pPassErr = $pPhoneErr =$pAgeErr =$pCityErr = $pAddressErr = $pDiseaseErr = $pGenderErr ="";

if(isset($_POST['updatepat'])){
    $pId = $_POST['id'];
    $pName = $_POST['name'];
    $pEmail = $_POST['email'];
    $pPass = $_POST['pass'];
    $pPhone = $_POST['phone'];
    $pGender = $_POST['gender'];

    if(empty($pName)){
        $pNameErr="name is required";
    }

    if(empty($pEmail)){
        $pEmailErr="email is required";
    }

    if(empty($pPass)){
        $pPassErr="pass is required";
    }

    if(empty($pPhone)){
        $pPhoneErr="phone is required";
    }


    if(empty($pGender)){
        $pGenderErr="gender is required";
    }

    if(empty($pNameErr) && empty($pEmailErr) &&empty($pPassErr) &&empty($pPhoneErr)&&empty($pGenderErr)){
    $query= $pdo -> prepare("update patient set name =:pname , email = :pemail, password=:ppass ,phoneNumber = :pphone , gender=:pgender where id =:pid");

    $query -> bindParam("pname",$pName);
    $query -> bindParam("pemail",$pEmail);
    $query -> bindParam("ppass",$pPass);
    $query -> bindParam("pphone",$pPhone);
    $query -> bindParam("pgender",$pGender);
    $query->bindParam("pid", $pId);

    $query -> execute();
    echo "<script>alert('updated');location.assign('patients.php')</script>";    




    }}

    //delete

    if(isset($_GET['pid'])){
        
        $p_Id = $_GET ['pid'];
        $query = $pdo -> prepare ("delete from patient where id = :pid");
        $query -> bindParam("pid",$p_Id);
        $query -> execute();
    echo "<script>alert('Patient $p_Id is deleted');location.assign('patients.php')</script>";
    }



    //edit hospital
    $hId =$hName= $hEmail =$hPass = $hPhone =$hCity = $hAddress="";
$hIdErr =$hNameErr= $hEmailErr =$hPassErr = $hPhoneErr =$hCityErr = $hAddressErr ="";

if(isset($_POST['updatehos'])){
    $hId = $_POST['id'];
    $hName = $_POST['name'];
    $hEmail = $_POST['email'];
    $hPass = $_POST['pass'];
    $hPhone = $_POST['phone'];
    $hCity= $_POST['city'];
    $hAddress = $_POST['address'];

    if(empty($hName)){
        $hNameErr="name is required";
    }

    if(empty($hEmail)){
        $hEmailErr="email is required";
    }

    if(empty($hPass)){
        $hPassErr="pass is required";
    }

    if(empty($hPhone)){
        $hPhoneErr="phone is required";
    }

   
    if(empty($hCity)){
        $hCityErr="city is required";
    }


    if(empty($hAddress)){
        $hAddressErr="address is required";
    }


    if(empty($hNameErr) && empty($hEmailErr) &&empty($hPassErr)&&empty($hPhoneErr) &&empty($hCityErr) &&empty($hAddressErr)){
    $query= $pdo -> prepare("update hospital set name =:hname , email = :hemail, password=:hpass ,phonenumber = :hphone  ,city =:hcity , address=:haddress where id =:hid");

    $query -> bindParam("hname",$hName);
    $query -> bindParam("hemail",$hEmail);
    $query -> bindParam("hpass",$hPass);
    $query -> bindParam("hphone",$hPhone);
    $query -> bindParam("hcity",$hCity);
    $query -> bindParam("haddress",$hAddress);
    $query->bindParam("hid", $hId);

    $query -> execute();
    echo "<script>alert('updated');location.assign('hospital.php')</script>";    




    }}

    //delete

    if(isset($_GET['pid'])){
        
        $p_Id = $_GET ['pid'];
        $query = $pdo -> prepare ("delete from patient where id = :pid");
        $query -> bindParam("pid",$p_Id);
        $query -> execute();
    echo "<script>alert('Patient $p_Id is deleted');location.assign('patients.php')</script>";
    }


      //edit vaccine
      $vId =$vName= $vQty ="";
      $vIdErr =$vNameErr= $vQtyErr="";
      
      if(isset($_POST['updatevac'])){
          $vId = $_POST['id'];
          $vName = $_POST['name'];
          $vQty = $_POST['qty'];
      
          if(empty($vName)){
              $vNameErr="Vaccine Name is required";
          }
      
          if(empty($vQty)){
              $vQtyErr="Vaccine Quantity is required";
          }
      
         
      
      
          if(empty($vNameErr) && empty($vQtyErr)){
          $query= $pdo -> prepare("update vaccine set name =:vname, qty = :vqty where id =:vid");
      
          $query -> bindParam("vname",$vName);
          $query -> bindParam("vqty",$vQty);
          $query->bindParam("vid", $vId);
      
          $query -> execute();
          echo "<script>alert('updated');location.assign('vaccine.php')</script>";    
      
      
      
      
          }}
      
          //delete
      
          if(isset($_GET['pid'])){
              
              $p_Id = $_GET ['pid'];
              $query = $pdo -> prepare ("delete from patient where id = :pid");
              $query -> bindParam("pid",$p_Id);
              $query -> execute();
          echo "<script>alert('Patient $p_Id is deleted');location.assign('patients.php')</script>";
          }



          

          //approve appointment
          if(isset($_POST['adminapproved'])){
                $pId = $_POST['pId'];
                $status = 'Admin_approved';
                $query = $pdo->prepare("update appointment set status = :status where p_id = :pId");
                $query->bindParam('pId',$pId);
                $query->bindParam('status',$status);
                $query->execute();
                echo "<script>alert('status updated')</script>";


          }
          
          //rejectted
          if(isset($_POST['adminrejectapp'])){

$pId =$_POST['pId'];
$statusrej ='Admin_Rejected';
$query = $pdo -> prepare("update appointment set status = :status where p_id =:pId");
$query -> bindParam("pId",$pId);
$query-> bindParam("status",$statusrej);
$query -> execute();
echo "<script>alert('rejected')</script>";

          }

           
?>