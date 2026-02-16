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

		<!-- bootstrap css-->

		<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> -->
	</head>

	<body>

		<div class="wrapper">
			<div class="inner">
				<img src="img/registration/femaledoctor-removebg-preview.png" alt="" class="image-1">
				<form action="" method="post">
					<h3>LOGIN YOUR ACCOUNT</h3>
					
					<div class="form-holder">
						<span class="lnr lnr-envelope"></span>
						<input type="email" name="loginEmail" class="form-control" placeholder="Email">
					</div>

					<small style="color:red;">
						<?php
						echo $loginuserEmailErr;
						?>
					</small>

					<div class="form-holder">
						<span class="lnr lnr-lock"></span>
						<input type="password" name="loginPass" class="form-control" placeholder="Password">
					</div>

					<small style="color:red;">
						<?php
						echo $loginuserPassErr;
						?>
					</small>

					

					<button name="login">
						<span>LOGIN</span>
					</button>

					<p>Create A New Account <a href="register.php">click here</a></p>
				</form>
				<!-- <img src="img/registration/medicine-removebg-preview.png" alt="" class="image-2">
				<img src="img/registration/injection-removebg-preview.png" alt="" class="image-3"> -->

			</div>
			
		</div>
		
		<script src="js/jquery-3.3.1.min.js"></script>
		<script src="js/main.js"></script>
		<!-- bootstrap js -->
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
	</body>
</html>