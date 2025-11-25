<?php
	session_start();
	if(isset($_SESSION['user']))
	{
	include 'config.php'; 
																	
	   $sql3= "select password from user where email_id='".$_SESSION['user']."'";
		$result3 = mysqli_query($con,$sql3);
		$count3=mysqlI_num_rows($result3);
		if($count3>0)
		{
		
				while($row3=mysqli_fetch_array($result3))
				{
					$password=$row3['password'];
				}
				$_SESSION['password']=$password;
		}
	
?>
<!DOCTYPE html>
<html lang="en">

  <head>
  <script type="text/javascript" src="jquery-1.11.1.js"></script>
	<script type="text/javascript" src="https://code.jquery.com/jquery-1.7.2.min.js"></script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

    <title>WASH AND SHINE-MyAccount Page</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<!--

TemplateMo 546 Sixteen Clothing

https://templatemo.com/tm-546-sixteen-clothing

-->

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-sixteen.css">
    <link rel="stylesheet" href="assets/css/owl.css">
  <link rel="stylesheet" href="assets/css/up.css">



  <style>
  * {
  box-sizing: border-box;
}

/* Create two equal columns that floats next to each other */
.column {
	margin-top: 25px;
  float: left;
  width: 50%;
  padding: 10px;
  height: 600px; /* Should be removed. Only for demonstration */
}
h5{
margin-top: 120px;
}
/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}
 input[type=text],input[type=number],input[type=email], input[type=password] {
	border: none;
 	border: 1px solid  #3c8ce7;
	padding:10px 10px;
	margin: 10px 10px;
	width: 70%;
	outline: none;

}

input, textarea {
  background-color: #eee;
  border: none;
  border: 1px solid  #3c8ce7;
  padding: 10px 10px;
  margin: 8px 0;
  width: 70%;
  font-size: 0.8rem;
font-family: Comic Sans MS;
}
input:focus, textarea:focus {
  outline: 1px solid #3c8ce7;
}

input[type=date]{
	
 	border: 1px solid  #3c8ce7;
	padding: 5px 10px;
	margin: 10px 10px;
	width: 30%;
	outline: none;

}
input[type=time]
{
	
 	border: 1px solid  #3c8ce7;
	padding: 10px 10px;
	margin: 10px 10px;
	width: 30%;
	outline: none;

}
.vertical {
            border-left: 1px solid #3c8ce7;
            height: 900px;
            position:absolute;
            left: 50%;
        }
		h5
		{
			color:#3c8ce7;
		}
		
button {

	border-radius: 20px;
	border: 1px solid  #3c8ce7;
	background-color: #3c8ce7;
	color: #FFFFFF;
	font-size: 12px;
	font-weight: bold;
	padding: 12px 45px;
	letter-spacing: 1px;
	text-transform: uppercase;
	transition: transform 80ms ease-in;
	
}

button:active {
	transform: scale(0.95);
}

button:focus {
	outline: none;
color:black;
}

button.ghost {
	background-color: transparent;
	border-color: #FFFFFF;
}
  </style>
  </head>

  <body>

    <!-- ***** Preloader Start ***** -->
    <div id="preloader">
        <div class="jumper">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>  
    <!-- ***** Preloader End ***** -->

    <!-- Header -->
    <header class="">
      <nav class="navbar navbar-expand-lg">
        <div class="container">
		<img src="assets/images/logo.png"  width="50" height="50">
          <a class="navbar-brand" href="index.html"><h2>&nbspWASH<em> AND </em>SHINE</h2></a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ml-auto">
              <li class="nav-item">
                <a class="nav-link" href="home.php">Home
                  <span class="sr-only">(current)</span>
                </a>
              </li> 
         
			  <li class="nav-item ">
                <a class="nav-link" href="booking.php">Schedule Booking</a>
				
              </li>
			  <li class="nav-item">
                <a class="nav-link" href="viewbooking.php">View Booking</a>
              </li>
             
              <li class="nav-item">
                <a class="nav-link" href="feedback.php">Feedback</a>
              </li>
			   <li class="nav-item active">
                <a class="nav-link" href="myaccount.php">My account</a>
              </li>
			  <li class="nav-item">
                <a class="nav-link" href="logout.php">Logout</a>
				
				
				
				
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <!-- Page Content -->
    	
      <div class="container">
        <div class="row">
		
          <div class="col-md-12">
		    <div class="text-content">
		<center><h5>ADD YOUR PERSONAL DETAILS</h5></center>
			
        <div class="row">
	
  <div class="column" style="outline:solid;color:#3c8cef">
  
  <form  method="POST">
  
										<?php
								
							//error_reporting(1);
							include 'config.php'; 
							$sql1="SELECT address.id, address.phone, address.address1, address.address2, address.pin, address.landmark, user.filename,  address.email_id from user INNER JOIN address ON address.email_id=user.email_id WHERE address.email_id='".$_SESSION['user']."'";
							  
								$result = mysqli_query($con,$sql1);
								$num=mysqlI_num_rows($result);
								$sl=0;
								
								if($num>0)
								{
									
										while($row=mysqli_fetch_array($result))
										{
											
											$id=$row[0];
											$phone=$row[1];
											$address1=$row[2];
											$address2=$row[3];
											$pin=$row[4];
											$landmark=$row[5];
											$filename=$row[6];
											$email_id=$row[7];
										}
								}
								else
	{
		
		echo "<script>alert('Please Enter Your Personal Details!!');</script>";
		echo "<script> location.href='booking.php'; </script>";
	}
										?>
								
	
	
	
   
			<center>
			<br>
			<img src="assets/upload/<?php echo $filename; ?>"  width="200" height="200">
			<br><br>
			<b><p style="color:#3c8ce7;"><strong><b><?php echo $email_id; ?></b></strong></p>
			<br>
			<p style="color:#3c8ce7;"><strong><b><?php echo $phone; ?></b></strong></p>
			<br>
			<p style="color:#3c8ce7;"><strong><b><?php echo $address1; ?><?php echo $address2; ?></b></strong><br>
		<strong><b><?php echo $pin; ?><br>	</b></strong>
			<strong><b><?php echo $landmark; ?></p></b>	</b></strong>
			
  </div>
  </form>
  
  <div class="column" style="outline:solid;color:#3c8cef">
    <form  method="POST" onsubmit="return valid();"  >
		<center>
		
			<input type="email" name="email_id" value="<?php echo $_SESSION['user']; ?>" placeholder="EMAIL" readonly min="25"  ><br>
			<input type="text" id="password" name="password" placeholder="OLD PASSWORD" value="<?php echo $_SESSION['password'];  ?>" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" readonly required>
			<input type="password" id="newpassword" name="newpassword" placeholder="NEW PASSWORD" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" placeholder="Password" required><br> 
			<input type="password" id="cpassword" name="cpassword" placeholder="CONFIRM PASSWORD" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" placeholder="Password" required><br>	<br>		
			<button type="submit" name="changepassword">CHANGE PASSWORD</button></center>
	</form>
							<script>
									var password = document.getElementById("password")
									, newpassword = document.getElementById("newpassword");

									function validatePassword(){
									if(password.value == newpassword.value) {
									newpassword.setCustomValidity("Passwords are Same.Please enter other Password.");
									} else {
									newpassword.setCustomValidity('');
									}
									}
									password.onchange = validatePassword;
									newpassword.onkeyup = validatePassword;
								</script>
								

								<script>
									var newpassword = document.getElementById("newpassword")
									, cpassword = document.getElementById("cpassword");

									function validatePassword(){
									if(newpassword.value != cpassword.value) {
									cpassword.setCustomValidity("Passwords Don't Match.");
									} else {
									cpassword.setCustomValidity('');
									}
									}
									newpassword.onchange = validatePassword;
									cpassword.onkeyup = validatePassword;
								</script>
								
											<?php
												if(isset($_POST['changepassword']))
												{
													
												//error_reporting(1);
												include 'config.php'; 	
													{
														$newpassword=$_POST['newpassword'];
														$cpassword=$_POST['cpassword'];
														$query1 = "update user set password = '".$newpassword."',confirmpassword = '".$cpassword."' where email_id='".$_SESSION['user']."'";
														
															mysqli_query($con,$query1) or die(mysqli_error($con));
														
														
														echo "<script>
																alert('password changed sucessfully');
															</script>";
															echo "<script> location.href='myaccount.php'; </script>";
													}
												}

											?>
</div>
</div>
            </div>
          </div>
        </div>
      </div>
	  
							
			
    
   

    
    <footer>
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="inner-content">
              <p>Copyright &copy; 2021 Wash and shine Co. Ltd.
            - Designed By: ANKITHA HARISHREE</p>
            </div>
          </div>
        </div>
      </div>
    </footer>


    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>


    <!-- Additional Scripts -->
    <script src="assets/js/custom.js"></script>
    <script src="assets/js/owl.js"></script>
    <script src="assets/js/slick.js"></script>
    <script src="assets/js/isotope.js"></script>
    <script src="assets/js/accordions.js"></script>


    <script language = "text/Javascript"> 
      cleared[0] = cleared[1] = cleared[2] = 0; //set a cleared flag for each field
      function clearField(t){                   //declaring the array outside of the
      if(! cleared[t.id]){                      // function makes it static and global
          cleared[t.id] = 1;  // you could use true and false, but that's more typing
          t.value='';         // with more chance of typos
          t.style.color='#fff';
          }
      }
    </script>
<div class="contentDiv" id="content">

<button class="back-to-top" type="button"></button>
</div>
<!-- partial -->
 <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js'></script>
<script src="assets/js/scripts.js"></script>
  </body>
</html>
<?php
}
else
{
	echo "<script> location.href='loginregister.php'; </script>";
}
?>