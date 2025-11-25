<?php
session_start();
if(isset($_SESSION['washandshineadmin']))
{
	error_reporting(1);
	include("config.php");
	if(!isset($_SESSION['name']))
	{
	unset($_SESSION['bno']);
	}
	if(!isset($_SESSION['phone']))
	{
	$sql2 = "SELECT bno from extbill";
	$result2 = mysqli_query($con,$sql2);
	$count2=mysqlI_num_rows($result2);
	if($count2>0)
	{
		while($row2= mysqli_fetch_array($result2))
		{
			$bno=$row2[0];
		}
	}
	else
	{
		$bno=0;
	}
	$bno=$bno+1;
	$_SESSION['bno']=$bno;
	}
	
?>
<!DOCTYPE html>
<html lang="en">
  <head>
  <style>

 input[type=text],input[type=date],input[type=number]{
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
                <li><a href="#section1">External Bookings</a></li>
				<li><a href="index.php" onclick="document.location.href='index.php'">Users</a></li>
				<li><a href="billedbook.php" onclick="document.location.href='billedbook.php'">Billed Bookings</a></li>
				<li><a href="billedbook.php" onclick="document.location.href='book.php'">Pending Bookings</a></li>
				<li><a href="searchbill.php" onclick="document.location.href='searchbill.php'">Search Bookings</a></li>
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
            <h2 style="color:#3c8ce7;">Bookings</h2>
            <div class="line-dec"></div>
          </div>
          <div>
            <div class="row">
              <div class="col-md-12">
			<div id="printableArea" style="border:5px solid #3c8ce7;background-color:#F0F8FF;color:black; border-radius:5px;">
			<div id="bill">
			<div style="display:inline-block; width:48%"><br>
			<form method="post" action="#" style="padding-left:10px;">
			<input type="text" pattern="[6-9]{1}[0-9]{9}" title="Phone number starting with 6-9 and remaining 9 digit with 0-9"  name="phone" minlength="10" maxlength="10" placeholder="Phone no" required="required"><br><br>
			<input type="text" name="name" pattern="[A-Za-z\s]+" title="Numbers are not allowed" required placeholder="Name"><br><br>
			<input type="date" name="date" id="date_picker" required><br><br>
								<script language="javascript">
												var today = new Date();
												var dd = String(today.getDate()).padStart(2, '0');
												var mm = String(today.getMonth() + 1).padStart(2, '0');
												var yyyy = today.getFullYear();

												today = yyyy + '-' + mm + '-' + dd;
												$('#date_picker').attr('min',today);
											</script>
			<input type="submit" name="save" value="save">
			</form>
			</div>
			<?php
			if(isset($_POST['save']))
			{
				$phone=$_POST['phone'];
				$date=$_POST['date'];
				$name=$_POST['name'];
				$_SESSION['phone']=$phone;
				$_SESSION['date']=$date;
				$_SESSION['name']=$name;
				include("config.php");
				$query = "update extbill set name='".$name."', date='".$date."', phone='".$phone."' where bno='".$_SESSION['bno']."'";
				mysqli_query($con,$query) or die(mysqli_error($con));
			}
			if(isset($_SESSION['phone']) && isset($_SESSION['date']))
			{
			?>
			<div style="display:inline-block; width:48%;text-align:right;"><br>
			<h6 style="padding-left:10px;color:#3c8ce7;">Date: <?php echo $_SESSION['date']; ?></h6>
			<h6 style="padding-left:10px;color:#3c8ce7;">Phone: <?php echo $_SESSION['phone']; ?></h6>
			<h6 style="padding-left:10px;color:#3c8ce7;">Name: <?php echo $_SESSION['name']; ?></h6>
			<?php } ?>
            </div>
		<br>
			<table>
			<tr>
			<td>
			
			<a href="wprice.php" style="padding-left:10px;"><button>select</button></a></td>
			<td>OR&nbsp;&nbsp;&nbsp;&nbsp;</td>
			<td>
			<form method="post" action="wsetid.php">
			<input type="text" name="pid" required placeholder="Product no"><br></td>
			<td><input type="submit" name="getid" value="->">
			</form></td>
			</tr>
			</table>
			<?php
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
		if(isset($_SESSION['phone']))
			{
	error_reporting(1);
	include("config.php");
	
		$price=$_POST['price'];
		$service=$_POST['service'];
		$qty=$_POST['quantity'];
		//echo $price;
		//echo $service;
		$total=$price*$qty;
		//echo $total;
		$sname=$_SESSION['name'];
		$sphone=$_SESSION['phone'];
		$sdate=$_SESSION['date'];
		$query = "insert into extbill(bno,name,phone,date,service,qty,price,total) values('".$_SESSION['bno']."','".$sname."','".$sphone."','".$sdate."','".$service."','".$qty."','".$price."','".$total."')";
           
            mysqli_query($con,$query) or die(mysqli_error($con));
		
		echo "<script>	
		$('#bill').load(document.URL +  ' #bill');
		</script>";
		unset($_SESSION['pid']);
			}
			else
			{
				echo '<script>alert "please add name, phone and date."</script>';
			}
	}
			?>
			</form><br><br>
			<center><table style="width:97%;border:#3c8ce7;background-color:white;color:black">
			<tr>
			<th style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7; border-bottom: 1px solid #3c8ce7;border-top: 1px solid #3c8ce7;text-align:center;width:10px;">Sl.No.</th>
			<th style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7; border-bottom: 1px solid #3c8ce7;border-top: 1px solid #3c8ce7;text-align:center;">Service</th>
			<th style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7; border-bottom: 1px solid #3c8ce7;border-top: 1px solid #3c8ce7;border-bottom: 1px solid #3c8ce7;text-align:center;">Qty</th>
			<th style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7; border-bottom: 1px solid #3c8ce7;border-top: 1px solid #3c8ce7;text-align:center;">Price</th>
			<th style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7; border-bottom: 1px solid #3c8ce7;border-top: 1px solid #3c8ce7;text-align:center;">Total</th>
			</tr>
			<?php
			$sql = "SELECT * from extbill where bno='".$_SESSION['bno']."'";
	$result = mysqli_query($con,$sql);
	$count=mysqlI_num_rows($result);

	$tot=array();
	if($count>0)
	{
		$no=1;
		while($row = mysqli_fetch_array($result))
		{ 
			$rowid=$row[0];
			$bservice=$row[5];
			$bqty=$row[6];
			$bprice=$row[7];
			$btotal=$row[8];
			$discount=$row['discount'];
			
			?>
			<tr>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;text-align:center;"><?php echo $no; ?></td>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;"><?php echo $bservice; ?></td>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;"><?php echo $bqty; ?></td>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;text-align:right;"><?php echo $bprice; ?>.00</td>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;text-align:right;"><?php echo number_format($btotal,2) ?></td>
			<td>
			<form method="post" action="wdeleterow.php">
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
	  $totalamt=$totalamt-($totalamt*$discount)/100;
		
	}
	else
	{
		$totalamt=0;
	}
			?>
			<tr>
			<td colspan="5" style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7; border-top: 1px solid #3c8ce7; text-align:right;">
			<form method="post" action="#">
			    <p></p>Discount in %<input type="number" max="100" name="disc" value="<?php echo $discount; ?>" placeholder="Discount Value">
			    <input type="submit" name="discount" value="Deduct"></p>
			</form>
			<?php
			if(isset($_POST['discount']))
			{
				error_reporting(1);
				include("config.php");
				$disc=$_POST['disc'];
				$query = "update extbill set discount ='".$disc."' where bno='".$_SESSION['bno']."'";
				mysqli_query($con,$query) or die(mysqli_error($con));
				echo "<script> location.href='external.php'; </script>"; 
			}
			?>
			</td>
			</tr>
			<tr>
			<td colspan="4" style="border-left: 1px solid #3c8ce7; border-top: 1px solid #3c8ce7;"><b>Total Amount</b></td>
			<td style="border-left: 1px solid #3c8ce7; border-right: 1px solid #3c8ce7;border-top: 1px solid #3c8ce7;text-align:right;"><?php echo $totalamt; ?></td>
			</tr>
			</table></center>
			<?php
			if($totalamt!=0)
			{
				?>
				<form method="post" action="" onsubmit="return submitForm(this);" style="text-align:center;"><br><br>
				<input type="submit" name="confirm" value="confirm">
				</form><br>
			    <a href="https://api.whatsapp.com/send?phone=+91<?php echo $_SESSION['phone']; ?>&text=Dear Wash And Shine Customer <?php echo $_SESSION['name']; ?>, Your bill For The Laundry Boooked on <?php echo $_SESSION['date']; ?> is ready. The total Amount is <?php echo $totalamt; ?>."><button style="background-color:green; margin-left:10px; margin-bottom:10px;border:3px solid white;color:white;">Notify In whatsapp</button></a>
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
				$query = "update extbill set status ='".$status."' where bno='".$_SESSION['bno']."'";
				mysqli_query($con,$query) or die(mysqli_error($con));
				unset($_SESSION['phone']);
				unset($_SESSION['date']);
				unset($_SESSION['name']);
				echo "<script> location.href='wbill.php'; </script>"; 
			}
			}
			?>
<script>
function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
}
</script><br><br></center>

				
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