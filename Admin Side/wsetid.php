<?php
			if(isset($_POST['getid']))
			{
		    $pids=$_POST['pid'];
		    //echo $pids;
		    include("config.php");
			$sql1 = "select id from price where pno='".$pids."'";
			$result1 = mysqli_query($con,$sql1);
			$count1=mysqlI_num_rows($result1);

			if($count1>0)
			{
				while($row1= mysqli_fetch_array($result1))
				{ 
					$pid=$row1[0];
					echo $pid;
				}
			}
			     session_start();
			    $_SESSION['pid']=$pid;
			   // echo $_SESSION['pid'];
			    echo "<script> location.href='external.php'; </script>"; 
			}
?>