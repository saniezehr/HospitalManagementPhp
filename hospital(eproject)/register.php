<?php
include('query.php');
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>RegistrationForm_v10 by Colorlib</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">

		<!-- LINEARICONS -->
		<link rel="stylesheet" href="fonts/linearicons/style.css">
		
		<!-- STYLE CSS -->
		<link rel="stylesheet" href="css/style.css">
	</head>

	<body>

		<div class="wrapper">
			<div class="inner">
				<img src="img/registration/femaledoctor-removebg-preview.png" alt="" class="image-1">
				<form action="" method="post" >
					<h3>New Account?</h3>
					<div class="form-holder">
						<span class="lnr lnr-user"></span>
						<input type="text" name="regUserName" class="form-control" placeholder="Username" >
					</div>

					<small style="color:red;">
						<?php
						echo $reguserNameErr;
						?>
					</small>
					
					<div class="form-holder">
						<span class="lnr lnr-envelope"></span>
						<input type="text" name="regUserEmail" class="form-control" placeholder="Mail">
					</div>

					<small style="color:red;">
						<?php
						echo $reguserEmailErr;
						?>
					</small>

					<div class="form-holder">
						<span class="lnr lnr-lock"></span>
						<input type="password" name="regUserPass" class="form-control" placeholder="Password">
					</div>

					<small style="color:red;">
						<?php
						echo $reguserPassErr;
						?>
					</small>
					<div class="form-holder">
						<span class="lnr lnr-lock"></span>
						<input type="password" name="regUserConfirmPass" class="form-control" placeholder="Confirm Password">
					</div>

					<small style="color:red;">
						<?php
						echo $reguserConfirmPassErr;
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