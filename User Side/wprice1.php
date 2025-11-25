<html>
<head>
 <style>
  table, td, th {
	font-family: Arial, Helvetica, sans-serif;
	font size:5px;
  border: 3px  solid #3c8ce7;
}

table {
	 
	color: white;
  border-collapse: collapse;
  width: 100%;
  outline: #3c8ce7;
	
}

th{
	background-color: #3c8ce7;
	font-size: 19px;
  height: 50px;
   color: white;
}
td {
	font-size: 15px;
	text-align: center;
  height: 40px;
}
 tr:nth-child(even){background-color: #f2f2f2;}

 tr:hover {background-color: #ddd;}

 
 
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
<title>WASH AND SHINE</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/up.css">
    
</head>
<body style="font-family: Arial, Helvetica, sans-serif;">
<button class="back-to-top" type="button"></button>
<center>
<div>
<table style="border:1px solid #3c8ce7;color:black;" width="99%" border="1">
<tr>
<th>Product Number</th>
<th>Product Name</th>
<th>Product Price</th>
</tr>
<?php
include("config.php");
$sql = "SELECT * FROM `price` ORDER BY SUBSTRING(pno, 1, 1), CAST(SUBSTRING(pno, 2) AS UNSIGNED)";
	$result = mysqli_query($con,$sql);
	$count=mysqlI_num_rows($result);
	if($count>0)
	{
		while($row = mysqli_fetch_array($result))
		{ 
			$pid=$row[0];
			$pno=$row[1];
			$pname=$row[2];
			$price=$row[3];
	?>
		<tr>
		<td><?php echo $pno; ?></td>
		<td><?php echo $pname; ?></td>
		<td><?php echo $price; ?></td>
		<form method="post" action="wselect1.php">
		<input type="text" name="pid[]" value="<?php echo $pid; ?>" hidden="true">
		
		</form>
		</tr>
	<?php
		}
	}	
?>
</table>
</div>
</center>
<script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js'></script>
<script src="assets/js/scripts.js"></script>

</body>
</html>