<?php
session_start();
if(isset($_SESSION['washandshineadmin']))
{
?>
<!DOCTYPE html>
<html lang="en">
  <head>
   <style>
  input[type=text] {
	border: none;
 	border: 1px solid  #3c8ce7;
	
	width: 20%;
	outline: none;

}
	input[type=submit] {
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
 input[type=text]{
	font-family: sans-serif;
	padding:10px 10px;
	margin: 10x 10px;
	width:200px;
	outline: none;
 border: 2px solid  #3c8ce7;
  border-radius: 4px;

  transition: ease-in-out, width .35s ease-in-out;
}

input[type=text]:focus {
  width: 300px;
}


</style>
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
	 <link rel="stylesheet" href="assets/css/up.css">
  </head>

  <body>
  <button class="back-to-top" type="button"></button>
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
                <li><a href="#section1">Search External Bookings</a></li>
				<li><a href="index.php" onclick="document.location.href='index.php'">Users</a></li>
				<li><a href="billedbook.php" onclick="document.location.href='billedbook.php'">Billed Bookings</a></li>
				<li><a href="book.php" onclick="document.location.href='book.php'">Pending Bookings</a></li>
				   <li><a href="searchbill.php" onclick="document.location.href='searchbill.php'">Search Bookings</a></li>
				<li><a href="external.php" onclick="document.location.href='external.php'">External Bookings</a></li>
				<li><a href="extview.php" onclick="document.location.href='extview.php'">View External Bookings</a></li>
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
            <h2 style="color:#3c8ce7;">Bookings</h2>
            <div class="line-dec"></div>
            
          </div>
          <div>
            <div class="row">
              <div class="col-md-12"><center>
			  <form method="post" action="#">
			  <input type="text" name="phone" pattern="[6-9]{1}[0-9]{9}" title="Phone number starting with 6-9 and remaing 9 digit with 0-9" required placeholder="Phone Number">&nbsp;&nbsp;&nbsp;&nbsp;
			  <input type="submit" name="search" value="Search"></center><br><br><br>
			  </form>
            <?php
			if(isset($_POST['search']))
			{
				$phone=$_POST['phone'];
	include("config.php");
	$status="confirm";
	$sql = "SELECT bno, name, phone, date from extbill where status='".$status."' and phone='".$phone."'group by bno";
            
	$result = mysqli_query($con,$sql);
	$count=mysqli_num_rows($result);


	if($count>0)
	{
		while($row = mysqli_fetch_array($result)){ 
			$bno=$row[0];
			$name=$row[1];
			$phone=$row[2];
			$date=$row[3];
			
		?>
			<div style="border:5px solid #3c8ce7;border-radius:15px;">
            <table style="width:100%;background-color:white;color:black;table-layout:fixed;border-radius:12px;">
			<tr>
			<td style="width:30%;word-wrap:break-word;">&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $name; ?></td>
			<td style="width:30%;word-wrap:break-word;"><?php echo $phone; ?></td>
			</tr>
			<tr>
			<td>&nbsp;&nbsp;&nbsp;&nbsp;Booking id:<?php echo $bno; ?></td>
			<td>Date: <?php echo $date; ?></td>
			
			</tr>
			
			<tr>
			<td>
			<center><form method="post" action="#">
			<input type="text" name="bid[]" hidden="true" value="<?php echo $bno; ?>">
			<input type="submit" name="details" value="details">
			</form>	</center><br>
			
			</td>
			</tr>
			</table>
            </div><br>
			 <?php
	  }
		
	}
	else
	{
		?>
		<br>
		<h5 style="color:black;"><center>No Bill Found</center></h5><br><br>
		<?php 
	}
			}
	?>
	<?php
			if(isset($_POST['details']))
			{
		foreach ($_POST['bid'] as $key => $value) 
		{
			$bid=$value;
			$_SESSION['bno']=$bid;
		}
		echo "<script> location.href='wbill1.php'; </script>"; 
			}
?>
              </div>
            </div>
          </div>
        </div>
      </section>
	 
    </div>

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
	<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js'></script>
<script src="assets/js/scripts.js"></script>
  </body>
</html>
<?php
}
else
{
	echo "<script> location.href='login.php'; </script>"; 
}