<?php
session_start();
if(isset($_SESSION['washandshineadmin']))
{
?>
<!DOCTYPE html>
<html lang="en">
  <head>
  
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <link
      href="https://fonts.googleapis.com/css?family=Lato:100,300,400,700,900"
      rel="stylesheet"
    />

    <title>Admin WASH AND SHINE</title>
    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Additional CSS Files -->
   
    
	 <link rel="stylesheet" href="assets/css/fontawesome.css" />
    <link rel="stylesheet" href="assets/css/templatemo-style.css" />
    <link rel="stylesheet" href="assets/css/owl.css" />
    <link rel="stylesheet" href="assets/css/lightbox.css" />
    <style>
 input[type=text]{
	font-family: sans-serif;
	padding:10px 10px;
	margin: 10x 10px;
	width:300px;
	outline: none;
 border: 2px solid  #3c8ce7;
  border-radius: 4px;
  position:relative;
  top:-150px;
  transition: ease-in-out, width .35s ease-in-out;
}

input[type=text]:focus {
  width: 500px;
}



		
 input[type=submit]{
	 font-family: sans-serif;
position:relative;
  top:-140px;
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
button{
position:relative;
  top:-140px;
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
	text-decoration: none;
	outline: none;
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
	outline: none;
}
a
{
	text-decoration: none;
	color:white;
	outline: none;
}
*
{
	font-family: 'Lato', sans-serif;
	   font-size: 10px;
}




  </style>
  </head>

  <body>
    <div id="page-wraper">
      <!-- Sidebar Menu -->
      <div class="responsive-nav">
        <i class="fa fa-bars" id="menu-toggle"></i>
        <div id="menu" class="menu">
          <i class="fa fa-times" id="menu-close"></i>
          <div class="container">
            <div class="image">
              <a href="#"><img src="assets/images/author.jpeg" alt="" /></a>
            </div>
            <div class="author-content">
              <h4>Admin</h4>
              <span>WASH AND SHINE</span>
            </div>
            <nav class="main-nav" role="navigation">
              <ul class="main-menu">
                <li><a href="#section1">Insert Product</a></li>
				  <li><a href="index.php" onclick="document.location.href='index.php'">Users</a></li>
                <li><a href="book.php" onclick="document.location.href='book.php'">Pending Bookings</a></li>
                <li><a href="billedbook.php" onclick="document.location.href='billedbook.php'">Billed Bookings</a></li>
				   <li><a href="searchbill.php" onclick="document.location.href='searchbill.php'">Search Bookings</a></li>
				<li><a href="external.php" onclick="document.location.href='external.php'">External Bookings</a></li>
				<li><a href="extview.php" onclick="document.location.href='extview.php'">View External Bookings</a></li>
				<li><a href="searchext.php" onclick="document.location.href='searchext.php'">Search External Bookings</a></li>
			   
			 
				 <li><a href="feedback.php" onclick="document.location.href='feedback.php'">Feedback</a></li>
				 <li><a href="insert.php" onclick="document.location.href='insert.php'">Insert Product</a></li>
				<li><a href="pricelist.php" onclick="document.location.href='pricelist.php'">View Price List</a></li>
				   <li><a href="logout.php" onclick="document.location.href='logout.php'">Logout</a></li>
              </ul>
            </nav>
            <!--<div class="social-network">
              <ul class="soial-icons">
                <li>
                  <a href="https://fb.com/templatemo"
                    ><i class="fa fa-facebook"></i
                  ></a>
                </li>
                <li>
                  <a href="#"><i class="fa fa-twitter"></i></a>
                </li>
                <li>
                  <a href="#"><i class="fa fa-linkedin"></i></a>
                </li>
                <li>
                  <a href="#"><i class="fa fa-dribbble"></i></a>
                </li>
                <li>
                  <a href="#"><i class="fa fa-rss"></i></a>
                </li>
              </ul>
            </div>-->
            <div class="copyright-text">
              <p>Copyright 2021 WASH AND SHINE</p>
            </div>
          </div>
        </div>
      </div>

      <section class="section about-me" data-section="section1">
        <div>
          <div class="section-heading">
            <h2 style="color:#3c8ce7;">Insert Product</h2>
            <div class="line-dec"></div>
          </div>
     <div>
            <div class="row">
              <div class="col-md-12">
                <div>
<br><br><br><br><br><br>
<center><form method="post" action="#">
<h3 style="color:#3c8ce7;"><input type="text" name="pno" placeholder="Product Number" required=""></h3><br><br>
<h3 style="color:#3c8ce7;"><input type="text" name="pname" placeholder="Product Name" required=""></h3><br><br>
<h3 style="color:#3c8ce7;"><input type="text" name="price" pattern="\d*" title="Please enter numbers only." placeholder="Product Price" required=""></h3><br><br>
<input type="submit" name="submit" value="Insert">
<button style="background-color: #3c8ce7;color:white;border:1px solid #3c8ce7;border-radius: 20px;"><a href="index.php">Back</button></a>

</form></center>
</div>
</div>
</div>
</div>
<?php
if(isset($_POST['submit']))
{
	error_reporting(1);
	include("config.php");
	$pno=$_POST['pno'];
	$pname=$_POST['pname'];
	$price=$_POST['price'];
	$sql = "select * from price where pname='".$pname."'";
	$result = mysqli_query($con,$sql);
	$count=mysqlI_num_rows($result);
	if($count>0)
	{
		echo "<script>
				alert('This Record is already inserted.');
			</script>";
	}	
	else
	{
	$query = "insert into price(pno,pname,price) values('".$pno."','".$pname."','".$price."')";
           
            mysqli_query($con,$query) or die(mysqli_error($con));
		
		echo "<script>
				alert('Record inserted.');
			</script>";
			echo "<script> location.href='index.php'; </script>"; 
	}
}
?>

    <!-- Scripts -->
    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/isotope.min.js"></script>
    <script src="assets/js/owl-carousel.js"></script>
    <script src="assets/js/lightbox.js"></script>
    <script src="assets/js/custom.js"></script>
    <script>
      //according to loftblog tut
      $(".main-menu li:first").addClass("active");

      var showSection = function showSection(section, isAnimate) {
        var direction = section.replace(/#/, ""),
          reqSection = $(".section").filter(
            '[data-section="' + direction + '"]'
          ),
          reqSectionPos = reqSection.offset().top - 0;

        if (isAnimate) {
          $("body, html").animate(
            {
              scrollTop: reqSectionPos
            },
            800
          );
        } else {
          $("body, html").scrollTop(reqSectionPos);
        }
      };

      var checkSection = function checkSection() {
        $(".section").each(function() {
          var $this = $(this),
            topEdge = $this.offset().top - 80,
            bottomEdge = topEdge + $this.height(),
            wScroll = $(window).scrollTop();
          if (topEdge < wScroll && bottomEdge > wScroll) {
            var currentId = $this.data("section"),
              reqLink = $("a").filter("[href*=\\#" + currentId + "]");
            reqLink
              .closest("li")
              .addClass("active")
              .siblings()
              .removeClass("active");
          }
        });
      };

      $(".main-menu").on("click", "a", function(e) {
        e.preventDefault();
        showSection($(this).attr("href"), true);
      });

      $(window).scroll(function() {
        checkSection();
      });
    </script>
  </body>
</html>
<?php
}
else
{
	echo "<script> location.href='login.php'; </script>"; 
}