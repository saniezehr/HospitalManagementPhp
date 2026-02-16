<?php
include('query.php');
unset($_SESSION['hospitalEmail']);
echo "<script>alert('Hospital is logout');location.assign('../../index.php')</script>";


?>