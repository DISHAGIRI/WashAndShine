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

    <title>WASH AND SHINE-ViewBooking Page</title>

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
 <link rel="stylesheet" href="assets/css/style01.css">
  <style>
 input[type=date]{
	
 	border: 1px solid  #3c8ce7;
	padding: 5px 10px;
	margin: 10px 10px;
	width: 82%;
	outline: none;

}
  </style>
  </head>

  <body style="display: block;">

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
			    <li class="nav-item active">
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
			<?php
			include 'config.php'; 	
			$sql = "select * from booking where email_id='$email_id'";
									$result = mysqli_query($con,$sql);
									$count=mysqlI_num_rows($result);
									if($count>0)
									{
										while($row = mysqli_fetch_array($result))
										{ 
										$id=$row[0];
										$b_date=$row[2];
										$service1=$row[6];
										$service2=$row[7];
										$service3=$row[8];
										$pay=$row['pay'];
									?>
	<div class="content1">
 
  <p class="description"></p><a class="card" href="#!">
    <div class="front" style="background-image: url(assets/images/vbook.jpeg)">
      <p style="color:white;">BOOKING DATE :<BR>
	  <?php echo $b_date; ?></p>

	
    </div>
    <div class="back">
      <div>

		<h6 style="color:Black">TYPES OF SERVICES</h6><br>
		<p style="text-align:left"><?php echo $service1; ?></p>
		<p style="text-align:left"><?php echo $service2; ?></p>
		<p style="text-align:left"><?php echo $service3; ?></p><br>
		<p style="text-align:left; color:green;font-size:16px;"><b><?php if($pay=='paid'){ ?> Bill Paid<?php } ?></b></p><br>
		
       <p><button class="button" onclick="location.href = 'viewbill.php?viewid=<?php echo $id; ?>';">VIEW BILL</button></p><br>
		
        <p><button class="button" onclick="location.href = 'viewbooking.php?delid=<?php echo $id; ?>';">DELETE BOOKING</button></p><br>
								
      </div>
    </div></a>
</div>
									<?php }} ?>
			
        </div>
		</div>
		</div>
		</div>
		
		
		
				
							<?php
								if(isset($_GET['delid']))
								{
									$delid=$_GET['delid'];
										//error_reporting(1);
										include 'config.php'; 	
										
									$sql2 = "delete from booking where id='$delid' and status!='billed'";
									
											$result2 = mysqli_query($con,$sql2);
										$num2 =mysqli_affected_rows($con);
									if($num2 >0)
									{
										echo "<script>
												alert('deleted sucessfully');
											</script>";
											echo "<script> location.href='viewbooking.php'; </script>";
									}
									else
									{
										echo "<script>
												alert('Bokking cannot be deleted now');
											</script>";
											echo "<script> location.href='viewbooking.php'; </script>";
									}
								}	
																
										?>
									 
    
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