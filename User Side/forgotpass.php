
<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>WASH AND SHINE-ForgotPassword Page</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
  <link rel="stylesheet" href="assets/css/forgotpass.css">
</head>

<body>
<div class="container">
  <div class="form-container">
    <div class="left-container">
      <div class="left-inner-container">
            <h1 style="color:white">For Updating your Password.</h1>
			<br>
			<button onclick="goBack()" class="ghost" id="signIn">BACK</button><br>
		</div>
	</div>
    <div class="right-container">
      <div class="right-inner-container" >
			
			
					
	  
		<form action="#" method="POST">
			<input type="email" name="email_id" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" title="xyz@something.com"  placeholder="EMAIL"  required>
		
				<select name="question"  id="select">
					<option >Security Question</option>
					<option value="What is your best friend name?">1.What is your best friend name?</option>
					<option value="What is the name of your favorite pet?">2.What is the name of your favorite pet?</option>
					<option value="What high school did you attend?">3.What high school did you attend?</option>
					<option value="What is the name of your first school?">4.What is the name of your first school?</option>
					<option value="What was your favorite food as a child?">5.What was your favorite food as a child?</option>
				</select>
		
			<input type="text" name="answer" placeholder="ANSWER" required>
			
			<input type="password" id="npassword" name="npassword" placeholder="NEW PASSWORD" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" placeholder="Password" required><br> 
<input type="password" id="ccpassword" name="ccpassword" placeholder="CONFIRM PASSWORD" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" placeholder="Password" required><br><br> 			
			<button type="submit" name="password">UPDATE</button>
		</form>
								
								<script>
									var npassword = document.getElementById("npassword")
									, ccpassword = document.getElementById("ccpassword");

									function validatePassword(){
									if(npassword.value != ccpassword.value) {
									ccpassword.setCustomValidity("Passwords Don't Match.");
									} else {
									ccpassword.setCustomValidity('');
									}
									}
									npassword.onchange = validatePassword;
									ccpassword.onkeyup = validatePassword;
								</script>
		
											<?php
												if(isset($_POST['password']))
												{
													
												//error_reporting(1);
												include 'config.php'; 	
													{
														$email_id=$_POST['email_id'];
														$question=$_POST['question'];
														$answer=$_POST['answer'];
														$password=$_POST['password'];
														$npassword=$_POST['npassword'];
														$ccpassword=$_POST['ccpassword'];
														$sql1 = "update user set password = '".$npassword."',confirmpassword = '".$ccpassword."' where question = '".$question."' and answer = '".$answer."' and email_id='".$email_id."'";
														$result1=mysqli_query($con,$sql1);
														$num1=mysqli_affected_rows($con);
														if($num1 > 0)
															{
														echo "<script>
																alert('password changed sucessfully');
															</script>";
															echo "<script> location.href='loginregister.php'; </script>";
															}
															else
															{
																echo "<script>
																alert('Unable to reset your Password.Security Question Answer Doesnot Match.');
															
															</script>";
															}
													}
												}

											
											?>
		
		
												
												
												
					
      </div>
    </div>
  </div>
</div>

<script>
function goBack() {
  window.history.back();
}
</script>
  
</body>
</html>
