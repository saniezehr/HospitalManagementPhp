<?php
include('query.php');
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title></title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">

		<!-- LINEARICONS -->
		<link rel="stylesheet" href="../../fonts/linearicons/style.css">
		
		<!-- STYLE CSS -->
		<link rel="stylesheet" href="../../css/style.css">
        

    <!-- Icons: https://getbootstrap.com/docs/5.0/extend/icons/ -->
    <!-- https://cdnjs.com/libraries/font-awesome -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"
    />
	</head>
<style>
    *{
        cursor: cell;
    }
    .image-1{
        bottom: 200px;
    }
</style>
	<body>
		<div class="wrapper">
			<div class="inner">
				<img src="../../img/registration/femaledoctor-removebg-preview.png" alt="" class="image-1">
				
				<form action="" method="post" >
					<h3>New Account?</h3>
					<div class="form-holder">
						<span><i class="fa fa-user" aria-hidden="true"></i></span>
						<input type="text" name="regUserName" class="form-control" placeholder="Username" >
					</div>

					<small style="color:red;">
						<?php
						echo $reguserNameErr;
						?>
					</small>
					
					<div class="form-holder">
						<span><i class="fa fa-envelope" aria-hidden="true"></i></span>
						<input type="text" name="regUserEmail" class="form-control" placeholder="Mail">
					</div>

					<small style="color:red;">
						<?php
						echo $reguserEmailErr;
						?>
					</small>

					<div class="form-holder">
						<span><i class="fas fa-user-lock    "></i></span>
						<input type="password" name="regUserPass" class="form-control" placeholder="Password">
					</div>

					<small style="color:red;">
						<?php
						echo $reguserPassErr;
						?>
					</small>
					<div class="form-holder">
						<span><i class="fa fa-lock" aria-hidden="true"></i></span>
						<input type="password" name="regUserConfirmPass" class="form-control" placeholder="Confirm Password">
					</div>

					<small style="color:red;">
						<?php
						echo $reguserConfirmPassErr;
						?>
					</small>


                    <div class="form-holder">
						<span class="fa fa-phone"></span>
                         <!-- <i class="fa fa-phone" aria-hidden="true"></i> -->
						<input type="text" name="regUserNumber" class="form-control" placeholder="Phone_Number" >
					</div>

					<small style="color:red;">
						<?php
						echo $reguserPhoneErr;
						?>
					</small>
					
                    


                    <div class="form-holder" style="margin-top: 30px;">
                        <i class="fa fa-female" aria-hidden="true" style="color:black;"  ></i>  <i class="fa fa-male" aria-hidden="true"style="color: black;"></i>        
                        <!-- <input type="text" name="regUserGender" class="form-control" placeholder="Gender"> -->
                        <select name="regUserGender" id="" style="width: 290px;">
    <option value="">Select Your Gender</option>
    <option value="Female">Female</option>
    <option value="Male">Male</option>
</select>
					</div>

					<small style="color:red; margin-top:300px;">
						<?php
						echo $reguserGenderErr;
						?>
					</small>
					<button name="register">
						<span>Register</span>
					</button>
					<p>already have an account ? <a href="login.php">click here</a></p>
				</form>
				<!-- <img src="img/registration/medicine-removebg-preview.png" alt="" class="image"> -->
				<!-- <img src="img/registration/injection-removebg-preview.png" alt="" class="image"> -->

			</div>
			
		</div>
		
		<script src="js/jquery-3.3.1.min.js"></script>
		<script src="js/main.js"></script>
	</body><!-- This templates was made by Colorlib (https://colorlib.com) -->
</html>
