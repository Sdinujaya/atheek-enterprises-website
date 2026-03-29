<?php
session_start();
unset($_SESSION['candidate']);
header("Location: login.php");
exit;