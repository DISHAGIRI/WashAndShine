<?Php
session_start();

foreach ($_POST['bid'] as $key => $value) {
			
	
		$bid=$value;
		$_SESSION['bid']=$bid;
		}
		echo "<script> location.href='bill.php'; </script>"; 

?>