<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>Invoice</title>
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.2/css/bootstrap.min.css'>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="assets/css/viewbill.css">

</head>
<body>
<!-- partial:index.partial.html -->
<div id="printableArea">
<div class="container my-5 px-5 py-5">
   <div class="row">
      <div class="col-3 contact-details">
	   
         <h5><span style="color:#3c8ce7">WASH </span><span style="color:#00cc99">AND</span><span style="color:#3c8ce7"> SHINE </span></h5>

					 Sharadha Vidyalaya Road
					Near PVS Kalakunj,<br> Kodailbail
					 Mangalore-575003
      +91 8147325119<br>
	  +91 6361723830
      </div> 
      <div class="col-1 offset-2 logo">
         <img src="assets/images/logos.jpeg" width="125px" height="125px" >
      </div>
   <div class="invoice-details col-3 offset-3 text-right">
  <?php
include("config.php");
$sql = "SELECT name,phone,date,bno from extbill where bno='".$_SESSION['bno']."'";
	$result = mysqli_query($con,$sql);
	$count=mysqlI_num_rows($result);


	if($count>0)
	{
		while($row = mysqli_fetch_array($result))
		{ 
			$name=$row[0];
			$phone=$row[1];
			$date=$row[2];
			$id=$row[3];
	  }
		
	}
	?>			

        
		
         <h6>DATE:<script language="javascript">
 var today = new Date();
 document.write(today);
 </script></h6>
 <h6>Bill_No:<?php echo $id; ?></h6>

   </div>
   </div>

   <div class="container-fluid invoice-letter mt-3">
      <div class="row">
         <div class="col-3 text-white pl-5 py-2 letter-title">
            <h5>Summary & Notes</h5>
         </div>
         <div class="col-9 text-white pr-5 py-2 letter-content">
        Wash and Shine is the best online laundry service in Manglore with the most affordable rates. Our small friendly team have worked together to make laundry easy for you.
		We know how important it is for you,So that is why we make sure that every booking whether dry cleaning, steam pressing or laundry  we get, is done to the same high standards.
         </div>
      </div>
   </div>
			
   <div class="row table mt-5">
      <table class="invoice table table-hover">
            <thead class="thead">
              <tr>
               
                <th scope="col">SL_NO</th>
                <th scope="col">Service</th>
                <th scope="col">Quantity</th>
                <th scope="col">Price</th>
				<th scope="col">Total</th>
				
              </tr>
            </thead>
            <tbody>
			<?php
error_reporting(1);
	include("config.php");
	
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
                <th scope="row"><?php echo $no; ?></th>
                <td class="item"><?php echo $bservice; ?><br>
				
				</td>
                <td><?php echo $bqty; ?></td>
                <td> <span class="currency"><?php echo $bprice; ?></span></td>
                
                <td> <span class="currency"><?php echo number_format($btotal,2) ?></span></td>
              </tr>
  <?php
  	$no=$no+1;
			$tot[]=$btotal;
	  }?>
            </tbody>
          </table>
   </div>
						
<div class="row">
   <!-- invoiced to details -->
   <div class=" offset-2 col-4">
      <div class="to text-right">
            <h5 style="color:#3c8ce7;" class="effect-color pt-4"><strong>INVOICED TO:</strong></h5>
            <h4  style="color:#3c8ce7;" class="theme-color"><?php echo $name; ?></h4>
            <h6 style="color:#3c8ce7;"> <?php echo $phone; ?></h6>
            <p> </p>
        
          </div>
   </div>
<?php
		
	  $totalamt=array_sum($tot);
	   $discamt=($totalamt*$discount)/100;
	  $totalamt1=$totalamt-$discamt;
		
	}
	else
	{
		$totalamt=0;
		echo "<script>alert('Bill Not Updated');</script>";
		echo "<script> location.href='user.php'; </script>";
	}
			?>
   <!-- Invoice assets and total -->
        <div class="col-6 pr-5">
          <table class="table table-borderless text-right">
            <tbody>
               <tr>
                <th scope="row">SubTotal*</th>
                <td> <span class="currency"><?php echo number_format($totalamt,2) ?></span></td>
              </tr>
              <tr>
                <th scope="row">Discount*</th>
                <td> <span class="currency"><?php echo number_format($discount,2) ?></span></td>
              </tr>
              
              
               <tr class="last-row">
                  <th scope="row"><h4>Total*</h4></th>
                  <td><h4 style="color:#3c8ce7;"><b><span class="currency"><?php echo number_format($totalamt1,2); ?></span> </h4></td>
              </tr>
            </tbody>
          </table>
        </div>
   </div>
   </div>
</div>
<!-- partial -->

			

<button onclick="printDiv('printableArea')">Print </button>
<a href="external.php"><button>back</button></a>

<script>
function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
}
</script>
</body>
</html>
