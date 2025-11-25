<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en" >
<head>
	<meta charset="UTF-8">
	<title>WASH AND SHINE-Login/Register Page</title>
	<link rel="stylesheet" href="assets/css/style.css">

<div id="background-wrap">
    	<div class="bubble x1"></div>
    	<div class="bubble x2"></div>
    	<div class="bubble x3"></div>
		<div class="bubble x4"></div>
		<div class="bubble x5"></div>
    	<div class="bubble x6"></div>
    	<div class="bubble x7"></div>
    	<div class="bubble x8"></div>
    	<div class="bubble x9"></div>
    	<div class="bubble x10"></div>
</div>

<div class="container" id="container">
	<div class="form-container sign-up-container">
		<form  method="POST" action="#" enctype="multipart/form-data" >
			<h1>Create Account</h1>
			<input class="inp" type="file" name="filename" placeholder="Photo" required>
			<input type="text" name="name"  pattern="[A-Za-z\s]+" title="Lower case and upper case letters are permitted.Numbers are not allowed." placeholder="Name" required>
			<input type="email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="xyz@something.com"   name="email_id" placeholder="Email" required>
			
		<select name="question"  id="select" required>
			<option>security Question</option>
			<option value="What is your best friend name?">1.What is your best friend name?</option>
			<option value="What is the name of your favorite pet?">2.What is the name of your favorite pet?</option>
			<option value="What high school did you attend?">3.What high school did you attend?</option>
			<option value="What is the name of your first school?">4.What is the name of your first school?</option>
			<option value="What was your favorite food as a child?">5.What was your favorite food as a child?</option>
		</select>
		
			<input type="text" name="answer" placeholder="Answer" required>
			<input type="password" name="password" pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{1,63}$" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" placeholder="Password" id="password"  required>
			<input type="password" name="confirmpassword" placeholder="Confirm Password" id="confirm_password" required>
			<button name="SignUp">Sign Up</button>
			
		</form>
		
								<script>
									var password = document.getElementById("password")
									, confirm_password = document.getElementById("confirm_password");

									function validatePassword(){
									if(password.value != confirm_password.value) {
									confirm_password.setCustomValidity("Passwords Don't Match");
									} else {
									confirm_password.setCustomValidity('');
									}
									}
									password.onchange = validatePassword;
									confirm_password.onkeyup = validatePassword;
								</script>

									<?php
										if(isset($_POST['SignUp']))
										{
											error_reporting(1);
											include("config.php");
											$email_id=$_POST['email_id'];
											$sql = "select * from user where email_id='$email_id'";
											$result = mysqli_query($con,$sql);
											$count=mysqlI_num_rows($result);
											if($count>0)
											{
												echo "<script>
												alert('There is an existing account associated with this email.');
												</script>";
												echo "<script> location.href='loginregister.php'; </script>";
											}
											else
											{	
												$name=$_POST['name'];
												$email_id=$_POST['email_id'];
												$question=$_POST['question'];
												$answer=$_POST['answer'];
												$password=$_POST['password'];
												$confirmpassword=$_POST['confirmpassword'];
												$fname = $_FILES["filename"]["name"];
												echo $fname;
												$filename = $name.$fname;
												$tempname = $_FILES["filename"]["tmp_name"];   
												$folder = "assets/upload/".$filename;
												$query = "insert into user(name,email_id,question,answer,password,confirmpassword,filename) values('".$name."','".$email_id."','".$question."','".$answer."','".$password."','".$confirmpassword."','".$filename."')";
										
												mysqli_query($con,$query) or die(mysqli_error($con));		
												echo "<script>
												alert('Registeration Completed, Please Login.');
												</script>";
												//echo "<script> location.href='index.php'; </script>";
												// Execute query
												mysqli_query($con, $sql);
												// Now let's move the uploaded image into the folder: image
												if (move_uploaded_file($tempname, $folder))  {
													echo "<script>
													alert('Upload Successful');
													</script>";
													}else{
													echo "<script>
													alert('Upload Failed');
													</script>";
													}
													//echo "<script> location.href='loginregister.php'; </script>";
																			
											}
										}
									?>
	</div>
	<div class="form-container sign-in-container">
	
		<form  method="POST">
			<img src="assets/images/logo.png"  width="50" height="50">
			<h1>Sign in</h1>
			<input type="email" name=email_id pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{1,63}$" title="xyz@something.com"  placeholder="Email" required>
			<input type="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" name=password placeholder="Password" required>
			<a href="forgotpass.php">Forgot your password?</a>
			<button name="SignIn">Sign In</button>
		</form>
											<?php
												if(isset($_POST['SignIn']))
												{
													error_reporting(1);
													include("config.php");
													$email_id=$_POST['email_id'];
													$password=$_POST['password'];
													$sql = "select * from user where email_id='$email_id' and password='$password'";
													$result = mysqli_query($con,$sql);
													$count=mysqlI_num_rows($result);
													if($count>0)
													{
														session_start();
														$_SESSION['user']=$email_id;
														$cid=$_SESSION['user'];
														echo "<script>
														alert('Login Successful $cid');
														</script>";
													echo "<script> location.href='home.php'; </script>";
													}
													else
													{
													echo "<script>
													alert('Invalid Email or Password');
													</script>";
													}
												}
											?>  

	</div>
	<div class="overlay-container">
		<div class="overlay">
			<div class="overlay-panel overlay-left">
				<h1>Welcome Back!</h1>
				<p>To keep connected with us please login with your personal info</p>
				<button class="ghost" id="signIn">Sign In</button><br>
				<button onclick="goBack()" class="ghost" id="back">Back</button>
			</div>
			
			<div class="overlay-panel overlay-right">
				<h1>Hello, Friend!</h1>
				<p>Enter your personal details and start journey with us</p>
				<button class="ghost" id="signUp">Sign Up</button><br>
				<button onclick="goBack()" class="ghost" id="back">Back</button>
			</div>
		</div>
	</div>
</div>

										<script src="assets/js/script.js"></script>
										<script>
										function goBack() {
										  window.history.back();
										}
										</script>
</body>
</html>
