<?php
if(isset($_POST['submit']))
{
foreach ($_POST['pid'] as $key => $value) 
        {
		$pid=$value;
		session_start();
		$_SESSION['pid']=$pid;
		}
		echo "<script> location.href='external.php'; </script>"; 
}
?>