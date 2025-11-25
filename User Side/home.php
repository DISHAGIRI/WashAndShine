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

    <title>WASH AND SHINE-Home Page</title>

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
          <a class="navbar-brand" href="index.php"><h2>&nbspWASH <em> AND </em>SHINE</h2></a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ml-auto">
              <li class="nav-item active">
			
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
    <!-- Banner Starts Here -->
    <div class="banner header-text">
      <div class="owl-banner owl-carousel">
        <div class="banner-item-01">
          <div class="text-content">
           
            <h2>WE OFFER THE BEST LAUNDRY SERVICES</h2>
          </div>
        </div>
        <div class="banner-item-02">
          <div class="text-content">
            <h4>At the best price</h4>
            <h2>The fast laundry service in your city</h2>
          </div>
        </div>
        
      </div>
    </div>
    <!-- Banner Ends Here -->

    <div class="latest-products">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="section-heading">
              <h2>Price</h2>
               <a href="price.php">View all Price List <i class="fa fa-angle-right"></i></a>
            </div>
          </div>
          <div class="col-md-4">
            <div class="product-item">
              <a href="#"><img src="assets/images/product_01.jpeg" alt=""></a>
              <div class="down-content">
               <a href="#"><h4>BLANKET</h4></a>
				<label>Dry Clean&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.260/pc</label>              
               <label>Wash and Fold&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.70/Kg</label>
              <label>Steam Press&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.25/pc</label>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="product-item">
              <a href="#"><img src="assets/images/product_02.png" alt=""></a>
              <div class="down-content">
                <a href="#"><h4>SAREE</h4></a>
                <label>Dry Clean&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.140/pc</label>
               <label>Wash and Fold&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.70/Kg</label>
              <label>Steam Press&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.25/pc</label>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="product-item">
              <a href="#"><img src="assets/images/product_03.png" alt=""></a>
              <div class="down-content">
                 <a href="#"><h4>KURTI</h4></a>
               <label>Dry Clean&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.70/pc</label>
               <label>Wash and Fold&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.70/Kg</label>
              <label>Steam Press&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.25/pc</label>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="product-item">
              <a href="#"><img src="assets/images/product_04.png" alt=""></a>
              <div class="down-content">
                 <a href="#"><h4>SHIRT</h4></a>
                <label>Dry Clean&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.50/pc</label>
               <label>Wash and Fold&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.70/Kg</label>
              <label>Steam Press&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.25/pc</label>         
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="product-item">
              <a href="#"><img src="assets/images/product_05.png" alt=""></a>
              <div class="down-content">
                <a href="#"><h4>JACKET</h4></a>
               <label>Dry Clean&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.140/pc</label>
               <label>Wash and Fold&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.70/Kg</label>
              <label>Steam Press&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.25/pc</label>    
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="product-item">
              <a href="#"><img src="assets/images/product_06.jpg" alt=""></a>
              <div class="down-content">
                 <a href="#"><h4>CUSHION COVER</h4></a>
                <label>Dry Clean&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.50/pc</label>
               <label>Wash and Fold&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.70/Kg</label>
              <label>Steam Press&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Rs.25/pc</label>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="best-features">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="section-heading">
              <h2>About Company</h2>
            </div>
          </div>
          <div class="col-md-6">
            <div class="left-content">
              
<p>Wash and Shine is the best online laundry service in Manglore with the most affordable rates. Our small friendly team have worked together to make laundry easy for you.</p>

<p>We know how important it is for you,So that is why we make sure that every booking whether dry cleaning, steam pressing or laundry  we get, is done to the same high standards.</p>
              
              <a href="about.php" class="filled-button">Read More</a>
            </div>
          </div>
          <div class="col-md-6">
            <div class="right-image">
              <img src="assets/images/complete.png" alt="">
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