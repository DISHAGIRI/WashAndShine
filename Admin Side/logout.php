<?php
session_start();

unset($_SESSION["washandshineadmin"]);
header("Location:login.php");
?>