<?php
require"../connection1.php";
if (isset($_GET['grade_id'])) {
	$id=$_GET['grade_id'];
$sql="delete from grades where grade_id='$id'";
mysqli_query($connect,$sql);
}
header('location:manage_grade.php');
exit;
?>
