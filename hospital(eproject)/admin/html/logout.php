<?php
include('query.php');
unset ($_SESSION['adminEmail']);
echo "<script>alert('admin is logout');location.assign('../../index.php')</script>";

?>

