<?php
include('query.php');
unset ($_SESSION['patientEmail']);
echo "<script>alert('you are logout !!! ');location.assign('../../index.php')</script>";

?>

