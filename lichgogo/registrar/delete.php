<?php
require"../connection1.php";
if (isset($_GET['id'])) {
	$id=$_GET['id'];
$sql="delete from users where id='$id'";
mysqli_query($connect,$sql);
}
header('location:manage_enrollment.php');
exit;
?>
