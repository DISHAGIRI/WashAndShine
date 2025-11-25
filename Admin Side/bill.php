<?php
session_start();
if(isset($_SESSION['washandshineadmin']))
{
?>
<!DOCTYPE html>
<html lang="en">
  <head>
  <style>
 	input[type=submit]{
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
 input[type=text],input[type=number]{
	font-family: sans-serif;
	padding:10px 10px;
	margin: 10x 10px;
	width:150px;
	outline: none;
 border: 2px solid  #3c8ce7;
  border-radius: 4px;

  transition: ease-in-out, width .35s ease-in-out;
}

input[type=text]:focus {
  width: 200px;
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

</style>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
    <meta name="description" content="" />
    <meta name="author" content="" />
    <link
      href="https://fonts.googleapis.com/css?family=Lato:100,300,400,700,900"
      rel="stylesheet"/>
	  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

    <title>Admin WASH AND SHINE</title>
<!--
Reflux Template
https://templatemo.com/tm-531-reflux
-->
    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css" />
    <link rel="stylesheet" href="assets/css/templatemo-style.css" />
    <link rel="stylesheet" href="assets/css/owl.css" />
    <link rel="stylesheet" href="assets/css/lightbox.css" />
	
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
                <li><a href="#section1">Bill</a></li>
				    <li><a href="index.php" onclick="document.location.href='index.php'">Users</a></li>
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
		<?php
		include("config.php");

	$sql = "SELECT user.name, user.email_id,booking.id,booking.b_date,booking.p_time,booking.service1,booking.service2,booking.service3 from user inner join booking on user.email_id=booking.email_id where booking.id='".$_SESSION['bid']."'";
	$result = mysqli_query($con,$sql);
	$count=mysqlI_num_rows($result);


	if($count>0)
	{
		while($row = mysqli_fetch_array($result))
		{ 
			$name=$row[0];
			$email_id=$row[1];
			$id=$row[2];
			$b_date=$row[3];
			
			$p_time=$row[4];
			$service1=$row[5];
			$service2=$row[6];
			$service3=$row[7];	
	  }
		
	}
	?>
          <div><br><br>
            <h3 style="color:#3c8ce7;">BILLING FOR BOOKING ID: <?php echo $id; ?></h3><br>
            <div class="line-dec"></div>
            
          </div>
          <div>
            <div class="row">
              <div class="col-md-12">
            
			<div style="border:5px solid #3c8ce7;border-radius:15px;">
            <table style="width:100%;background-color:#F0F8FF;color:black;table-layout:fixed;border-radius:12px;">
			<tr>
			<td style="padding-left:10px;">Bill No:<?php echo $id; ?></td>
			</tr>
			<tr>
			<td style="width:30%;word-wrap:break-word;padding-left:10px;"><?php echo $name; ?></td>
			<td style="width:30%;word-wrap:break-word;"><?php echo $email_id; ?></td>
			<td style="width:30%;word-wrap:break-word;"><?php echo $b_date; ?></td>
			</tr>
			<tr>
			<td  colspan="" style="padding:10px;">Services: <?php echo $service1; ?>&nbsp;&nbsp;<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<?php echo $service2; ?>&nbsp;&nbsp;<br>
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $service3; ?>&nbsp;&nbsp;
			
			</td>
			<td>
			<a href="index.php"><button style="background-color: #3c8ce7;color:white;border:1px solid white;border-radius: 20px;">Back</button></a>
			</td>
			</tr>
			</table>
            </div>
			<br>
			<div id="printableArea">
			<div id="bill" style="border:5px solid #3c8ce7;background-color:#F0F8FF;color:black; border-radius:5px;">
			<div style="display:inline-block; width:50%">
			<h6 style="padding-left:10px;"><?php echo $name; ?></h6>
			<h6 style="padding-left:10px;"><?php echo $email_id; ?></h6>
            </div>
			<div style="display:inline-block; width:40%">
			<h6>Bill No:<?php echo $id; ?></h6>
			<h6>Date:<?php echo $b_date; ?></h6>
            </div>
			<?php
			include("config.php");
	$status="Confirm";
	$sql = "SELECT * from bill where status='".$status."' and billno='".$id."'";
	$result = mysqli_query($con,$sql);
	$count=mysqlI_num_rows($result);

	if($count==0)
	{		?>
			<table>
			<tr>
			<td>
			
			<a href="wprice1.php" style="padding-left:10px;"><button>select</button></a></td>
			<td>OR&nbsp;&nbsp;&nbsp;&nbsp;</td>
			<td>
			<form method="post" action="wsetid1.php">
			<input type="text" name="pid" required placeholder="Product Number"><br></td>
			<td><input type="submit" name="getid" value="->">
			</form></td>
			</tr>
			</table><?php
			if(isset($_SESSION['pid']))
			{
			include("config.php");
			$pid=$_SESSION['pid'];
			$sql1 = "SELECT * from price where id='".$pid."'";
			$result1 = mysqli_query($con,$sql1);
			$count1=mysqlI_num_rows($result1);

			if($count1>0)
			{
				while($row1= mysqli_fetch_array($result1))
				{ 
					$pname=$row1[2];
					$price=$row1[3];
			?>
			<form method="post" action="" style="padding-left:10px;"> 
			<input type="text" name="service" value="<?php echo $pname; ?>" style="border-radius:5px;height:30px;width:150px;">
			<input type="number" min="1" name="quantity" required="" style="border-radius:5px;height:30px;width:150px;" placeholder="qty" step=".01">
			<input type="text" name="price" id="price" value="<?php echo $price; ?>" required="" style="border-radius:5px;height:30px;width:150px;" placeholder="price">
			<input type="submit" name="add" value="Add">
			<?php
				}
			}
			}
			
			if(isset($_POST['add']))
	{
	error_reporting(1);
	include("config.php");

	
		$price=$_POST['price'];
		$service=$_POST['service'];
		$qty=$_POST['quantity'];

		//echo $service;
		$total=$price*$qty;
		//echo $total;
		$query = "insert into bill(billno,email_id,service,quantity,price,total) values('".$id."','".$email_id."','".$service."','".$qty."','".$price."','".$total."')";
           
            mysqli_query($con,$query) or die(mysqli_error($con));
		
		echo "<script>	
		$('#bill').load(document.URL +  ' #bill');
		</script>";
	}
			?>
			</form><br><br>
			<center><table style="width:97%;border:none;background-color:white;color:black">
			<tr>
			<th style="border-left: 1px solid #3c8ce7; border-right: 1px solid #000; border-bottom: 1px solid #3c8ce7;text-align:center;width:10px;">Sl. No.</th>
			<th style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7; border-bottom: 1px solid #3c8ce7;text-align:center;">Service</th>
			<th style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7; border-bottom: 1px solid #3c8ce7;text-align:center;">Qty</th>
			<th style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7; border-bottom: 1px solid #3c8ce7;text-align:center;">Price</th>
			<th style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7; border-bottom: 1px solid #3c8ce7;text-align:center;">Total</th>
			</tr>
			<?php
			$sql = "SELECT * from bill where billno='".$_SESSION['bid']."'";
	$result = mysqli_query($con,$sql);
	$count=mysqlI_num_rows($result);

	$tot=array();
	if($count>0)
	{
		$no=1;
		while($row = mysqli_fetch_array($result))
		{ 
			$rowid=$row[0];
			$bservice=$row[3];
			$bqty=$row[4];
			$bprice=$row[5];
			$btotal=$row[6];
			
			?>
			<tr>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;text-align:center;"><?php echo $no; ?></td>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;"><?php echo $bservice; ?></td>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;"><?php echo $bqty; ?></td>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;text-align:right;"><?php echo $bprice; ?>.00</td>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;text-align:right;"><?php echo number_format($btotal,2) ?></td>
			<td>
			<form method="post" action="deleterow.php">
			<input type="text" name="bid[]" hidden="true" value="<?php echo $rowid; ?>">
			<input type="submit" name="delete" value="X">
			</form>
			</td>
			</tr>
			<?php
			$no=$no+1;
			$tot[]=$btotal;
	  }
	  $totalamt=array_sum($tot);
		
	}
	else
	{
		$totalamt=0;
	}
			?>
			<tr>
			<td colspan="4" style="border-left: 1px solid #3c8ce7; border-top: 1px solid #3c8ce7;"><b>Total Amount</b></td>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;;border-top: 1px solid #3c8ce7;text-align:right;"><?php echo $totalamt; ?></td>
			</tr>
			</table></center>
			<?php
			if($totalamt!=0)
			{
				?>
				<form method="post" action="" onsubmit="return submitForm(this);" style="text-align:center;"><br>
				<input type="submit" name="confirm" value="confirm"><br>
				<br>
				</form>
				<script>
				function submitForm() 
				{
				return confirm('Do you really want to submit the form?');
				} 
				</script>
				<?php
				if(isset($_POST['confirm']))
				{
				error_reporting(1);
				include("config.php");
				$status="Confirm";
				$statuss="billed";
				$query = "update bill set status ='".$status."' where billno='".$id."'";
				mysqli_query($con,$query) or die(mysqli_error($con));
			
			$query1 = "update booking set status ='".$statuss."' where id='".$id."'";
            mysqli_query($con,$query1) or die(mysqli_error($con));

				echo "<script> location.href='book.php'; </script>"; 
			}
			}
		}
			else
			{
				?>
				<center><table style="width:97%;border:none;background-color:white;color:black">
			<tr>
			<th style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7; border-bottom: 1px solid #3c8ce7;border-top: 1px solid #3c8ce7;text-align:center;width:10px;">Sl.No.</th>
			<th style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7; border-bottom: 1px solid #3c8ce7;border-top: 1px solid #3c8ce7;text-align:center;">Service</th>
			<th style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7; border-bottom: 1px solid #3c8ce7;border-top: 1px solid #3c8ce7;text-align:center;">Qty</th>
			<th style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7; border-bottom: 1px solid #3c8ce7;border-top: 1px solid #3c8ce7;text-align:center;">Price</th>
			<th style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7; border-bottom: 1px solid #3c8ce7;border-top: 1px solid #3c8ce7;text-align:center;">Total</th>
			</tr>
			<?php
			$sql = "SELECT * from bill where billno='".$_SESSION['bid']."'";
	$result = mysqli_query($con,$sql);
	$count=mysqlI_num_rows($result);

	$tot=array();
	if($count>0)
	{
		$no=1;
		while($row = mysqli_fetch_array($result))
		{ 
			$rowid=$row[0];
			$bservice=$row[3];
			$bqty=$row[4];
			$bprice=$row[5];
			$btotal=$row[6];
			
			?>
			<tr>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;text-align:center;"><?php echo $no; ?></td>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;"><?php echo $bservice; ?></td>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;"><?php echo $bqty; ?></td>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;text-align:right;"><?php echo $bprice; ?>.00</td>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;text-align:right;"><?php echo number_format($btotal,2) ?></td>
			</tr>
			<?php
			$no=$no+1;
			$tot[]=$btotal;
	  }
	  $totalamt=array_sum($tot);
		
	}
	else
	{
		$totalamt=0;
	}
			?>
			<tr>
			<td colspan="4" style="border-left: 1px solid #3c8ce7; border-top: 1px solid #3c8ce7;"><b>Total Amount</b></td>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;border-top: 1px solid #3c8ce7;text-align:right;"><?php echo $totalamt; ?></td>
			</tr>
			</table><br><a href="view bill.php"><button  style="background-color: #3c8ce7;color:white;border:1px solid white;border-radius: 20px;">Print</button></a>
<br><br></center>

				<?php
			}
			?>
            </div>
			</div>
              </div>
            </div>
          </div>
        </div>
      </section>
	 
    </div>

    <!-- Scripts 
	$flag="1";
		if($service1!="" || $service2!="")
		{
			$flag="0";
		}
		if($service3!="" && $service4!="")
		{
			$flag="0";
		}
		if($flag=="1")
		{
			echo "<script>
				alert('Please select any service.');
			</script>";
		}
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