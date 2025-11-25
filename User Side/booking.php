<?php
	session_start();
	if(isset($_SESSION['user']))
	{
	$email_id=$_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">

  <head>
	<script type="text/javascript" src="https://code.jquery.com/jquery-1.7.2.min.js"></script>
	<script type="text/javascript" src="https://code.jquery.com/jquery-1.7.2.min.js"></script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

    <title>WASH AND SHINE-ScheduleBooking Page Page</title>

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
	input[type=text]{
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

	input[type=date] {
		border: 1px solid  #3c8ce7;
		padding: 5px 10px;
		margin: 10px 10px;
		width: 40%;
		outline: none;
					}
	input[type=number]
	{
 	border: 1px solid  #3c8ce7;
	padding: 10px 10px;
	margin: 10px 10px;
	width: 40%;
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
		h5{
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
	select{
		border: 1px solid  #3c8ce7;
		padding: 10px 10px;
		margin: 10px 10px;
		width: 40%;
		outline: none;
		font-size: 0.8rem;
		font-family: Comic Sans MS;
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
         
			  <li class="nav-item active">
                <a class="nav-link" href="booking.php">Schedule Booking</a>
				
              </li>
			  <li class="nav-item">
                <a class="nav-link" href="viewbooking.php">View Booking</a>
              </li>
             
              <li class="nav-item">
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
		<center><h5>ADD YOUR PERSONAL DETAILS AND BOOKING DETAILS</h5></center>
			
        <div class="row">
	
  <div class="column" style="outline:solid;color:#3c8cef">
  
											  <?php
											//error_reporting(1);
											include 'config.php'; 
										
											  $sql1 = "select * from address where email_id='$email_id'";
												$result = mysqli_query($con,$sql1);
												$count=mysqlI_num_rows($result);
												if($count>0)
												{
													$flag=1;
														while($row=mysqli_fetch_array($result))
														{
															$phone=$row[1];
															$address1=$row[2];
															$address2=$row[3];
															$pin=$row[4];
															$landmark=$row[5];
														}
												}
												else{
													$flag=0;
															$phone="";
															$address1="";
															$address2="";
															$pin="";
															$landmark="";
												}?>
  <form  method="POST">
			
			<center>
				<input type="email" name="email_id" value="<?php echo $email_id; ?>" placeholder="EMAIL" readonly min="25"  required ><br>
			<input type="text" pattern="[6-9]{1}[0-9]{9}"  title="Please enter Phone number starting with 6-9 and remaining 9 digit with 0-9" name="phone" placeholder="Contact Number" maxlength="10" required value="<?php echo $phone; ?>"><br>
			<textarea rows="3" name="address1"  placeholder="Address1" max="50" required><?php echo $address1; ?></textarea>
			<textarea rows="3" name="address2"  placeholder="Address2" max="50" required><?php echo $address2; ?></textarea>
			<input type="text" pattern="\d*" title="Please enter valid Pin code." name="pin" placeholder="Pin Number" maxlength="6" required value="<?php echo $pin; ?>"><br>
			<input type="text" name="landmark" placeholder="Landmark" max="15" required value="<?php echo $landmark; ?>"><br><br>
			<button name="update">Update</button></center>
  </div>
  </form>
												<?php
												if(isset($_POST['update']))
												{
													
												//error_reporting(1);
												include 'config.php'; 	
														$phone=$_POST['phone'];	
														$address1=$_POST['address1'];
														$address2=$_POST['address2'];
														$pin=$_POST['pin'];
														$landmark=$_POST['landmark'];
													$sql = "select * from address where email_id='$email_id'";
													$result = mysqli_query($con,$sql);
													$count=mysqlI_num_rows($result);


													if($count>0)
													{
														
														$query = "update address set phone = '".$phone."',address1 = '".$address1."',address2 = '".$address2."',pin = '".$pin."',landmark = '".$landmark."' where email_id='$email_id'";
														
															mysqli_query($con,$query) or die(mysqli_error($con));
														
														
														echo "<script>
																alert('Updated succesfully');
															</script>";
															echo "<script> location.href='booking.php'; </script>";
													}
													else
													{	
														
														$query = "insert into address(phone,address1,address2,pin,landmark,email_id) values('".$phone."','".$address1."','".$address2."','".$pin."','".$landmark."','".$email_id."')";
														
															mysqli_query($con,$query) or die(mysqli_error($con));
														
														
														echo "<script>
																alert('Inserted Succesfully.');
															</script>";
															echo "<script> location.href='booking.php'; </script>";
													}					
													}

												?>
										  
  <div class="column" style="outline:solid;color:#3c8cef">
										
    <form  method="POST" >
		<center>
			<input type="email" name="email_id" value="<?php echo $email_id; ?>" placeholder="EMAIL" readonly min="25"  required ><br>
		
		<label>Booking Date</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp<input type="date" title="cannot"  id="date_picker" name="b_date"  required><br>
											<script language="javascript">
												var today = new Date();
												var dd = String(today.getDate()).padStart(2, '0');
												var mm = String(today.getMonth() + 1).padStart(2, '0');
												var yyyy = today.getFullYear();

												today = yyyy + '-' + mm + '-' + dd;
												$('#date_picker').attr('min',today);
											</script>
		
		<label>Pick-up Date</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp<input type="date" id="date_picker1" name="p_date" required><br>
															
											<script language="javascript">
												var today = new Date();
												var dd = String(today.getDate()+ 1).padStart(2, '0');
												var mm = String(today.getMonth() + 1).padStart(2, '0');
												var yyyy = today.getFullYear();

												today = yyyy + '-' + mm + '-' + dd;
												$('#date_picker1').attr('min',today);
											</script>				
								
		
		<label>Pick-up Time</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp
			<select required name="p_time"   id="select" value="<?php echo $p_time;?>" >
			
			<option value="10AM-12PM"> 9:00AM-12:00PM</option>
			<option value="2PM-4PM">12:00PM-3:00PM</option>
			<option value="4PM-6PM">3:00PM-6:00PM</option>
			</select>
			<br>
			<label>Quantity</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp
			<input type="number" name="quantity"   min="1" required><br>
			<br>
			<label>TYPE OF SERVICE1</label>
			
			<select name="service1"  id="select" required>
			<option value=" ">None</option>
			<option value="Wash And Fold">WASH AND FOLD</option>
			</select>
			<br>
			<label>TYPE OF SERVICE2</label>
			
			<select name="service2"  id="select" required>
			<option value=" ">None</option>
			<option value="Dry Clean">DRY CLEAN</option>
			</select>
			<br>
			<label>TYPE OF SERVICE3</label>
			<select name="service3"  id="select" required>
			<option value=" ">None</option>
			<option value="Steam Press">STEAM PRESS</option>
			</select>
			<br><br>
			

		
			<button name="compbook">Complete Booking</button></center>
			</form>
			
								<?php
												if(isset($_POST['compbook']))
												{
													error_reporting(1);
													include("config.php");
													$email_id=$_POST['email_id'];
													$sql = "select * from address where email_id='$email_id'";
													$result = mysqli_query($con,$sql);
													$count=mysqlI_num_rows($result);
													if($count>0)
													
														
													
														$email_id=$_POST['email_id'];
														$b_date=$_POST['b_date'];
														$p_date=$_POST['p_date'];
														$p_time=$_POST['p_time'];
														$quantity=$_POST['quantity'];
														$service1=$_POST['service1'];
														$service2=$_POST['service2'];
														$service3=$_POST['service3'];
														if($flag==1)
														{
														$query = "insert into booking(email_id,b_date,p_date,p_time,quantity,service1,service2,service3) values('".$email_id."','".$b_date."','".$p_date."','".$p_time."','".$quantity."','".$service1."','".$service2."','".$service3."')";
														mysqli_query($con,$query) or die(mysqli_error($con));		
														echo "<script>
														alert('Booking completed.');
														</script>";
														echo "<script> location.href='viewbooking.php'; </script>";
														}
														else
														{
															echo "<script>
														alert('Update Address.');
														</script>";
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