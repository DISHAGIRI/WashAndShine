<?php
session_start();
if(isset($_SESSION['user']))
{
	$email_id=$_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

    <title>WASH AND SHINE-Feedback Page</title>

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
  margin: 0;
}


::placeholder {
  color: #3c8ce7;
}
.cont{
  background-color: #ffffff;
  border-radius: 5px;
  box-shadow: 0 14px 28px rgba(0, 0, 0, 0.25), 0 10px 10px rgba(0, 0, 0, 0.22);
  position: relative;
  overflow: hidden;
  width: 768px;
  max-width: 100%;
  min-height: 480px;
  min-width: 370px;
  margin-top:100px;
   margin-left:170px;
}


h1 {
  font-size: 2rem;
  margin-bottom: 1rem;
}

.form-container1 {
  display: flex;
}

.left-container1 {
  flex: 1;
  height: 480px;
background: linear-gradient(to top, #33ccff 0%, #ccffff 100%);

}

.right-container1 {
  display: flex;
  flex: 1;
  height: 460px;
  background-color: #ffffff;
  justify-content: center;
  align-items: center;
}

.left-container1 {
  display: flex;
  flex: 1;
  height: 480px;
  justify-content: center;
  align-items: center;
  color: #ffffff;
background-image: url(assets/images/img.jpeg);
background-repeat: no-repeat;
  background-size: 400px 550px;

}

.left-container1 p {
  font-size: 0.9rem;
}

.right-inner-container1 {
  width: 70%;
  height: 60%;
  text-align: center;
}

.left-inner-container1 {
  height: 30%;
  width: 80%;
  text-align: center;
  line-height: 22px;
}

input, textarea {
  background-color: #eee;
  border: none;
  padding: 12px 15px;
  margin: 8px 0;
  width: 100%;
  font-size: 0.8rem;
font-family: Comic Sans MS;
}

input:focus, textarea:focus {
  outline: 1px solid #3c8ce7;
}

button {
  border-radius: 20px;
  border: 1px solid #3c8ce7;
  background-color:#3c8ce7;
  color: #FFFFFF;
  font-size: 12px;
  font-weight: bold;
  padding: 12px 45px;
  letter-spacing: 1px;
  text-transform: uppercase;
  transition: transform 80ms ease-in;
  cursor: pointer;
  
  
}

button:hover {
  opacity: 0.7;
  outline:none;
}

@media only screen and (max-width: 600px) {
  .left-container {
    display: none;
  }

  .lg-view {
    display: none;
  }
}
@media only screen and (min-width: 600px) {
  .sm-view {
    display: none;
  }
}
form p {
  text-align: left;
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
          <a class="navbar-brand" href="index.html"><h2>&nbsp WASH<em> AND </em>SHINE</h2></a>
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
         
			<li class="nav-item">
                <a class="nav-link" href="booking.php">Schedule Booking</a>
				
              </li>
			  <li class="nav-item">
                <a class="nav-link" href="viewbooking.php">View Booking</a>
              </li>
             
               <li class="nav-item active">
                <a class="nav-link" href="feedback.php">Feedback</a>
              </li>
			   <li class="nav-item">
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
			
			<div class="cont">
  <div class="form-container1">
    <div class="left-container1">
      <div class="left-inner-container1">
           <center> <h6 style="color:white">"We all need people who will give us feedback.Thats how we improve.Feel free to drop us your feedback about our services."</h6></center>
    	<br>
	<button onclick="goBack()" class="ghost" id="signIn">BACK</button><br>
      </div>
    </div>
    <div class="right-container1">
      <div class="right-inner-container1" > 
	 <form action="#" method="POST">
		<h1 class="lg-view" style=" text-shadow: 2px 2px #3c8ce7;font-size: 2rem; color:black"> <i class="fa fa-comments-o"></i>&nbspFEEDBACK</h1>
			<input type="email" name="email_id" value="<?php echo $email_id; ?>" placeholder="EMAIL" readonly min="25"  required ><br>
		<input type="text" name="phone" pattern="[6-9]{1}[0-9]{9}" title="Valid phone numbers only, please." placeholder="Phone No." size="10" required>
 		<textarea rows="4" name="feedback" placeholder="Feedback" required></textarea>
		<button name="submit">Submit</button>
	</form>
				 <?php
			if(isset($_POST['submit']))
			{
				
			//error_reporting(1);
			include 'config.php'; 	
					$phone=$_POST['phone'];
					$feedback=$_POST['feedback'];
					$email_id=$_POST['email_id'];
					$query = "insert into feedback(phone,feedback,email_id) values('".$phone."','".$feedback."','".$email_id."')";
						mysqli_query($con,$query) or die(mysqli_error($con));
					echo "<script>
							alert('Feedback submitted');
						</script>";
						echo "<script> location.href='home.php'; </script>";
										
				}

			?>
			  
      </div>
    </div>
  </div>
</div>
		
					</div>
				</div>
            </div>
          </div>
        </div>
      </div>
    

    
   <script>
function goBack() {
  window.history.back();
}
</script>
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